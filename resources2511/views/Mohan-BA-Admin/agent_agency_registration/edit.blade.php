@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<!-- MAIN -->

<style type="text/css">

       .form-control:active,.form-control:focus,.form-control:focus:active {background-color:rgb(255,250,205) !important;}



    .has-error .form-control {

        border-color:#fb3b37;

    }

    .has-error .help-block {

        color:#fb3b37;

    }

    .form-control::placeholder {

        color: #777;

    }

    .share_tabs_main{

        margin-bottom: 0;

    }

    .toggle-password {

            position: absolute;

            right: 23px;

            top: 10px;

        }

        .error-keyup-7 {

    font-weight: 700;

}

.buttons-copy {

    display:none;

}

    .active-width {

		width: 100px;

		float: right;

		margin-bottom: 0;

		margin-right: 10px !important;

		margin-top: -39px;

	}

	.btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.btn_new_update_email {

    display: block;

    border-radius: 0px !important;

    width: 100%;

    font-size: 16px;

    font-weight: bold;

    color: #fff;

    padding: 6px 0;

    background: green !important;

    margin-bottom: 20px;

    text-align: center;

    border-top: 1px solid #03876b !important;

    border-left: 1px solid #03876b !important;

    border-right: 1px solid #03876b !important;

    border-bottom: 2px solid #03876b !important;

}

.Red {

            background-color: red;

        }



        .Green {

            background-color: green !important;

        }

    .new_company_name{background:#fff;}

    .Req_S { 

        color:red;

        display:none;

    }

    #myTab li {

        padding:2px;

    }

</style>

<section class="content-header">

     <div class="col-md-12">

                    <div class="row">

                      <div class="col-md-4">

                        <div class="new_company_name">

                          <p> <lable> {{ $agent->usertype }} ID :</lable> {{$agent->agent_id}} </p>

                        </div>

                      </div>

                      <div class="col-md-4">

                        <div class="new_company_name">

                          <p> <lable> Name :</lable> @if($agent->usertype == 'Agent') {{$agent->fname}} {{$agent->lname}} @else {{ $agent->company_name }} @endif</p> 

                        </div> 

                      </div>

                      <div class="col-md-4">

                        <div class="new_company_name">

                          <p>  <lable> Type :</lable> {{$agent->usertype}}</p>

                        </div>

                      </div>

                    </div>

                  </div>

    

    </section>

<div class="main">

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                @if (session()->has('success'))

                        <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                    @endif

                    @if (session()->has('error'))

                        <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                    @endif

                <?php

                        $activeTab = (int) request('tab', 1);

                        if ($activeTab < 1 || $activeTab > 8) {
                            $activeTab = 1;
                        }

                        $active1 = ($activeTab == 1) ? 'active' : '';
                        $active2 = ($activeTab == 2) ? 'active' : '';
                        $active3 = ($activeTab == 3) ? 'active' : '';
                        $active4 = ($activeTab == 4) ? 'active' : '';
                        $active5 = ($activeTab == 5) ? 'active' : '';
                        $active6 = ($activeTab == 6) ? 'active' : '';
                        $active7 = ($activeTab == 7) ? 'active' : '';
                        $active8 = ($activeTab == 8) ? 'active' : '';

                        ?>
                    <div id="exTab2" class="tab-form"> 

                        <ul class="nav nav-tabs" id="myTab" style="display:flex;flex-wrap:wrap">

                            <li class="{{$active1}}"><a href="#1" data-toggle="tab">Basic</a></li>

                            <li class="{{$active2}}"><a href="#2" data-toggle="tab">Contact</a></li>

                            <li class="{{$active3}}"><a href="#3" data-toggle="tab">Login</a></li>

                            <li class="{{$active4}}"><a href="#4" data-toggle="tab">Formation</a></li>

                            <li class="{{$active5}}"><a href="#5" data-toggle="tab">Taxation</a></li>

                            <li class="{{$active6}}"><a href="#6" data-toggle="tab">License</a></li>

                            <li class="{{$active7}}"><a href="#7" data-toggle="tab">History</a></li>

                            <li class="{{$active8}}"><a href="#8" data-toggle="tab">Other</a></li>

                        </ul>

                        <div class="tab-content">

                            

                                <input type="hidden" id="adminformId" value="{{$agent->id}}">

                                <div class="tab-pane {{$active1}}" id="1">

                                <form method="post" class="" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">

                                {{csrf_field()}} {{method_field('PATCH')}}

                                <input type="hidden" name="tabtoredirect" value="1">

                                    <div class="form-tab-title">

                                        <h4>Basic Information</h4>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-3">Role : <span class="star-required">&nbsp;&nbsp;</span></label>

                                        <div class="col-md-7">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <label class="fancy-radio">

                                                        <input name="type" value="Agent" id="employee" type="radio" @if($agent->usertype == 'Agent') checked @endif disabled>

                                                        <span><i></i>Agent</span>

                                                    </label>

                                                </div>

                                                <div class="col-md-4">

                                                    <label class="fancy-radio">

                                                        <input name="type" value="Agency" id="user" type="radio" @if($agent->usertype == 'Agency') checked @endif disabled>

                                                        <span><i></i>Agency</span>

                                                    </label>

                                                </div>

                                                <input class="form-control" name="type" id="type" type="hidden" value="{{$agent->usertype}}">

                                            </div>

                                        </div>

                                    </div>

                                    <!--<input type="hidden" name="admin_id" class="form-control" value="{{Auth::user()->id}}">-->



                                    <div class="form-tab {{ $errors->has('agent_id') ? ' has-error' : '' }}">

                                        <label class="col-md-3">Agent ID : </label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <input class="form-control" name="agent_id" id="agent_id" type="text" value="{{$agent->agent_id}}" readonly="">

                                                    @if ($errors->has('agent_id'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('agent_id') }}</strong>

                                                    </span>

                                                    @endif

                                                    <div class="agentIDError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    @if($agent->usertype == 'Agent')

                                    <div class="form-tab">

                                        <label class="col-md-3">Name :</label>

                                        <div class="col-md-7">

                                            <div class="row">

                                                <div class="col-md-2">

                                                    <select name="typename" id="typename" class="form-control">

                                                        <option value="mr" @if($agent->type == 'mr') selected @endif>Mr.</option>

                                                        <option value="mrs" @if($agent->type == 'mrs') selected @endif>Mrs.</option>

                                                        <option value="miss" @if($agent->type == 'miss') selected @endif>Miss.</option>

                                                    </select>

                                                </div>

                                            <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">

                                                <input type="text" name="fname" id="fname" value="{{$agent->fname}}" class="form-control" placeholder="First Name">

                                                @if ($errors->has('fname'))

                                                <span class="help-block">

                                                <strong>{{ $errors->first('fname') }}</strong>

                                                </span>

                                                @endif

                                            </div>

                                            <div class="col-md-2 ">

                                                <input type="text" name="mname" id="mname" value="{{$agent->mname}}" class="form-control" placeholder="M" maxlength="1">

                                                

                                            </div>

                                            <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">

                                                <input type="text" name="lname" id="lname" value="{{$agent->lname}}" class="form-control" placeholder="Last Name">

                                                @if ($errors->has('lname'))

                                                <span class="help-block">

                                                <strong>{{ $errors->first('lname') }}</strong>

                                                </span>

                                                @endif

                                            </div>

                                            </div>

                                        </div>

                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                    </div>

                                    @endif



                                    <div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}" @if($agent->usertype == 'Agent') style="display:none" @endif>

                                        <label class="col-md-3">Company Name : <small>(Legal Name)</small></label>

                                        <div class="col-md-6">

                                            <input type="text" value="{{$agent->company_name}}" class="form-control" name="company_name" placeholder="Company Name" >

                                            @if ($errors->has('company_name'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('company_name') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('agency_name') ? ' has-error' : '' }}" @if($agent->usertype == 'Agent') style="display:none" @endif>

                                        <label class="col-md-3">Business Name :<small>(DBA)</small></label>

                                        <div class="col-md-6">

                                            <input type="text"  value="{{$agent->agency_name}}" class="form-control" name="agency_name" placeholder="Business Name" >

                                            @if ($errors->has('agency_name'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('agency_name') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('basic_address1') ? ' has-error' : '' }}">

                                        <label class="col-md-3">Address 1 :</label>

                                        <div class="col-md-6">

                                            <textarea class="form-control" onchange="FillPhical1(this.form)" name="basic_address1" rows="1" placeholder="Address 1">{{$agent->basic_address1}}</textarea>

                                            @if ($errors->has('basic_address1'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('basic_address1') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3"> Address 2 :</label>

                                        <div class="col-md-6">

                                            <textarea class="form-control" onchange="FillPhical1(this.form)" name="basic_address2" id="basic_address2" rows="1" placeholder="Address 2">{{$agent->basic_address2}}</textarea>

                                        </div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">

                                        <label class="col-md-3">Country :</label>

                                        <div class="col-md-7">

                                            <div class="row">

                                            <div class="col-md-4">

                                                <select name="basic_country" id="basic_country" data-country="{{$agent->basic_country}}"  class="form-control bfh-countries countryId" placeholder="State">

                                                    

                                                </select>

                                                @if ($errors->has('basic_country'))

                                                <span class="help-block">

                                                <strong>{{ $errors->first('basic_country') }}</strong>

                                                </span>

                                                @endif

                                            </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">City / State / Zip :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <input type="text" onchange="FillPhical1(this.form)" value="{{$agent->basic_city}}" name="basic_city" id="basic_city" class="form-control" placeholder="City" >

                                                    @if ($errors->has('basic_city'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_city') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4">

                                                    <select id="basic_state" onchange="FillPhical1(this.form)" name="basic_state" class="form-control  bfh-states" data-country="basic_country" data-state="{{$agent->basic_state}}" placeholder="State">



                                                    </select>

                                                    @if ($errors->has('basic_state'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_state') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4">

                                                    <input type="text" value="{{$agent->basic_zip}}" onchange="FillPhical1(this.form)" name="basic_zip" id="basic_zip" class="form-control" placeholder="Zip" >

                                                    @if ($errors->has('basic_zip'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_zip') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Telephone 1 :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <input type="tel" onchange="FillPhical1(this.form)" value="{{$agent->basic_telephone1}}" id="basic_telephone1" name="basic_telephone1" class="form-control" data-country="countries_states1" placeholder="(000)000-0000" >

                                                    @if ($errors->has('basic_telephone1'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_telephone1') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4">

                                                    <select name="basic_telephone_type1" onchange="FillPhical1(this.form)" id="basic_telephone_type1" class="form-control" placeholder="">

                                                        <option value="Mobile" @if($agent->basic_telephone_type1=='Mobile') selected @endif>Mobile</option>

                                                        <option value="Office" @if($agent->basic_telephone_type1=='Office') selected @endif>Office</option>

                                                        <option value="Res" @if($agent->basic_telephone_type1=='Res') selected @endif>Res</option>

                                                    </select>

                                                    @if ($errors->has('basic_telephone_type1'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_telephone_type1') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4">

                                                    <input class="form-control fsc-input" onchange="FillPhical1(this.form)" @if($agent->basic_telephone_type1=='Office') @else readonly="" @endif id="basic_ext1" onkeypress="return isNumberKey(event)" name="basic_ext1" value="{{ $agent->basic_ext1}}" placeholder="Ext" type="text">

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Telephone 2 :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <input type="tel" onchange="FillPhical1(this.form)" value="{{$agent->basic_telephone2}}" id="basic_telephone2" name="basic_telephone2" class="form-control" data-country="countries_states1" placeholder="(000)000-0000" >

                                                    @if ($errors->has('basic_telephone2'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_telephone2') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4">

                                                    <select name="basic_telephone_type2" onchange="FillPhical1(this.form)" id="basic_telephone_type2" class="form-control" placeholder="">

                                                        <option value="Mobile" @if($agent->basic_telephone_type2=='Mobile') selected @endif>Mobile</option>

                                                        <option value="Office" @if($agent->basic_telephone_type2=='Office') selected @endif>Office</option>

                                                        <option value="Res" @if($agent->basic_telephone_type2=='Res') selected @endif>Res</option>

                                                    </select>

                                                    @if ($errors->has('basic_telephone_type2'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_telephone_type2') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>

                                                <div class="col-md-4">

                                                    <input class="form-control fsc-input" onchange="FillPhical1(this.form)" @if($agent->basic_telephone_type2=='Office') @else readonly="" @endif id="basic_ext2"  onkeypress="return isNumberKey(event)" name="basic_ext2" value="{{$agent->basic_ext2}}" placeholder="Ext" type="text">

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    

                                    <div class="form-tab">

                                        <label class="col-md-3">Email :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-8">

                                                    <input type="text" value="{{$agent->basic_email}}" name="basic_email" class="form-control" placeholder="Email" >

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Fax :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <input type="tel" value="{{$agent->basic_fax}}" id="basic_fax" name="basic_fax" class="form-control" data-country="countries_states1" placeholder="(000) 000-0000" >

                                                    @if ($errors->has('basic_fax'))

                                                    <span class="help-block">

                                                        <strong>{{ $errors->first('basic_fax') }}</strong>

                                                    </span>

                                                    @endif

                                                </div>



                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Status : </label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <select name="status" id="status" class="form-control fsc-input @if ($agent->status == '1') Green @else Red @endif">          

                                                        <option value="0" class="Red" @if($agent->status=='0') selected @endif>Inactive</option>       

                                                        <option value="1" class="Green" @if($agent->status=='1') selected @endif>Active</option>

                                                    </select>

                                                <!--<input class="form-control" name="status" id="status" type="hidden" value="{{$agent->status}}">-->

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    



                                    <div class="form-tab-title">

                                        <h4>Physical Address</h4>

                                    </div>



                                    <div class="form-tab">

                                        <div class="col-md-3"></div>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-8">

                                                    <input type="checkbox" @if($agent->same_physical) checked @endif class="" id="billingphical" name="billingphical" onclick="FillPhical(this.form)" value="1">  <label>Same As Company Address</label>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Physical Address 1 :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-8">

                                                    <input type="text" class="form-control" id="physical_1" name="physical_1" value="{{ $agent->physical_1}}" @if($agent->same_physical) readonly @endif>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-3">Physical Address 2 :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-8">

                                                    <input type="text" class="form-control" id="physical_2" name="physical_2" value="{{ $agent->physical_2}}" @if($agent->same_physical) readonly @endif>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">City / State / Zip :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <input name="physical_city" value="{{ $agent->physical_city}}" type="text" id="physical_city" class="form-control" @if($agent->same_physical) readonly @endif>

                                                </div>



                                                <div class="col-md-4">

                                                    <select name="physical_state" id="physical_state" class="form-control   bfh-states" data-country="countries_states1" data-state="{{$agent->physical_state}}" @if($agent->same_physical) readonly style="pointer-events:none;appearance:none;" @endif >



                                                    </select>

                                                </div>

                                                <div class="col-md-4">

                                                    <input name="physical_zip" onkeypress="return isNumberKey(event)" value="{{ $agent->physical_zip}}" type="text" id="physical_zip" @if($agent->basic_country == 'USA') maxlength="5" minlength="5" @else maxlength="6" minlength="6" @endif  class="form-control" @if($agent->same_physical) readonly @endif>



                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="control-label col-md-3">County :</label>



                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <select name="physical_county" id="physical_county" class="form-control">

                                                        @foreach($taxstate as $v)

                                                        <option value="{{$v->county}}"  @if($v->county==$agent->physical_county) selected @endif>{{$v->county}}</option>

                                                        @endforeach

                                                    </select>

                                                </div>										

                                                <div class="col-md-4">

                                                    <input name="physical_county_no" value="{{ $agent->physical_county_no}}" type="text" id="physical_county_no" class="form-control" readonly="">

                                                </div>

                                            </div>

                                        </div>



                                    </div>

                                    <div class="form-tab">

                                    <div class="col-md-12">

                                        <div class="col-md-7 col-md-offset-4" style="margin-left: 25%;display:flex;">

                                                    <button type="submit" class="btn primary1 btn-primary1 btn_new_save" style="width:30%;">Save</button>

                                                    <a href='{{url('/Ganesh-Admin/agent')}}' class="btn btn_new_cancel" style="width:30%;"> Cancel </a>

                                                    <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                        </div>

                                    </div>

                                </div>

                                </form>

                                </div>



                                <div class="tab-pane {{$active2}}" id="2">

                                    <div class="continfo_tabs_main">



                                        <div class="col-md-12 col-sm-12 col-xs-12" style="position:absolute;width:43%;margin-left:22%">

                                            

                                                <a class="btn btn-primary note contact-table pull-right" data-toggle="modal"

                                                data-target="#addContact">Add Contact</a>

                                            <span class="recordContact"

                                                style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>

                                        </div>

                                        <div id="addContactTable">

                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTable">

                                                <thead class="table-thead">

                                                    <tr>

                                                        <th style="text-align: center">No</th>

                                                        <th style="text-align: center;width:17%;" width="17%">Name</th>

                                                        <th style="text-align: center;width:5%;" width="5%">Country</th>

                                                        <th style="text-align: center;width:13%;" width="13%">Telephone</th>

                                                        <th style="text-align: center;width:13%;" width="13%">Fax</th>

                                                        <th style="text-align: center;width:20%;" width="20%">Email</th>

                                                        <th style="text-align: center" class="noExport">Action</th>

                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    @foreach ($agentContactData as $agt)

                                                        <tr>

                                                            <td style="text-align: center">{{ $loop->index + 1 }}</td>

                                                            <td >{{ ucfirst($agt->nametype) }} {{ ucfirst($agt->fname) }} @if($agt->mname !== '') {{ ucfirst($agt->mname) }} @endif {{ ucfirst($agt->lname) }}</td>

                                                            <td style="text-align: center">{{ $agt->country }}

                                                            </td>

                                                            <td style="text-align: center">{{ $agt->telephone1 }}</td>

                                                            <td style="text-align: center">{{ $agt->fax }}

                                                            </td>

                                                            <td>{{ $agt->email }}

                                                            </td>

                                                            <td style="text-align:center;">

                                                                <a class="btn-action btn-view-edit" style="background:transparent"

                                                                    href="javascript:void(0)"

                                                                    onclick="getContact({{ $agt->id }})"

                                                                    data-id="{{ $agt->id }}"><i

                                                                        class="fa fa-edit" style="color:#3287B2 !important"></i></a>

                                                                <a class="btn-action btn-delete" style="background:transparent"

                                                                    onclick="if(confirm('Are you sure, You want to delete this record'))

                                                            {event.preventDefault(); document.getElementById('delete_id_{{$agt->id}}').submit(); } else{event.preventDefault(); }"

                                                                    href="#"><i

                                                                        class="fa fa-trash"></i></a>

                                                                <form action="{{ route('deleteAgentContactInfo', $agt->id) }}" method="post" style="display:none" id="delete_id_{{ $agt->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>

                                                            </td>

                                                        </tr>

                                                    @endforeach

                                                </tbody>

                                            </table>

                                        </div>

                                    </div>

                                </div>



                                <div id="addContact" class="modal fade" role="dialog">

                                    <div class="modal-dialog" style="width:850px;">



                                        <!-- Modal content-->

                                        <div class="modal-content note" style="width:850px;">

                                            <div class="modal-header">

                                            <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>

                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Add Contact</h4>

                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                                                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                            </div>

                                            <form action="" method="post">

                                                {{ csrf_field() }}

                                                <div class="modal-body">

                                                    <div class="col-md-12">

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Name : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-2">



                                                                        <select name="typename" id="typename1" class="form-control">

                                                                            <option value="mr">Mr.</option>

                                                                            <option value="mrs">Mrs.</option>

                                                                            <option value="miss">Miss.</option>

                                                                        </select>



                                                                    </div>

                                                                    <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">

                                                                        <input type="text" name="fname" id="fname1" class="form-control" placeholder="First Name">

                                                                        @if ($errors->has('fname'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('fname') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-2 {{ $errors->has('mname') ? ' has-error' : '' }}">

                                                                        <input type="text" name="mname" id="mname1" class="form-control"  placeholder="Middle">

                                                                        @if ($errors->has('mname'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('mname') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">

                                                                        <input type="text" name="lname" id="lname1" class="form-control" placeholder="Last Name">

                                                                        @if ($errors->has('lname'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('lname') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Address 1 : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <textarea class="form-control" rows="1" id="address1" name="address1" placeholder="Address 1"></textarea>

                                                                @if ($errors->has('address1'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('address1') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Address 2 :</label>

                                                            <div class="col-md-9">

                                                                <textarea class="form-control" rows="1" id="address2" name="address2" placeholder="Address 2"></textarea>

                                                                @if ($errors->has('address2'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('address2') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Country : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-4">

                                                                        <select name="country" id="countries_states1" data-country="USA"  class="form-control countryId1 bfh-countries" placeholder="State">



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

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">City / State / Zip : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row"> 

                                                                    <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">

                                                                        <input type="text" name="city" id="city" class="form-control" placeholder="City" >

                                                                        @if ($errors->has('city'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('city') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>



                                                                    <div class="col-md-4">

                                                                        <select id="state" name="state" class="form-control bfh-states" data-country="countries_states1" data-state="{{$agent->state}}" >



                                                                        </select>

                                                                        @if ($errors->has('state'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('state') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>



                                                                    <div class="col-md-4 {{ $errors->has('zip') ? ' has-error' : '' }}">

                                                                        <input type="text" id="zip" name='zip' class="form-control" placeholder="Zip" >

                                                                        @if ($errors->has('zip'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('zip') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>



                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Telephone 1 : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-4">

                                                                        <input type="text" class="form-control" data-country="countries_states1" name="telephone1" id="telephone1" placeholder="Telephone No">

                                                                        @if ($errors->has('telephone1'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('telephone1') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4">

                                                                        <select name="telephone_type1" id="telephone_type1" class="form-control" placeholder="">

                                                                            <option value='Mobile'>Mobile</option>

                                                                            <option value='Home' >Home</option>

                                                                            <option value='Work' >Work</option>

                                                                            <option value='Office' >Office</option>

                                                                            <option value='Other' >Other </option>

                                                                        </select>

                                                                        @if ($errors->has('telephone_type1'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('telephone_type1') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4">

                                                                        <input type="text" class="form-control" id="ext1" onkeypress="return isNumberKey(event)" readOnly  name='ext1' placeholder="Extension" >

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Telephone 2 :</label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-4">

                                                                        <input type="text" class="form-control" data-country="countries_states1" name="telephone2" id="telephone2" placeholder="Telephone No" >

                                                                        @if ($errors->has('telephone2'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('telephone2') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4">

                                                                        <select name="telephone_type2" id="telephone_type2" class="form-control" placeholder="">

                                                                            <option value='Mobile'>Mobile </option>

                                                                            <option value='Home' >Home </option>

                                                                            <option value='Work'>Work </option>

                                                                            <option value='Office'>Office </option>

                                                                            <option value='Other' >Other    </option>

                                                                        </select>

                                                                        @if ($errors->has('telephone_type2'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('telephone_type2') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4">

                                                                        <input type="text" class="form-control" id="ext2" onkeypress="return isNumberKey(event)" readOnly  name='ext2' placeholder="Extension" >

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Fax :</label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-8">

                                                                        <input type="text" class="form-control " data-country="countries_states1" id="fax" name="fax" placeholder="Fax" >

                                                                        @if ($errors->has('fax'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('fax') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Email : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-8">

                                                                        <input type="text" class="form-control" id="email" name="email" placeholder="Email" >

                                                                        @if ($errors->has('email'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('email') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                        <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab-button" style="margin:15px 20px">

                                                        <div class="col-md-7 col-md-offset-4">

                                                            <div class="row" style="margin-left:-4px;">

                                                                <div class="col-md-3">

                                                                    <input type="button" class="btn_new_save"

                                                                        id="addContactInfo" name="submit"

                                                                        value="Save">

                                                                </div>



                                                                <div class="col-md-3">

                                                                    <a data-dismiss="modal"

                                                                        class="btn btn-danger btn_new_cancel"> Cancel

                                                                    </a>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </form>

                                        </div>

                                    </div>

                                </div>



                                <div id="editContact" class="modal fade" role="dialog">

                                    <div class="modal-dialog" style="width:850px;">



                                        <!-- Modal content-->

                                        <div class="modal-content note" style="width:850px;">

                                            <div class="modal-header">

                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>

                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Contact</h4>

                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

                                                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                            </div>

                                            <form action="" method="post">

                                                {{ csrf_field() }}

                                                <div class="modal-body">

                                                <input name="editcontactid" value="" type="hidden"

                                                            placeholder="" id="editcontactid" class="form-control">

                                                    <div class="col-md-12">

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Name : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-2">



                                                                        <select name="edit_typename" id="edit_typename" class="form-control">

                                                                            <option value="mr">Mr.</option>

                                                                            <option value="mrs">Mrs.</option>

                                                                            <option value="miss">Miss.</option>

                                                                        </select>



                                                                    </div>

                                                                    <div class="col-md-4 {{ $errors->has('edit_fname') ? ' has-error' : '' }}">

                                                                        <input type="text" name="edit_fname" id="edit_fname" class="form-control" placeholder="First Name">

                                                                        @if ($errors->has('edit_fname'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_fname') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-2 {{ $errors->has('edit_mname') ? ' has-error' : '' }}">

                                                                        <input type="text" name="edit_mname" id="edit_mname" class="form-control"  placeholder="Middle">

                                                                        @if ($errors->has('edit_mname'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_mname') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4 {{ $errors->has('edit_lname') ? ' has-error' : '' }}">

                                                                        <input type="text" name="edit_lname" id="edit_lname" class="form-control" placeholder="Last Name">

                                                                        @if ($errors->has('edit_lname'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_lname') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('edit_address1') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Address 1 : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <textarea class="form-control" rows="1" id="edit_address1" name="edit_address1" placeholder="Address 1"></textarea>

                                                                @if ($errors->has('edit_address1'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('edit_address1') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Address 2 :</label>

                                                            <div class="col-md-9">

                                                                <textarea class="form-control" rows="1" id="edit_address2" name="edit_address2" placeholder="Address 2"></textarea>

                                                                @if ($errors->has('address2'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('address2') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('edit_country') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Country : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-4">

                                                                        <select name="edit_country" id="edit_countries_states1" data-country="USA"  class="form-control bfh-countries" placeholder="State">



                                                                        </select>

                                                                        @if ($errors->has('edit_country'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_country') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('edit_city') ? ' has-error' : '' }}{{ $errors->has('edit_state') ? ' has-error' : '' }}{{ $errors->has('edit_zip') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">City / State / Zip : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row"> 

                                                                    <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">

                                                                        <input type="text" name="edit_city" id="edit_city" class="form-control" placeholder="City" >

                                                                        @if ($errors->has('edit_city'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_city') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>



                                                                    <div class="col-md-4">

                                                                        <select id="edit_state" name="edit_state" class="form-control bfh-states" data-country="edit_countries_states1" data-state="{{$agent->state}}" >



                                                                        </select>

                                                                        @if ($errors->has('edit_state'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_state') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>



                                                                    <div class="col-md-4 {{ $errors->has('edit_zip') ? ' has-error' : '' }}">

                                                                        <input type="text" id="edit_zip" name='edit_zip' class="form-control" placeholder="Zip" >

                                                                        @if ($errors->has('edit_zip'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_zip') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>



                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('edit_telephone1') ? ' has-error' : '' }} {{ $errors->has('edit_telephone_type1') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Telephone 1 : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-4">

                                                                        <input type="text" class="form-control " data-country="edit_countries_states1" name="edit_telephone1" id="edit_telephone1" placeholder="Telephone No">

                                                                        @if ($errors->has('edit_telephone1'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_telephone1') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4">

                                                                        <select name="edit_telephone_type1" id="edit_telephone_type1" class="form-control" placeholder="">

                                                                            <option value='Mobile'>Mobile</option>

                                                                            <option value='Home' >Home</option>

                                                                            <option value='Work' >Work</option>

                                                                            <option value='Office' >Office</option>

                                                                            <option value='Other' >Other </option>

                                                                        </select>

                                                                        @if ($errors->has('edit_telephone_type1'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_telephone_type1') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4">

                                                                        <input type="text" class="form-control" id="edit_ext1" onkeypress="return isNumberKey(event)" readOnly  name='edit_ext1' placeholder="Extension" >

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('edit_telephone2') ? ' has-error' : '' }} {{ $errors->has('edit_telephone_type2') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Telephone 2 :</label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-4">

                                                                        <input type="text" class="form-control" data-country="edit_countries_states1" name="edit_telephone2" id="edit_telephone2" placeholder="Telephone No" >

                                                                        @if ($errors->has('edit_telephone2'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_telephone2') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4">

                                                                        <select name="edit_telephone_type2" id="edit_telephone_type2" class="form-control" placeholder="">

                                                                            <option value='Mobile'>Mobile </option>

                                                                            <option value='Home' >Home </option>

                                                                            <option value='Work'>Work </option>

                                                                            <option value='Office'>Office </option>

                                                                            <option value='Other' >Other    </option>

                                                                        </select>

                                                                        @if ($errors->has('edit_telephone_type2'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_telephone_type2') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                    <div class="col-md-4">

                                                                        <input type="text" class="form-control" onkeypress="return isNumberKey(event)" id="edit_ext2" readOnly  name='edit_ext2' placeholder="Extension" >

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('edit_fax') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Fax :</label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-8">

                                                                        <input type="text" class="form-control" data-country="countries_states1" id="edit_fax" name="edit_fax" placeholder="Fax" >

                                                                        @if ($errors->has('edit_fax'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_fax') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <div class="form-tab {{ $errors->has('edit_email') ? ' has-error' : '' }}">

                                                            <label class="col-md-3">Email : <span class="star-required">*</span></label>

                                                            <div class="col-md-9">

                                                                <div class="row">

                                                                    <div class="col-md-8">

                                                                        <input type="text" class="form-control" id="edit_email" name="edit_email" placeholder="Email" >

                                                                        @if ($errors->has('edit_email'))

                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('edit_email') }}</strong>

                                                                        </span>

                                                                        @endif

                                                                        <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab-button" style="margin:15px 20px">

                                                        <div class="col-md-7 col-md-offset-4">

                                                            <div class="row" style="margin-left:-4px;">

                                                                <div class="col-md-3">

                                                                    <input type="button" class="btn_new_save"

                                                                        id="editContactInfo" name="submit"

                                                                        value="Save">

                                                                </div>



                                                                <div class="col-md-3">

                                                                    <a data-dismiss="modal"

                                                                        class="btn btn-danger btn_new_cancel"> Cancel

                                                                    </a>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </form>

                                        </div>

                                    </div>

                                </div>



                                <div class="tab-pane {{$active3}}" id="3">

                                <form method="post" class="" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">

                                {{csrf_field()}} {{method_field('PATCH')}}

                                <input type="hidden" name="tabtoredirect" value="3">

                                    <div class="form-tab-title">

                                        <h4 style="padding:9px;">Login Information</h4>

                                        <div class="active-width">

                       					<select name="locked" id="locked" class="form-control">

                       						<option value="">Select</option>

                       						<option value="1" @if($agent->locked == 1) selected @endif>

                       							Lock

                       						</option>

                       						<option value="0" @if($agent->locked == 0) selected @endif>

                       							Unlock

                       						</option>

                       					</select>

                       				</div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">User Name :</label>

                                        <div class="col-md-6">

                                            <input type="text" name="username" readonly value="{{$agent->email}}" class="form-control" placeholder="User Name" >

                                        </div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">

                                        <label class="col-md-3">Password :</label>

                                        <div class="col-md-6">

                                            <input type="password" id="password" name="password" data-bv-field="password" value="{{$agent->newpassword}}" class="form-control" readonly="">

                                            <span toggle="#password"

                                                                class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                            @if ($errors->has('password'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('password') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-3">Reset Days : </label>

                                        <div class="col-md-2">

                                            <select name="reset" id="resetdays" class="form-control" readonly="" disabled style="appearance:none;" onchange="addday(this)" >

                                                <!--<option value="120">120</option>-->

                                                <option value=""></option>

                                                <option value="30" @if($agent->reset=='30') selected @endif>30</option>

                                                <option value="45" @if($agent->reset=='45') selected @endif>45</option>

                                                <option value="60" @if($agent->reset=='60') selected @endif>60</option>

                                                <option value="120" @if($agent->reset=='120') selected @endif>120</option>

                                            </select>

                                        </div>

                                        <label class="col-md-1">Reset Date : </label>

                                        <div class="col-md-2">

                                            <input type="text" name="reset_date" id="reset_date" value="@if($agent->resetdate) {{date('m/d/Y',strtotime($agent->resetdate))}} @endif" class="form-control reset_date" readonly="">

                                            </select>

                                        </div>

                                    </div>

                                    <div class="form-tab-title">

                                        <h4>Security Information</h4>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Security Q-1 :</label>

                                        <div class="col-md-6">

                                            <select name="que1" id="question1" class="form-control" style="appearance:none;" disabled>

                                                <option value="What was your favorite place to visit as a child?" @if($agent->que1=='What was your favorite place to visit as a child?') selected @endif> What was your favorite place to visit as a child? </option>

                                                <option value="Who is your favorite actor, musician, or artist?" @if($agent->que1=='Who is your favorite actor, musician, or artist?') selected @endif> Who is your favorite actor, musician, or artist?</option>

                                                <option value="What is the name of your favorite pet?" @if($agent->que1=='What is the name of your favorite pet?') selected @endif> What is the name of your favorite pet? </option>

                                                <option value="In what city were you born?" @if($agent->que1=='In what city were you born?') selected @endif> In what city were you born? </option>

                                                <option value="What is the name of your first school?" @if($agent->que1=='What is the name of your first school?') selected @endif> What is the name of your first school?</option>

                                            </select>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Answer Q-1 :</label>

                                        <div class="col-md-6">

                                            <input type="password" id="ans1" name="ans1" readonly value="{{$agent->ans1}}" class="form-control" placeholder="" >

                                            <span toggle="#ans1"

                                                                class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Security Q-2 :</label>

                                        <div class="col-md-6">

                                            <select name="que2" id="question2" class="form-control" style="appearance:none;" disabled>

                                                <option value="What is your favorite movie?" @if($agent->que2=='What is your favorite movie?') selected @endif> What is your favorite movie?</option>

                                                <option value="What was the make of your first car?" @if($agent->que2=='What was the make of your first car?') selected @endif>What was the make of your first car?</option>

                                                <option value="What is your favorite color?" @if($agent->que2=='What is your favorite color?') selected @endif>What is your favorite color?</option>

                                                <option value="What is your father middle name?" @if($agent->que2=='What is your fathers middle name?') selected @endif> What is your father's middle name?</option>

                                                <option value="What is the name of your first grade teacher?" @if($agent->que2=='What is the name of your first grade teacher?') selected @endif> What is the name of your first grade teacher?</option>

                                            </select>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Answer Q-2 :</label>

                                        <div class="col-md-6">

                                            <input type="password" name="ans2" id="ans2" readonly value="{{$agent->ans2}}" class="form-control" placeholder="" >

                                            <span toggle="#ans2"

                                                                class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Security Q-3 :</label>

                                        <div class="col-md-6">

                                            <select name="que3" id="question3" class="form-control" style="appearance:none;" disabled>

                                                <option value="What was your high school mascot?" @if($agent->que3=='What was your high school mascot?') selected @endif>What was your high school mascot?</option>

                                                <option value="Which is your favorite web browser?" @if($agent->que3=='Which is your favorite web browser?') selected @endif> Which is your favorite web browser?</option>

                                                <option value="In what year was your father born?" @if($agent->que3=='In what year was your father born?') selected @endif> In what year was your father born?</option>

                                                <option value="What is the name of your favorite childhood friend?" @if($agent->que3=='What is the name of your favorite childhood friend?') selected @endif> What is the name of your favorite childhood friend?</option>

                                                <option value="What was your favorite food as a child?" @if($agent->que3=='What was your favorite food as a child?') selected @endif> What was your favorite food as a child?</option>

                                            </select>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Answer Q-3 :</label>

                                        <div class="col-md-6">

                                            <input type="password" id="ans3" name="ans3" readonly value="{{$agent->ans3}}" class="form-control" placeholder="" >

                                            <span toggle="#ans3"

                                                                class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                    <div class="col-md-12">

                                        <div class="col-md-7 col-md-offset-4" style="margin-left: 25%;display:flex;">

                                                    <button type="submit" class="btn primary1 btn-primary1 btn_new_save" style="width:30%;">Save</button>

                                                    <a href='{{url('/Ganesh-Admin/agent')}}' class="btn btn_new_cancel" style="width:30%;"> Cancel </a>

                                                    <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                        </div>

                                    </div>

                                </div>

                                    </form>

                                </div>



                                <div class="tab-pane {{$active4}}" id="4">

                                <form method="post" class="" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">

                                {{csrf_field()}} {{method_field('PATCH')}}

                                <input type="hidden" name="tabtoredirect" value="4">



                                    <div class="form-tab-title">

                                        <h4>Formation Information</h4>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-3">Type of Entity :</label>

                                        <div class="col-md-4">

                                            <select type="text" class="form-control" name="typeofcorp" id="typeofcorp" placeholder="Enter Your Company Name" data-bv-field="typeofcorp">

                                                <option value="">---Select---</option>

                                                <option value="C Corporation" @if($agent->typeofcorp=='C Corporation') selected @endif>C Corporation</option>

                                                <option value="S Corporation" @if($agent->typeofcorp=='S Corporation') selected @endif>S Corporation</option>

                                                <option value="LLC Double Member" @if($agent->typeofcorp=='LLC Double Member') selected @endif>LLC Double Member</option>

                                                <option value="LLC Single Member" @if($agent->typeofcorp=='LLC Single Member') selected @endif>LLC Single Member</option>

                                            </select>				

                                        </div>

                                    </div>

                                    <div class="form-tab {{ $errors->has('state_of_formation') ? ' has-error' : '' }}">

                                        <label class="col-md-3">State of Formation :</label>

                                        <div class="col-md-2">

                                            <input name="state_of_formation" value="{{$agent->state_of_formation}}" type="text" placeholder="" id="state_of_formation" class="form-control" readonly="" >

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

                                            <input type="text" name="formation_legalname" value="{{$agent->company_name}}" class="form-control" placeholder="Legal Name" readonly >

                                                    <!--<input type="text" name="formation_legalname" value="{{Auth::user()->company_name}}" value="{{Auth::user()->formation_legalname}}" class="form-control" placeholder="Legal Name" >-->

                                        </div>

                                    </div>



                                    <div class="form-tab {{ $errors->has('contact_number') ? ' has-error' : '' }}">

                                        <label class="col-md-3">Control Number :</label>

                                        <div class="col-md-2">

                                            <input type="text" class="form-control" id="contact_number1" name="contact_number" maxlength="8" value="{{ $agent->contact_number}}" style="text-transform: capitalize;" placeholder="Control Number">

                                            @if ($errors->has('contact_number'))

                                            <span class="help-block">

                                                <strong>{{ $errors->first('contact_number') }}</strong>

                                            </span>

                                            @endif

                                        </div>

                                        <div class="col-md-2">

                                            <input type="radio"  id="corporation" name="corporation" @if(Auth::user()->corporation=='Corporation') checked @endif maxlength="8" value="Corporation" style="text-transform: capitalize;" placeholder="Control Number">

                                            Corporation

                                        </div>

                                        <div class="col-md-2">

                                            <input type="radio"   id="corporation1" @if(Auth::user()->corporation=='LLC') checked @endif name="corporation" maxlength="8" value="LLC" style="text-transform: capitalize;" placeholder="Control Number">

                                            LLC

                                        </div>

                                    </div>

                                    @if(Auth::user()->corporation=='LLC') <style>#hide1{

                                        display:none

                                    }

                                    #hide2{

                                        display:none

                                    }</style>  @endif



                                    <div class="form-tab">

                                        <label class="col-md-3">Secretary of State :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-6">

                                                    <a data-toggle="modal" num="SOS Certificate" id="hide1" class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Certificate of Corporation</a>

                                                    <a data-toggle="modal" num="CERTIFICATE OF ORGANIZATION" id="show1" @if(Auth::user()->corporation=='LLC') style="display:block"  @else style="display:none"  @endif class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Certificate of Organization</a>





                                                    <!--<a href="#" class="btn btn-primary btn-block btn-certi">Certificate of Formation</a>-->

                                                </div>

                                                <div class="col-md-6">

                                                    <a data-toggle="modal" num="SOS-AOI" id="hide2" class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Articles of Incorporation</a>

                                                    <a data-toggle="modal" num="ARTICLES OF ORGANIZATION" id="show2" @if(Auth::user()->corporation=='LLC') style="display:block"  @else style="display:none"  @endif class="btn btn-primary btn-block btn-certi btn3d Certificate-btn btn3d btn-info Certificate-btn openBtn Pro-btn">Articles of Organization</a>



                                                    <!--<a href="#" class="btn btn-primary btn-block btn-certi">Articles of Incorporation</a>-->

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="form-tab">

                                        <label class="col-md-3">Agent Name :</label>

                                        <div class="col-md-6">

                                            <div class="row">

                                                <div class="col-md-4">

                                                    <input type="text" name="agent_fname" id="agent_fname" value="{{$agent->agent_fname}}" class="form-control" placeholder="" >

                                                </div>

                                                <div class="col-md-4">

                                                    <input type="text" name="agent_mname" id="agent_mname" value="{{$agent->agent_mname}}" maxlength="1" class="form-control" placeholder="" >

                                                </div>

                                                <div class="col-md-4">

                                                    <input type="text" name="agent_lname" id="agent_lname" value="{{$agent->agent_lname}}" class="form-control" placeholder="">

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                        <label class="control-label col-md-3">Renewal Date :</label>

                                        <div class="col-md-2">

                                            <input name="agent_expiredate" value="" readonly type="text" id="agent_expiredate" placeholder="Renewal Date" class="textonly form-control">



                                        </div>

                                        <div class="">

                                            <div class="col-md-2">

                                                <a style="display:block;" href="#" target="_blank" class="btn_new btn-renew">Renew Now</a>

                                            </div>

                                        </div>



                                    </div>

                                    <div class="form-tab-title">

                                        <h4>Shareholder Information</h4>

                                    </div>

                                    <div class="form-tab">

                                        <div class="col-md-12">

                                            <input type="checkbox" name="billingtoo" onclick="FillBilling(this.form)">

                                            <label>Same As Agent</label>

                                        </div>

                                    </div>

                                    <div id="education_fields"> </div>



                                    <input class="form-control" name="agent1"  type="hidden" id="agent1" placeholder="First name" class="textonly form-control" />

                                    <input class="form-control" name="agent2"  type="hidden" id="agent2" placeholder="First name" class="textonly form-control" />

                                    <input class="form-control" name="agent3"  type="hidden" id="agent3" placeholder="First name" class="textonly form-control" />

                                    <input class="form-control" name="agent4"  type="hidden" id="agent4" placeholder="First name" class="textonly form-control" />

                                    <input class="form-control" name="agent5"  type="hidden" id="agent5" placeholder="First name" class="textonly form-control" />

                                    <input class="form-control" name="agent6"  type="hidden" id="agent6" placeholder="First name" class="textonly form-control" />

                                    <div class="input_fields_wrap share_tabs_main">

                                        <div class="input_fields_wrap_1">	

                                            <input name="conid[]" value="" type="hidden" placeholder="" id="conid" class="textonly form-control" />

                                            <div class="share_tabs">

                                                <div class="share_tab share_firstn">

                                                    <input type="text" id="agent_fname2" name="agent_fname1[]" class="form-control-insu" placeholder="First Name">

                                                </div>

                                                <div class="share_tab share_m">

                                                    <input type="text" id="agent_mname2" name="agent_mname1[]" class="form-control-insu" placeholder="M">

                                                </div>

                                                <div class="share_tab share_lastn">

                                                    <input type="text" id="agent_lname2" name="agent_lname1[]" class="form-control-insu" placeholder="Last Name">

                                                </div>

                                                <div class="share_tab share_position">

                                                    <select name="agent_position[]" id="agent_position" class="form-control-insu">

                                                        <option value="">Position</option>

                                                        <option value="Agent">Agent</option>

                                                        <option value="CEO">CEO</option>

                                                        <option value="CFO">CFO</option>

                                                        <option value="Secretary">Secretary</option>

                                                        <option  value="Sec">CEO / CFO / Sec.</option>

                                                    </select>



                                                </div>

                                                <div class="share_tab share_persentage"  >

                                                    <input class="form-control-insu txtOnly form-control numeric1 " name="agent_per[]" maxlength="3" style="text-align:center;" type="text" placeholder="" id="agent_per">



                                                </div>

                                                <div class="share_tab share_date">

                                                    <input name="effective_date[]" value="" type="text" placeholder="Effective Date" id="effective_date" class="txtOnly form-control effective_date form-control-insu" >



                                                </div>



                                                <div class="share_add">

                                                    <a href="javascript:void(0)" class="btn btn-danger remove">Remove </a>

                                                    <!--<button type="button" id="add_row1" class="addbtn btn-success">ADD</button>-->

                                                    <!--<button class="btn btn-success addbtn" type="button" onclick="education_fields();"> Add </button>-->



                                                </div>



                                            </div>

                                        </div>

                                    </div>





                                    <div class="share_tabs_other">

                                        <div class="share_tab share_firstn">&nbsp;</div>

                                        <div class="share_tab share_m">&nbsp;</div>

                                        <div class="share_tab share_lastn">&nbsp;</div>

                                        <div class="share_tab share_position">

                                            <label class="share_total">Total :</label>

                                        </div>

                                        <div class="share_tab share_persentage">

                                            <input type="text" name="total" id="total" class="form-control-insu total" style="text-align:center;" value="" placeholder="" readonly>

                                        </div>



                                        <div class="share_add">

                                            <button class="btn btn-success addbtn" type="button" onclick="education_fields();"> Add </button>

                                        </div>

                                    </div>

                                    <div class="form-tab">

                                    <div class="col-md-12">

                                        <div class="col-md-7 col-md-offset-4" style="margin-left: 25%;display:flex;">

                                                    <button type="submit" class="btn primary1 btn-primary1 btn_new_save" style="width:30%;">Save</button>

                                                    <a href='{{url('/Ganesh-Admin/agent')}}' class="btn btn_new_cancel" style="width:30%;"> Cancel </a>

                                                    <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                        </div>

                                    </div>

                                </div>

                                </form>

                                </div>

                                @if(!empty($taxfederal))

                                <div class="tab-pane {{$active5}}" id="5">

                                <form method="post" class="" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">

                                {{csrf_field()}} {{method_field('PATCH')}}

                                <input type="hidden" name="tabtoredirect" value="5">

                                    <div class="form-tab-title">

                                        <h4>For Income-Tax Purpose, Select Type of Corporation :</h4>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-2">Type of Entity: <!-- (IT Purpose) --> </label>

                                        <div class="col-md-2">

                                            <div class="row">

                                                <div class="col-md-12">

                                                    <select type="text" class="form-control" name="typeofservice" id="typeofservice" placeholder="Enter Your Company Name" data-bv-field="typeofservice">

                                                        <option value="">---Select---</option>

                                                        <option value="C Corporation" @if($taxfederal->type_of_entity=='C Corporation') selected @endif>C Corporation</option>

                                                        <option value="S Corporation" @if($taxfederal->type_of_entity=='S Corporation') selected @endif>S Corporation</option>

                                                        <option value="Double Member LLC" @if($taxfederal->type_of_entity=='Double Member LLC') selected @endif>LLC Double Member</option>

                                                        <option value="Single Member LLC" @if($taxfederal->type_of_entity =='Single Member LLC') selected @endif>LLC Single Member</option>

                                                    </select>

                                                </div>

                                            </div>

                                        </div>







                                        <label class="col-md-2">Type of form :</label>

                                        <div class="col-md-2">

                                            <div class="row">

                                                <div class="col-md-12">

                                                    <select type="text" class="form-control" name="typeofcorp1" id="typeofcorp1" placeholder="Enter Your Company Name" onchange="showDiv(this)">

                                                        <option value="{{$agent->typeofcorp1}}">{{$agent->typeofcorp1}}</option>

                                                    </select>

                                                </div>

                                            </div>

                                        </div>



                                        <label class="col-md-2">Effective Date :</label>

                                        <div class="col-md-2">

                                            <div class="row">

                                                <div class="col-md-12">

                                                    <input name="typeofcorp_effect" value="{{$agent->typeofcorp_effect}}" maxlength="10" type="text" placeholder="" id="typeofcorp_effect" class="form-control effective_date"  />

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="federal_tabs_main">

                                        <div class="federal_tabs">

                                            <div class="form-tab">

                                                <div class="col-md-2">

                                                    <label class="control-label">Short Name :</label>

                                                    <input type="text" name="shortname" id="shortname" value="{{$taxfederal->shortname}}" class="form-control" placeholder="IRS" >			

                                                </div>



                                                <div class="col-md-2">

                                                    <div class="row">

                                                        <label class="control-label">Federal ID :</label>

                                                        <input type="text" name="federal_id" id="federal_id" value="{{$agent->federal_id}}" class="form-control" placeholder="99-9999999" >			

                                                    </div></div>



                                                <div class="col-md-2">

                                                    <label class="control-label">Due Date :</label>

                                                    <input name="typeofcorp_effect_2" value="{{$taxfederal->due_date.'-'.date('Y')}}" readonly maxlength="10" type="text" placeholder="" id="typeofcorp_effect_2" class="form-control"  />

                                                </div>

                                                <div class="col-md-2"> 

                                                    <div class="row">

                                                        <label class="control-label">Extension Due Date :</label>

                                                        <input name="extension_due_date" value="{{$taxfederal->extension_due_date.'-'.date('Y')}}" readonly maxlength="10" type="text" placeholder="" id="extension_due_date" class="form-control"  />

                                                    </div>

                                                </div>

                                            </div>

                                        </div></div>







                                    <div class="form-tab-title">

                                        <h4>State</h4>

                                    </div>



                                    <div class="federal_tabs_main">

                                        <div class="federal_tabs">

                                            <div class="form-tab">

                                                <div class="col-md-2">

                                                    <label class="">State :</label>

                                                    <input name="fedral_state" value="{{$taxfederal1->state1}}" type="text" placeholder="" id="fedral_state" class="form-control" readonly="" >

                                                </div>



                                                <div class="col-md-2">

                                                    <div class="row">

                                                        <label class="">State Taxpayer ID :</label>

                                                        <input name="authority" value="{{$agent->authority}}" type="text" placeholder="State Taxpayer ID" id="authority" class="form-control col-md-12" />



                                                    </div>

                                                </div>

                                                <div class="col-md-2">



                                                    <label class="">Due Date :</label>

                                                    <input type="text" class="form-control col-md-12" id="due_date" name="due_date" value="{{$taxfederal1->due_date1.'-'.date('Y')}}" readonly>



                                                </div>

                                                <div class="col-md-2">

                                                    <div class="row">

                                                        <label class="">Extension Due Date :</label>

                                                        <input type="text" class="form-control col-md-12" id="extension_due_date1" name="extension_due_date1" value="{{$taxfederal1->ext_due_date1.'-'.date('Y')}}" readonly>



                                                    </div>

                                                </div></div>

                                        </div>



                                    </div>



                                </div>

                                else

                                <div class="tab-pane" id="5">



                                    <div class="form-tab-title">

                                        <h4>For Income-Tax Purpose, Select Type of Corporation :</h4>

                                    </div>

                                    <div class="form-tab">

                                        <label class="col-md-2">Type of Entity: <!-- (IT Purpose) --> </label>

                                        <div class="col-md-2">

                                            <div class="row">

                                                <div class="col-md-12">

                                                    <select type="text" class="form-control" name="typeofservice" id="typeofservice" placeholder="Enter Your Company Name" data-bv-field="typeofservice">

                                                        <option value="">---Select---</option>

                                                        <option value="C Corporation">C Corporation</option>

                                                        <option value="S Corporation">S Corporation</option>

                                                        <option value="Double Member LLC">LLC Double Member</option>

                                                        <option value="Single Member LLC">LLC Single Member</option>

                                                    </select>

                                                </div>

                                            </div>

                                        </div>







                                        <label class="col-md-2">Type of form :</label>

                                        <div class="col-md-2">

                                            <div class="row">

                                                <div class="col-md-12">

                                                    <select type="text" class="form-control" name="typeofcorp1" id="typeofcorp1" placeholder="Enter Your Company Name" onchange="showDiv(this)">

                                                        <option value="{{$agent->typeofcorp1}}">{{$agent->typeofcorp1}}</option>

                                                    </select>

                                                </div>

                                            </div>

                                        </div>



                                        <label class="col-md-2">Effective Date :</label>

                                        <div class="col-md-2">

                                            <div class="row">

                                                <div class="col-md-12">

                                                    <input name="typeofcorp_effect" value="" maxlength="10" type="text" placeholder="" id="typeofcorp_effect" class="form-control effective_date"  />

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="federal_tabs_main">

                                        <div class="federal_tabs">

                                            <div class="form-tab">

                                                <div class="col-md-2">

                                                    <label class="control-label">Short Name :</label>

                                                    <input type="text" name="shortname" id="shortname" value="" class="form-control" placeholder="IRS" >			

                                                </div>



                                                <div class="col-md-2">

                                                    <div class="row">

                                                        <label class="control-label">Federal ID :</label>

                                                        <input type="text" name="federal_id" id="federal_id" value="" class="form-control" placeholder="99-9999999" >			

                                                    </div></div>



                                                <div class="col-md-2">

                                                    <label class="control-label">Due Date :</label>

                                                    <input name="typeofcorp_effect_2" value="" readonly maxlength="10" type="text" placeholder="" id="typeofcorp_effect_2" class="form-control"  />

                                                </div>

                                                <div class="col-md-2"> 

                                                    <div class="row">

                                                        <label class="control-label">Extension Due Date :</label>

                                                        <input name="extension_due_date" value="" readonly maxlength="10" type="text" placeholder="" id="extension_due_date" class="form-control"  />

                                                    </div>

                                                </div>

                                            </div>

                                        </div></div>







                                    <div class="form-tab-title">

                                        <h4>State</h4>

                                    </div>



                                    <div class="federal_tabs_main">

                                        <div class="federal_tabs">

                                            <div class="form-tab">

                                                <div class="col-md-2">

                                                    <label class="">State :</label>

                                                    <input name="fedral_state" value="" type="text" placeholder="" id="fedral_state" class="form-control" readonly="" >

                                                </div>



                                                <div class="col-md-2">

                                                    <div class="row">

                                                        <label class="">State Taxpayer ID :</label>

                                                        <input name="authority" value="" type="text" placeholder="State Taxpayer ID" id="authority" class="form-control col-md-12" />



                                                    </div>

                                                </div>

                                                <div class="col-md-2">



                                                    <label class="">Due Date :</label>

                                                    <input type="text" class="form-control col-md-12" id="due_date" name="due_date" value="" readonly>



                                                </div>

                                                <div class="col-md-2">

                                                    <div class="row">

                                                        <label class="">Extension Due Date :</label>

                                                        <input type="text" class="form-control col-md-12" id="extension_due_date1" name="extension_due_date1" value="" readonly>



                                                    </div>

                                                </div></div>

                                        </div>



                                    </div>

                                    <div class="form-tab">

                                    <div class="col-md-12">

                                        <div class="col-md-7 col-md-offset-4" style="margin-left: 25%;display:flex;">

                                                    <button type="submit" class="btn primary1 btn-primary1 btn_new_save" style="width:30%;">Save</button>

                                                    <a href='{{url('/Ganesh-Admin/agent')}}' class="btn btn_new_cancel" style="width:30%;"> Cancel </a>

                                                    <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                        </div>

                                    </div>

                                </div>

                                </form>

                                </div>



                                @endif

                                <div class="tab-pane {{$active7}}" id="7">

                                    <div class="responsibility-8">                    

                                        <div id="responsibility">

                                            <h1>History</h1>

                                        </div>

                                    </div>



                                </div>



                                <div class="tab-pane {{$active8}}" id="8">

                                    <div class="responsibility-8">                    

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

                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right" style="width:62%;position:absolute;">

                                                                <a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Conversation</a>

                                                        </div>

                                                        

                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTable">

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

                                                                    @foreach($conversations->where('agentbrokerid',$agent->id) as $key=>$conv)

                                                                    <tr>

                                                                        <td style="text-align:center">{{++$key}}</td>

                                                                        <td style="text-align:center">{{date('m/d/Y',strtotime($conv->creattiondate))}} - {{$conv->day}} - {{$conv->time}}</td>

                                                                        <td>{{$conv->condescription}}</td>

                                                                        <td>{{$conv->connotes}}</td>

                                                                        <td class="action" style="text-align:center;vertical-align:middle;">

                                                                                <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>

                                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deletecoversationsheet',$conv->id)}}"><i class="fa fa-trash"></i></a>

                                                                                <form action="{{ route('deletecoversationsheet',$conv->id) }}" method="post" style="display:none" id="delete-id-{{$conv->id}}">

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

                                                            <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNote" data-toggle="modal" data-target="#myModalnotes">Add Note</a>               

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

                                                                    @foreach($notes->where('noteagentbrokerid',$agent->id) as $key=>$note)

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

                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$note->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deletenotesheet',$note->id)}}"><i class="fa fa-trash"></i></a>

                                                                                <form action="{{ route('deletenotesheet',$note->id) }}" method="post" style="display:none" id="delete-id-{{$note->id}}">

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

                                </form>

                                </div>





                                <div class="tab-pane {{$active6}}" id="6">

                                <form method="post" class="" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">

                                {{csrf_field()}} {{method_field('PATCH')}}

                                <input type="hidden" name="tabtoredirect" value="6">

                                    <div class="form-tab-title">

                                        <h4>Business License</h4>

                                    </div>



                                    <div class="federal_tabs_main">

                                        <div class="federal_tabs {{ $errors->has('business_license_jurisdiction') ? ' has-error' : '' }}">

                                            <div class="federal_tab federal_bl_juris">

                                                <label class="control-label" style="font-size:15px;">Business License Jurisdiction :</label>

                                                <select type="text" class="form-control" id="type_form3" name="business_license_jurisdiction">

                                                    <option value="">Select</option>

                                                    <option value="City" @if($agent->business_license_jurisdiction=='City') selected @endif>City</option>

                                                    <option value="County" @if($agent->business_license_jurisdiction=='County') selected @endif>County</option>

                                                </select>

                                                @if ($errors->has('business_license_jurisdiction'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('business_license_jurisdiction') }}</strong>

                                                </span>

                                                @endif

                                            </div>



                                            <div class="federal_tab federal_bl_city">

                                                <label id="city-change" class="control-label" style="display:none;">City :</label> 

                                                <label id="county-change" class="control-label">County :</label>

                                                <select type="text" class="form-control" id="business_license" name="business_license">

                                                    <option value="{{$agent->business_license}}">

                                                        {{Auth::user()->business_license}}

                                                    </option>

                                                </select>

                                                <input name="business_license2" placeholder="" style="display:none" value="" type="text" id="business_license2" class="form-control" />

                                                @if ($errors->has('business_license'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('business_license') }}</strong>

                                                </span>

                                                @endif

                                            </div>



                                            <div class="federal_tab federal_bl_city">

                                                <label id="city-change1" class="control-label" style="display:none;">City # :</label> 

                                                <label id="county-change1" class="control-label">County # :</label>

                                                <input name="business_license1" placeholder="" value="{{ $agent->business_license1}}" type="text" id="business_license1" class="form-control" />

                                                @if ($errors->has('business_license1'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('business_license1') }}</strong>

                                                </span>

                                                @endif

                                            </div>



                                            <div class="federal_tab federal_bl_lic">

                                                <label id="county-change1" class="control-label">License # :</label>

                                                <input name="business_license3" placeholder="" value="{{ $agent->business_license3}}" type="text" id="business_license1" class="form-control" />

                                                @if ($errors->has('business_license3'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('business_license3') }}</strong>

                                                </span>

                                                @endif

                                            </div>



                                            <div class="federal_tab federal_bl_expire">

                                                <label class="control-label">Expire Date :</label>

                                                <input type="text" class="form-control" id="due_date2" name="due_date2" value="{{$agent->due_date2}}">

                                            </div>

                                        </div>



                                        <div class="federal_tabs">

                                            <div class="federal_tab federal_bl_juris"></div>

                                            <div class="federal_tab federal_bl_city"></div>

                                            <div class="federal_tab federal_bl_city"></div>



                                            <div class="federal_tab federal_bl_lic">

                                                <a style="display:block;" data-toggle="modal" num="{{$agent->id}}" class="btn btn-view-license openBtn Pro-btn btn-yellow">View License</a>

                                                <!--<a href="javascript:void(0);" class="btn btn-success Pro-btn">Renew Now</a>-->

                                            </div>

                                            <div class="federal_tab federal_bl_expire">

                                                <a style="display:block;" href="javascript:void(0);" class="btn btn-renew Pro-btn">Renew</a>

                                                <!--<a href="javascript:void(0);" class="btn btn-success Pro-btn">View License</a>-->

                                            </div>

                                        </div>



                                        <div class="form-tab-title">

                                            <h4>Insurance License Information</h4>

                                        </div>



                                        <div class="profess_tabs_main">

                                            <div class="profess_tabs">

                                                <div class="profess_tab profess_state">

                                                    <label>State :</label>

                                                    <select name="profession_state[]" id="profession_state" class="form-control-insu" placeholder="State">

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

                                                <div class="profess_tab profess_profession">

                                                    <label> Profession :</label>

                                                    <select type="text" class="form-control-insu" id="" name="profession[]">

                                                        <option value="">Select</option>

                                                        <option value="Life">Life</option>

                                                        <option value="Health">Health</option>

                                                        <option value="Life & Health">Life & Health</option>

                                                        <option value="Property & Casualty">Property & Casualty</option>

                                                    </select>

                                                </div>



                                                <div class="profess_tab profess_type_license">

                                                    <label>Type of License ?? :</label>

                                                    <select type="text" name="profession_license_type[]" id="" class="form-control-insu">

                                                        <option value="">Select</option>

                                                        <option value="Agent">Agent</option>

                                                        <option value="Agency">Agency</option>

                                                        <option value="Company Name">Company Name</option>

                                                    </select>

                                                </div>



                                                <div class="profess_tab profess_license">

                                                    <label>License # :</label>

                                                    <input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" >

                                                </div>



                                                <div class="profess_tab profess_due_date">

                                                    <label>Due Date :</label>

                                                    <input name="profession_epr_date[]" placeholder="Effective Date" value="" type="text" id="profession_epr_date" class="form-control-insu effective_date1">

                                                </div>



                                                <div class="profess_add">

                                                    <a href="javascript:void(0);" id="add_button_pro" class="btn_new btn-add btn_professional btn_professional_add"><i class="fa fa-plus" aria-hidden="true"></i></a>

                                                    <!--<button id="add_row" type="button" class="addbtn btn-success">ADD</button>-->

                                                </div>



                                                <div class="profess_tab profess_notes">

                                                    <label>Notes :</label>

                                                    <input name="profession_note[]" placeholder="Note" value="" type="text" id="profession_note" class="form-control-insu">

                                                    <input name="profession_id[]" placeholder="Expire Date" value="" type="hidden" id="" class="form-control-insu">

                                                </div>



                                                <div class="profess_tab profess_type_license">

                                                </div>



                                                <div class="profess_view_license">

                                                    <a style="" num="{{$agent->pro_id}}" class="btn btn-view-license openBtn Pro-btn">View License</a>

                                                </div>



                                                <div class="profess_renew">

                                                    <a style="" href="javascript:void(0);" class="btn btn-renew Pro-btn">Renew Now</a>

                                                </div>



                                            </div>



                                        </div>	



                                    </div>

                                    <div class="form-tab">

                                    <div class="col-md-12">

                                        <div class="col-md-7 col-md-offset-4" style="margin-left: 25%;display:flex;">

                                                    <button type="submit" class="btn primary1 btn-primary1 btn_new_save" style="width:30%;">Save</button>

                                                    <a href='{{url('/Ganesh-Admin/agent')}}' class="btn btn_new_cancel" style="width:30%;"> Cancel </a>

                                                    <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                        </div>

                                    </div>

                                </div>

                                </form>

                                </div>

                                <input type="hidden" class="form-control" id="text1" name="text1" value="">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Modal Convesation Start-->

<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">

        <div class="modal-dialog" style="width:680px;">

            <form method="post" id="saveConversation1" onsubmit="checkValidation();" action="{{ route('addcoversationsheet_ico') }}"

                class="form-horizontal" enctype="multipart/form-data">

                {{ csrf_field() }}



                <!-- Modal content-->

                <div class="modal-content" style="width:770px; padding: 0 !important;">

                    <div class="modal-header icon-header">

                        <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>

                        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Conversation Sheet</h4>

                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}</span>

                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                    </div>

                    <div class="modal-body" style="width:800px;">

                        <div style="max-width:700px; margin:0px auto;">

                            <div class="row mt-3" style="margin-top:20px;">

                                <div class="col-md-4">

                                    <div class="form-group">

                                        <div class="row">

                                            <label class="control-label col-md-5 text-right"

                                                style="padding-right:28px!important;"><strong>Date:</strong></label>

                                            <div class="col-md-5"

                                                style="padding-left:2px!important; padding-right:0px!important">

                                                <!--<input type="text" class="form-control effective_date2"/>-->

                                                <input type="text" name="date" id="date"

                                                    class="form-control" value="{{ date('m/d/Y') }}"

                                                    placeholder="Date" readonly>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="form-group">

                                        <div class="row">

                                            <label class="control-label col-md-3 text-right"

                                                style="padding-left: 0px; padding-right: 25px!important;"><strong>Day:</strong></label>

                                            <div class="col-md-7"

                                                style="padding-right: 0px!important; padding-left: 0px;">

                                                <input type="text" name="day" id="day"

                                                    class="form-control" placeholder="Day"

                                                    value="{{ date('l') }}" readonly>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="form-group">

                                        <div class="row">

                                            <label class="control-label col-md-3"><strong>Time:</strong></label>

                                            <div class="col-md-8" style="width: 174px;">

                                                <input type="text" name="time" id="time"

                                                    class="form-control" value="{{ date('g:i a') }}"

                                                    placeholder="Time" readonly>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="row">

                                <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"

                                            style="width:100px;"><strong>Select:</strong></label>

                                        <div class="col-md-4">

                                            <div class="">

                                                <select class="form-control fsc-input" name="type_user_add"

                                                    id="type_user_add" readonly style="pointer-events:none;appearance:none;">

                                                    <option>Select</option>

                                                    <option>EE-User</option>

                                                    <option >Insurance Company</option>

                                                    <option>Customer</option>

                                                    <option selected>Agent/Agency</option>

                                                </select>

                                            </div>

                                            @if ($errors->has('type_user'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('type_user') }}</strong>

                                                </span>

                                            @endif

                                        </div>

                                        <label class="control-label col-md-4"

                                            style=" text-align:right; width:140px;"><strong>Related to:</strong> <span class="star-required">*</span></label>

                                        <div class="col-md-2">

                                            <div class="">

                                                <select class="form-control" name="conrelatedname" id="conrelatednames">

                                                    <option value="">Select</option>

                                                    @foreach (DB::table('relatednames')->get() as $related)

                                                        <option value="{{ $related->relatednames }}">

                                                            {{ $related->relatednames }}</option>

                                                    @endforeach

                                                </select>

                                            </div>

                                            @if ($errors->has('conrelatedname'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('conrelatedname') }}</strong>

                                                </span>

                                            @endif

                                        </div>

                                        <div class="col-md-2" style="padding-left:6px;display: flex;">

                                            <a class="btn btn-primary" data-toggle="modal"

                                                data-target="#basicExampleModal" class="redius"><i

                                                    class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;

                                            <a class="btn btn-primary modalConveration" data-toggle="modal"

                                                data-target="#basicExampleModal3" class="redius"><i

                                                    class="fa fa-minus"></i></a>

                                        </div>

                                    </div>

                                </div>



                                <div

                                    class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} col-md-7">

                                    <div class="">



                                    </div>

                                </div>

                            </div>



                            <div class="form-group" id="employeeuserid_add" style="display:none;">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right"

                                        style="width:100px;"><strong>EE-User:</strong></label>

                                    <div class="col-md-5">

                                        <select class="form-control" name="employeeuserid">

                                            <option value="">Select</option>

                                            @foreach ($listemployeeuser as $employee)

                                                <option value="{{ $employee->id }}">{{ $employee->fname }}

                                                    {{ $employee->mname }} {{ $employee->lname }}</option>

                                            @endforeach

                                        </select>

                                    </div>



                                </div>

                            </div>

                            <div class="form-group" id="insurancecompanyid_add" style="display:none">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right"

                                        style="width:100px;"><strong>Insurance Company :</strong></label>

                                    <div class="col-md-5">

                                        <select class="form-control" name="insurancecompanyid" readonly style="pointer-events:none;appearance:none;">

                                            <option value="">Select</option>

                                            @foreach ($insuranceCompany as $Company)

                                                <option value="{{ $Company->id }}">{{ $Company->company_name }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>



                                </div>

                            </div>



                            <div class="form-group" id="customerid_add" style="display:none;">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right"

                                        style="width:100px;"><strong>Customer:</strong></label>

                                    <div class="col-md-5">

                                        <select class="form-control" name="customerid">

                                            <option value="">Select</option>

                                            @foreach ($customers as $customer)

                                                <option value="{{ $customer->id }}">{{ $customer->fname }}

                                                    {{ $customer->mname }} {{ $customer->lname }}</option>

                                            @endforeach

                                        </select>

                                    </div>



                                </div>

                            </div>



                            <div class="form-group" id="agentbrokerid_add">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent

                                            / Agency:</strong></label>

                                    <div class="col-md-5">

                                        <select class="form-control" name="agentbrokerid" style="pointer-events:none;appearance:none;" readonly>

                                            <option value="">Select</option>

                                            @foreach ($agentBroker as $agt)

                                                <option value="{{ $agt->id }}" @if($agt->id == $agent->id) selected @endif>{{ $agt->fname }}

                                                    {{ $agt->mname }} {{ $agt->lname }}</option>

                                            @endforeach

                                        </select>

                                    </div>



                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3"

                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong> <span class="star-required">*</span></label>

                                    <div class="col-md-10">

                                        <textarea rows="3" cols="12" class="form-control" name="condescription"></textarea>

                                    </div>

                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3"

                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Details:</strong></label>

                                    <div class="col-md-10">

                                        <textarea rows="3" cols="12" class="form-control" name="connotes"></textarea>

                                    </div>

                                </div>

                            </div>



                            <div class="form-tab-button" style="margin-left:25%">

                                <div class="row">

                                    <div class="col-md-2" style="width:22%"> 

                                        <input class="btn_new_save btn-primary1" id="recInserts" type="submit"

                                            name="submit" value="Save">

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

<div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">

    <div class="modal-dialog" style="width:900px;">

        <form method="post" id="UpdateConversation" action="{{route('updatecoversationsheet')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}

            <input type="hidden" name="cs_id" id="connotes_id" value="">

            <!-- Modal content-->

            <div class="modal-content" style="width:900px;">

                <div class="modal-header">

                <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>

                        <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Conversation Sheet</h4>

                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}</span>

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

                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-5">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Select:</strong></label>

                                    <div class="col-md-8">

                                        <div class="" style="pointer-events:none">

                                            <select class="form-control fsc-input type_users" name="type_user" id="type_user_edit_conversation" readonly style="pointer-events:none;appearance:none;" required="">

                                                <option>Select</option>

                                                <option value="EE-User">Employee / User</option>

                                                <option value="Insurance Company">Insurance Company</option>

                                                <option value="Customer">Customer</option>

                                                <option value="Agent/Agency" selected>Agent / Agency</option>

                                            </select>

                                            <input type="hidden" id="edittype_user_edit_conversation" name="edittype_user_edit_conversation" value>

                                        </div>

                                        @if($errors->has('type_user'))

                                        <span class="help-block">

                                            <strong>{{ $errors->first('type_user') }}</strong>

                                        </span>

                                        @endif

                                    </div>



                                </div>

                            </div>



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

                        <div class="form-group" id="agentbrokerid">

                            <div class="row">

                                <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent / Agency:</strong></label>

                                <div class="col-md-5" style="pointer-events:none">

                                    <select class="form-control" name="editagentbrokerid" id="editagentbrokerid" readonly style="pointer-events:none;appearance:none;">

                                        <option value="">Select</option>

                                        @foreach($agentBroker as $agt)

                                        <option value="{{$agt->id}}" @if($agt->id == $agent->id) selected @endif>{{$agt->fname}} {{$agt->mname}} {{$agt->lname}}</option>

                                        @endforeach                      

                                    </select>

                                </div>



                            </div>

                        </div>

                        

                        <div class="form-group" id="employeeuserid_ins" style="display:none;">

                            <div class="row">

                            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>EE-User:</strong></label>

                                <div class="col-md-5">

                                    <select class="form-control" name="employeeuserid" >

                                        <option value="">Select</option>

                                        @foreach($listemployeeuser as $employee)

                                            <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>

                                        @endforeach                      

                                    </select>

                                </div>

                               

                            </div>

                       </div>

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

                        <div class="form-group" id="customerid_ins" style="display:none;">

                            <div class="row">

                            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Customer:</strong></label>

                                <div class="col-md-5">

                                    <select class="form-control" name="customerid" >

                                        <option value="">Select</option>

                                        @foreach($customers as $customer)

                                            <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>

                                        @endforeach                      

                                    </select>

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

        <form method="post" id="saveNotes" action="{{route('updatenotesheet')}}" class="form-horizontal" enctype="multipart/form-data">

            {{csrf_field()}}



            <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">

            <!-- Modal content-->

            <div class="modal-content" style="width:900px;">

                <div class="modal-header">

                <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>

                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Note</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>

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

                            <div class="form-group col-md-5">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right" style="width:110px;"><strong>Select:</strong></label>

                                    <div class="col-md-8" style="width: 193px; padding-right: 0px;pointer-events:none">

                                        <div class="">

                                            <select class="form-control fsc-input" name="notetype_user" id="note_type_user_edit">

                                                <option>Select</option>

                                                <option value="EE-User">Employee / User</option>

                                                <option value="Insurance Company">Insurance Company</option>

                                                <option value="Customer">Customer</option>

                                                <option value="Agent/Agency" selected>Agent / Agency</option>

                                            </select>

                                            <input type="hidden" id="editnote_type_user_edit" name="editnote_type_user_edit" value>

                                        </div>

                                    </div>



                                </div>

                            </div>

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

                        <div class="form-group" id="noteagentbrokerid">

                            <div class="row">

                                <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent / Agency:</strong></label>

                                <div class="col-md-5" style="pointer-events:none">

                                    <select class="form-control" name="editnoteagentbrokerid" id="editnoteagentbrokerid" readonly style="pointer-events:none;appearance:none;">

                                        <option value="">Select</option>

                                        @foreach($agentBroker as $agt)

                                        <option value="{{$agt->id}}" @if($agent->id == $agt->id) selected @endif>{{$agt->fname}} {{$agt->mname}} {{$agt->lname}}</option>

                                        @endforeach                      

                                    </select>

                                </div>

                            </div>

                        </div>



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

<!--Modal Notes End-->

<div id="alertss11" class="modal fade" role="dialog" >

      <div class="modal-dialog">

         Email Update

        <div class="modal-content" style="background-color: #ededed;">

          <div class="modal-header">

      <button type="button" class="close" data-dismiss="modal">&times;</button>

            <h4 class="modal-title">Email Update</h4>

          </div>

          <div class="modal-body">

            <p>There is no change in Email to update.</p>

          </div>

          <div class="modal-footer">

            <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>

          </div>

        </div>



      </div>

    </div>

    <div id="alertss12" class="modal fade" role="dialog" >

      <div class="modal-dialog">

         Email Update

        <div class="modal-content" style="background-color: #ededed;">

          <div class="modal-header">

      <button type="button" class="close" data-dismiss="modal">&times;</button>

            <h4 class="modal-title">Email Update</h4>

          </div>

          <div class="modal-body">

            <p>Email is updated!</p>

          </div>

          <div class="modal-footer">

            <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>

          </div>

        </div>



      </div>

    </div>

<script>

    $(document).ready(function(){

        $('#insuranceCompanyNote').on('click',function() {

            $('.NoteTitleLeft').html('{{$agent->agent_id}}');

            $('.NoteTitleRight').html('{{$agent->company_name}}');

            $('#notetype_user').val('Agent / Agency');

            $('#notetype_user').attr('style','pointer-events:none');

            $('#notetype_user').attr('readonly','readonly');

            $('#noteagentbrokerid').show();

            $('#noteagentagency').val("{{$agent->id}}");

            $('#noteagentagency').attr('style','pointer-events:none');

            $('#noteagentagency').attr('readonly','readonly');

            $('#moduletoredirect_note').val('agent');

        });

        var table = $('#ContactDataTable').DataTable( {

        dom: 'Bfrtip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

            "searchable": true,

            "orderable": true,

            "targets": [1,2,3,4,5],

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

                text:      '<img src="{{asset('/public/admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'excelHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'csvHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'pdfHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'print',

                text:      '<img src="{{asset('/public/admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ]



    } );



    



    var table7 = $('#ConversationDataTable').DataTable( {

        dom: 'Bfrtip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

                "searchable": true,

                "orderable": true,

                "targets": [1,2,3]

            },

            {

                "searchable": false,

                "orderable": false,

                "targets": [0,4]

            }

        ],

        "order": [[ 1, 'asc' ]],

        buttons: [

            {

                extend:    'copyHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'excelHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'csvHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'pdfHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'print',

                text:      '<img src="{{asset('/public/admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ]

    } );

    var table8 = $('#NotesDataTable').DataTable( {

        dom: 'Bfrtip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

                "searchable": true,

                "orderable": true,

                "targets": [1,2,3]

            },

            {

                "searchable": false,

                "orderable": false,

                "targets": [0,4]

            }

        ],

        "order": [[ 1, 'asc' ]],

        buttons: [

            {

                extend:    'copyHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'excelHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'csvHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'pdfHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'print',

                text:      '<img src="{{asset('/public/admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ]



    } );



    $('input.global_filter').on( 'keyup click', function () {

        filterGlobal();

    } );



    $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );



    table.on( 'order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();

    

    table7.on( 'order.dt search.dt', function () {

        table7.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();



    table8.on( 'order.dt search.dt', function () {

        table8.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();



    

    

        $('#permenant_note_add').on('click',function() {

                $('#notesrelatedcat').find('option[text="Permenant Note"]').val();

                $('#myModalnotes').modal('show');

            });

        $(document).on('click','#update_email',function() {

            var email = $('#email').val();

            var old_email = "{{$agent->email}}";

            if(old_email == email)

            {

                $('#alertss11').modal('show');

            }

            else

            {

                $.ajax({

                type: "post",

                url: "{{ route('agent.updateemail', $agent->id) }}",

                dataType: "json",

                data: {

                    email: email,

                },

                success: function(data) {

                    $('#alertss12').modal('show');

                    location.reload();

                }

            });

            }

            

        });

        $('#update_email').show();

        if ($('#telephone_type1').val() == 'Office')

        {

        document.getElementById('ext1').removeAttribute('readonly');

        }

        else

        {

        document.getElementById('ext1').readOnly = true;

        $('#ext1').val('');

        }

        if ($('#telephone_type2').val() == 'Office')

        {

        document.getElementById('ext2').removeAttribute('readonly');

        }

        else

        {

        document.getElementById('ext2').readOnly = true;

        $('#ext2').val('');

        }

            $("#myTab").on("click", function (e) {

        //debugger

        //var ref_this = $("ul.tabs li a.active");

                $('#edit_telephone_type1').on('change',function() {

                    if ($('#edit_telephone_type1').val() == 'Office')

                    {

                    document.getElementById('edit_ext1').removeAttribute('readonly');

                    }

                    else

                    {

                    document.getElementById('edit_ext1').readOnly = true;

                    $('#edit_ext1').val('');

                    }

                });

                $('#edit_telephone_type2').on('change',function() {

                    if ($('#edit_telephone_type2').val() == 'Office')

                    {

                    document.getElementById('edit_ext2').removeAttribute('readonly');

                    }

                    else

                    {

                    document.getElementById('edit_ext2').readOnly = true;

                    $('#edit_ext2').val('');

                    }

                });

        var target = $(e.target).attr("href");

        if (target == '#1')

             $('#update_email').show();

        else

        $('#update_email').hide();



       });

    $(document).on('change', '#typeofservice', function()

    {

    //console.log('htm');

    var id = $(this).val();

    $.get('{!!URL::to(' / faderal')!!}?id=' + id, function(data)

    {





    //$('#typeofcorp').empty();

    $('#typeofcorp1').empty();

    $('#due_date').empty();

    $('#type_form').empty();

    $('#due_date1').empty();

    $('#type_form1').empty();

    $('#fedral_state').empty();

    $('#typeofcorp_effect_2').empty();

    $('#frequency_due_date').empty();

    $('#extension_due_date').empty();

    $('#extension_due_date1').empty();

    $('#shortname').empty();

    $.each(data, function(index, subcatobj)

    {

    var date = <?php echo - date('Y'); ?>;

    var dd = subcatobj.due_date + date;

    var exdate = subcatobj.extension_due_date + date;

    var dd1 = subcatobj.due_date1 + date;

    var dd2 = subcatobj.ext_due_date1 + date;

    //alert(subcatobj.shortname);

//$('#typeofcorp').val(subcatobj.authority_name); 

    $('#typeofcorp1').append('<option value="' + subcatobj.type + '">' + subcatobj.type + '</option>');

    $('#type_form').append('<option value="' + subcatobj.telephone + '">' + subcatobj.telephone + '</option>');

    $('#due_date').val(subcatobj.address);

    $('#due_date1').val(subcatobj.address);

    $('#frequency_due_date').val(subcatobj.address);

    $('#form_authority').val(subcatobj.zip);

    $('#typeofcorp_effect_2').val(dd);

    $('#fedral_state').val(subcatobj.state1);

    $('#type_form1').val(subcatobj.form1);

    $('#due_date').val(dd1);

    $('#extension_due_date').val(exdate);

    $('#shortname').val(subcatobj.shortname);

    $('#extension_due_date1').val(dd2);

    })

    });

    });

    });</script>

<script type="text/javascript">

    function filterGlobal () {

    $('#example').DataTable().search(

        $('#global_filter').val(),

        $('#global_regex').prop('checked'),

        $('#global_smart').prop('checked')

    ).draw();

}

 

function filterColumn ( i ) {

    $('#example').DataTable().column( i ).search(

        $('#col'+i+'_filter').val(),

        $('#col'+i+'_regex').prop('checked'),

        $('#col'+i+'_smart').prop('checked')

    ).draw();

}

        function isNumberKey(evt) {

            var charCode = (evt.which) ? evt.which : evt.keyCode

            if (charCode > 31 && (charCode < 48 || charCode > 57))

                return false;

            return true;

        }



    function getContact(id) {

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            $.ajax({

                type: "post",

                url: "{{ route('editAgentContactInfo') }}",

                data: {

                    id: id

                },

                success: function(data) {

                    $('#edit_typename').val(data['nametype']);

                    $('#edit_fname').val(data['fname']);

                    $('#edit_mname').val(data['mname']);

                    $('#edit_lname').val(data['lname']);                    

                    $('#edit_address1').val(data['address1']);

                    $('#edit_address2').val(data['address2']);

                    $('#edit_countries_states1').val(data['country']);

                    if(data['country'] == 'USA')

                    {

                        $("#edit_telephone1").mask("(999) 999-9999");

                        $("#edit_telephone2").mask("(999) 999-9999");

                        $("#edit_fax").mask("(999) 999-9999");

                        $("#edit_zip").mask("99999");

                    }

                    else

                    {

                        $("#edit_telephone1").mask("99999 99999");

                        $("#edit_telephone2").mask("99999 99999");

                        $("#edit_fax").mask("99999 99999");

                        $("#edit_zip").mask("999999");

                    }

                    $('#edit_city').val(data['city']);

                    $('#edit_state').val(data['state']);

                    $('#edit_zip').val(data['zip']);

                    $('#edit_telephone1').val(data['telephone1']);

                    $('#edit_telephone_type1').val(data['telephone1_type']);

                    $('#edit_ext1').val(data['ext1']);

                    if(data['telephone1_type'] == 'Office')

                    {

                        $('#edit_ext1').removeAttr('readonly');

                    }

                    else

                    {

                        $('#edit_ext1').attr('readonly','readonly');

                        $('#edit_ext1').val('');

                    }

                    if(data['telephone2_type'] == 'Office')

                    {

                        $('#edit_ext2').removeAttr('readonly');

                    }

                    else

                    {

                        $('#edit_ext2').attr('readonly','readonly');

                        $('#edit_ext2').val('');

                    }

                    $('#edit_telephone2').val(data['telephone2']);

                    $('#edit_telephone_type2').val(data['telephone2_type']);

                    $('#edit_ext2').val(data['ext2']);

                    $('#edit_fax').val(data['fax']);

                    $('#edit_email').val(data['email']);

                    $('#editcontactid').val(data['id']);

                    $('#editContact').modal('show');

                }

            });

        }

    function checkemail1()

            {

            var email = document.getElementById("email").value;

            //alert(client_id);

            if (email)

            {

            $.ajax({

            type: 'get',

                    url: '{!!URL::to(' / getemail')!!}',

                    data: {

                    email:email,

                    },

                    success: function (response) {

                    $('#email_status1').html(response);

                    if (response == "OK")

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

            $('#email_status1').html("");

            return false;

            }

            }



    function checkall1()

            {

            var emailhtml = document.getElementById("email_status1").innerHTML;

            if ((emailhtml) == "OK")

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

    

    var basic_country = "{{$agent->basic_country}}";

    if(basic_country == 'USA')

    {

        $("#basic_telephone1").mask("(999) 999-9999");

        $("#basic_telephone2").mask("(999) 999-9999");

        $("#basic_fax").mask("(999) 999-9999");

        $("#basic_zip").mask("99999");

    }

    else {

        $("#basic_telephone1").mask("99999 99999");

        $("#basic_telephone2").mask("99999 99999");

        $("#basic_fax").mask("99999 99999");

        $("#basic_zip").mask("999999");

    }

    

    $("#fax").mask("(999) 999-9999");

    $("#telephone1").mask("(999) 999-9999");

    $("#telephone2").mask("(999) 999-9999");

    $(".ext").mask("99999");

    $("#zip").mask("99999");

    $("#mobile_no").mask("(999) 999-9999");

    $("#federal_id").mask("99-9999999");</script>



<script>

    var dat2 = $('#basic_ext1').val();

    $('#basic_telephone_type1').on('change', function() {

    if (this.value == 'Office')

            {

            document.getElementById('basic_ext1').removeAttribute('readonly');

            $('#basic_ext1').val();

            }

    else

            {

            document.getElementById('basic_ext1').readOnly = true;

            $('#basic_ext1').val('');

            }

    })

</script>

<script>

            var dat2 = $('#basic_ext2').val();

    $('#basic_telephone_type2').on('change', function() {

    if (this.value == 'Office')

            {

            document.getElementById('basic_ext2').removeAttribute('readonly');

            $('#basic_ext2').val();

            }

    else

            {

            document.getElementById('basic_ext2').readOnly = true;

            $('#basic_ext2').val('');

            }

    })

</script>



<script>

    var dat2 = $('#ext1').val();

    $('#telephone_type1').on('change', function() {

        if (this.value == 'Office')

        {

            document.getElementById('ext1').removeAttribute('readonly');

            // $('#ext1').val();

        }

        else

        {

            document.getElementById('ext1').readOnly = true;

            $('#ext1').val('');

        }

    });

    $('#edit_telephone_type1').on('change', function() {

        if (this.value == 'Office')

        {

            document.getElementById('edit_ext1').removeAttribute('readonly');

        }

        else

        {

            document.getElementById('edit_ext1').readOnly = true;

            $('#edit_ext1').val('');

        }

    });

</script>

<script>

            var dat2 = $('#ext2').val();

    $('#telephone_type2').on('change', function() {

    if (this.value == 'Office')

            {

            document.getElementById('ext2').removeAttribute('readonly');

            $('#ext2').val();

            }

    else

            {

            document.getElementById('ext2').readOnly = true;

            $('#ext2').val('');

            }

    });

    $('#edit_telephone_type2').on('change', function() {

    if (this.value == 'Office')

    {

        document.getElementById('edit_ext2').removeAttribute('readonly');

    }

    else

    {

        document.getElementById('edit_ext2').readOnly = true;

        $('#edit_ext2').val('');

    }

    });

</script>





<script>

            function show1(){

            document.getElementById('div1').style.display = 'none';

            document.getElementById('div2').style.display = 'block';

            }

    function show2(){

    document.getElementById('div1').style.display = 'block'; document.getElementById('div2').style.display = 'none';

    }

</script>



<script>

    $(document).on("change", "#basic_state", function() {

    $var = $(this).val();

    $('#state_of_formation').val($var);

    $('#fedral_state').val($var);

    });</script>





<script>

    $(function() {

    $(".effective_date").datepicker();

    });</script>



<script>

    $(document).ready(function(){

        var id = $(".countryId").val();

        if (id == 'USA') {

            $("#basic_telephone1").mask("(999)-999-9999");

            $("#basic_telephone2").mask("(999)-999-9999");

            $("#basic_fax").mask("(999)-999-9999");

            $("#basic_zip").mask("99999");

        } else if (id == 'IND') {

            $("#basic_telephone1").mask("99999 99999");

            $("#basic_telephone2").mask("99999 99999");

            $("#basic_fax").mask("99999 99999");

            $("#basic_zip").mask("999999");

        }

        $(document).on('change', '.countryId', function() {

            var id = $(this).val();

            if (id == 'USA') {

                $("#basic_telephone1").mask("(999)-999-9999");

                $("#basic_telephone2").mask("(999)-999-9999");

                $("#basic_fax").mask("(999)-999-9999");

                $("#basic_zip").mask("99999");

            } else if (id == 'IND') {

                $("#basic_telephone1").mask("99999 99999");

                $("#basic_telephone2").mask("99999 99999");

                $("#basic_fax").mask("999 999 9999");

                $("#basic_zip").mask("999999");

            }

        });

        $(document).on('change', '.countryId1', function() {

            var id = $(this).val();

            if (id == 'USA') {

                $("#telephone1").mask("(999)-999-9999");

                $("#telephone2").mask("(999)-999-9999");

                $("#fax").mask("(999)-999-9999");

                $("#zip").mask("99999");

            } else if (id == 'IND') {

                $("#telephone1").mask("99999 99999");

                $("#telephone2").mask("99999 99999");

                $("#fax").mask("999 999 9999");

                $("#zip").mask("999999");

            }

        });

        $(document).on('change', '#edit_countries_states1', function() {

            var id = $(this).val();

            if (id == 'USA') {

                $("#edit_telephone1").mask("(999)-999-9999");

                $("#edit_telephone2").mask("(999)-999-9999");

                $("#edit_fax").mask("(999)-999-9999");

                $("#edit_zip").mask("99999");

            } else if (id == 'IND') {

                $("#edit_telephone1").mask("99999 99999");

                $("#edit_telephone2").mask("99999 99999");

                $("#edit_fax").mask("999 999 9999");

                $("#edit_zip").mask("999999");

            }

        });

        $(document).on('change', '#basic_country', function() {

            var id = $(this).val();

            if (id == 'USA') {

                $("#basic_telephone1").mask("(999)-999-9999");

                $("#basic_telephone2").mask("(999)-999-9999");

                $("#basic_fax").mask("(999)-999-9999");

                $("#basic_zip").mask("99999");

            } else if (id == 'IND') {

                $("#basic_telephone1").mask("99999 99999");

                $("#basic_telephone2").mask("99999 99999");

                $("#basic_fax").mask("999 999 9999");

                $("#basic_zip").mask("999999");

            }

        });

        $(document).on('click','#addContactInfo',function() {

            var agent_id = $('#adminformId').val();

            var typename = $('#typename1').val();

            var fname = $('#fname1').val();

            var mname = $('#mname1').val();

            var lname = $('#lname1').val();

            var name = typename+' '+fname+' '+mname+' '+lname;

            var address1 = $('#address1').val();

            var address2 = $('#address2').val();

            var country = $('#countries_states1').val();

            var city = $('#city').val();

            var state = $('#state').val();

            var zip = $('#zip').val();

            var telephone1 = $('#telephone1').val();

            var telephone_type1 = $('#telephone_type1').val();

            var ext1 = $('#ext1').val();

            var telephone2 = $('#telephone2').val();

            var telephone_type2 = $('#telephone_type2').val();

            var ext2 = $('#ext2').val();

            var fax = $('#fax').val();

            var email = $('#email').val();

            if (typename == "" || fname == "" || lname == "" || address1 == "" || country == "" || city == "" || state == "" || zip == "" || telephone1 == "" || telephone_type1 == "" || email == "") {

                alert("Please Fill All Required Field");

                return false;

            } else {

                $.ajaxSetup({

                    headers: {

                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                    }

                });

                $.ajax({

                    url: "{{ route('agent.addagentContactInfo') }}",

                    type: "post",

                    data: {

                        typename: typename,

                        fname: fname,

                        mname: mname,

                        lname: lname,

                        address1: address1,

                        address2: address2,

                        country: country,

                        city: city,

                        state: state,

                        zip: zip,

                        telephone1: telephone1,

                        telephone_type1: telephone_type1,

                        ext1: ext1,

                        telephone2: telephone2,

                        telephone_type2: telephone_type2,

                        ext2: ext2,

                        fax: fax,

                        email: email,

                        id: agent_id,

                    },

                    // dataType: "json",

                    success: function(response) {

                        $('#addContact').modal('hide');

                        if (response['data'] === true) {

                            $.ajax({

                                url: "{{ route('ajax-action') }}",

                                method: "POST",

                                data: {

                                    message: "Contact added successfully!"

                                },

                                success: function(response) {

                                // Reload the page after the Ajax request is successful

                                window.location.href = '{{url("Ganesh-Admin/agent/")."/".$agent->id}}/edit?tab=2';

                                },

                                error: function(xhr, status, error) {

                                // Handle error if needed

                                console.error(xhr.responseText);

                                }

                            });

                        }



                    }

                });

            }

        });

        $(document).on('click','#editContactInfo',function() {

            var editcontactid = $('#editcontactid').val();

            var agent_id = $('#adminformId').val();

            var typename = $('#edit_typename').val();

            var fname = $('#edit_fname').val();

            var mname = $('#edit_mname').val();

            var lname = $('#edit_lname').val();

            var name = typename+' '+fname+' '+mname+' '+lname;

            var address1 = $('#edit_address1').val();

            var address2 = $('#edit_address2').val();

            var country = $('#edit_countries_states1').val();

            var city = $('#edit_city').val();

            var state = $('#edit_state').val();

            var zip = $('#edit_zip').val();

            var telephone1 = $('#edit_telephone1').val();

            var telephone_type1 = $('#edit_telephone_type1').val();

            var ext1 = $('#edit_ext1').val();

            var telephone2 = $('#edit_telephone2').val();

            var telephone_type2 = $('#edit_telephone_type2').val();

            var ext2 = $('#edit_ext2').val();

            var fax = $('#edit_fax').val();

            var email = $('#edit_email').val();

            if (typename == "" || fname == "" || lname == "" || address1 == "" || country == "" || city == "" || state == "" || zip == "" || telephone1 == "" || telephone_type1 == "" || email == "") {

                alert("Please Fill All Required Field");

                return false;

            } else {

                $.ajaxSetup({

                    headers: {

                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                    }

                });

                $.ajax({

                    url: "{{ route('agent.updateagentContactInfo') }}",

                    type: "post",

                    data: {

                        typename: typename,

                        fname: fname,

                        mname: mname,

                        lname: lname,

                        address1: address1,

                        address2: address2,

                        country: country,

                        city: city,

                        state: state,

                        zip: zip,

                        telephone1: telephone1,

                        telephone_type1: telephone_type1,

                        ext1: ext1,

                        telephone2: telephone2,

                        telephone_type2: telephone_type2,

                        ext2: ext2,

                        fax: fax,

                        email: email,

                        agent_id: agent_id,

                        id: editcontactid,

                    },

                    // dataType: "json",

                    success: function(response) {

                        $('#editContact').modal('hide');

                        $.ajax({

                                url: "{{ route('ajax-action') }}",

                                method: "POST",

                                data: {

                                    message: "Contact updated successfully!"

                                },

                                success: function(response) {

                                // Reload the page after the Ajax request is successful

                                    window.location.href = '{{url("Ganesh-Admin/agent/")."/".$agent->id}}/edit?tab=2';

                                },

                                error: function(xhr, status, error) {

                                // Handle error if needed

                                console.error(xhr.responseText);

                                }

                            });



                    }

                });

            }

        });

    $('.openBtn').on('click', function()

    {



    //console.log('htm');

    var num = $(this).attr("num"); //alert(num);

//alert(num);

    $.get('{!!URL::to(' / getimage')!!}?id=' + num, function(data){// alert();

    if (data == "")

    {





    if (num === 'SOS Certificate')

            {

            $('.col2').html('Certificate of Corporation');

            }

    else if (num === 'SOS-AOI')

            {

            $('.col2').html('Articles of Incorporation');

            }

    else

            {

            $('.col2').html('License');

            }

    $('#myModal2').modal({show:true}); // alert('File Not Uploaded');  

    }

    else

    {



    $.each(data, function(index, subcatobj)

    { //alert();

    if (num === subcatobj.upload_name)

            {

            if (subcatobj.upload_name === 'SOS Certificate')

                    {

                    $('.col1').html('Certificate of Corporation');

                    }

            else if (subcatobj.upload_name === 'SOS-AOI')

                    {

                    $('.col1').html('Articles of Incorporation');

                    }

            else

                    {

                    $('.col1').html('License');

                    }

            $('#myModal').modal({show:true});

            $('#viewmodel').html(
                '<embed src="{{ url("public/adminupload") }}/' + subcatobj.upload + '" width="100%" height="300px">'
            );

            }

    else

            {

//alert();

            }

    });

    }

    });

    });

    });</script>



<script>

    function FillPhical(f)

    {

        if (f.billingphical.checked == true) {

        f.physical_1.value = f.basic_address1.value;

        f.physical_2.value = f.basic_address2.value;

        f.physical_city.value = f.basic_city.value;

        f.physical_zip.value = f.basic_zip.value;

        f.physical_state.value = f.basic_state.value;

        $('#physical_1').attr('readonly',true);

        $('#physical_2').attr('readonly',true);

        $('#physical_city').attr('readonly',true);

        $('#physical_zip').attr('readonly',true);

        $('#physical_state').attr('readonly',true);

        $('#physical_state').attr('style','pointer-events:none;appearance:none;');

        }

        else

        {

        f.physical_1.value = '';

        f.physical_2.value = '';

        f.physical_city.value = '';

        f.physical_zip.value = '';

        f.physical_state.value = '';

        $('#physical_1').removeAttr('readonly');

        $('#physical_2').removeAttr('readonly');

        $('#physical_city').removeAttr('readonly');

        $('#physical_zip').removeAttr('readonly');

        $('#physical_state').removeAttr('readonly');

        $('#physical_state').removeAttr('style');

        }



    }

    function FillPhical1(f)

    {

        if (f.billingphical.checked == true) {

        f.physical_1.value = f.basic_address1.value;

        f.physical_2.value = f.basic_address2.value;

        f.physical_city.value = f.basic_city.value;

        f.physical_zip.value = f.basic_zip.value;

        f.physical_state.value = f.basic_state.value;

        }

    }

</script>



<script>

    function FillFax(f)

    {

    if (f.billingfax.checked == true) {

    f.fax.value = f.basic_fax.value;

    }

    else

    {

    f.fax.value = '';

    }

    }

</script>



<script>

    $(document).ready(function(){

        var selectedCountry = $("#fedral_state option:selected").val(); //alert(selectedCountry);

        var id = $('#physical_county').val(); // alert(id);

        $.get('{!!URL::to('getcountycod')!!}?id=' + id, function(data)

        {

        $('#physical_county_no').empty();

        $.each(data, function(index, subcatobj)

        {

        $('#physical_county_no').val(subcatobj.countycode);

        })



        });

        $(document).on('click', '.toggle-password', function() {

                $(this).toggleClass("fa-eye fa-eye-slash");

                var input = $($(this).attr('toggle'));

                input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type',

                    'password')

            });

    $(document).on('change', '#physical_county', function()

    {

    var selectedCountry = $("#fedral_state option:selected").val(); //alert(selectedCountry);

    var id = $(this).val(); // alert(id);

    $.get('{!!URL::to('getcountycod')!!}?id=' + id, function(data)

    {

    $('#physical_county_no').empty();

    $.each(data, function(index, subcatobj)

    {

    $('#physical_county_no').val(subcatobj.countycode);

    })



    });

    });

    });</script>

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

    function FillBilling(f)

    {

    var vv = $("#agent_fname1").val();

    var vv1 = $("#agent_mname1").val();

    var vv2 = $("#agent_lname1").val();

    var vv3 = $("#agent_position11").val();

    var vv4 = $("#agent_per11").val();

    var vv5 = $("#effective_date").val(); //alert(vv4)

    var k = $("#agent1").val();

    var k1 = $("#agent2").val();

    var k2 = $("#agent3").val();

    var k3 = $("#agent4").val();

    var k4 = $("#agent5").val();

    var k5 = $("#agent6").val();

    //alert(vv);

    if (f.billingtoo.checked == true) {

    f.agent_fname2.value = f.agent_fname.value;

    f.agent_mname2.value = f.agent_mname.value;

    f.agent_lname2.value = f.agent_lname.value;

    if (vv3 == 'Agent' || k3 == 'Agent')

    {

    $("#agent_fname1").val(k);

    $("#agent_mname1").val(k1);

    $("#agent_lname1").val(k2);

    $("#agent_position11").val(k3);

    $("#agent_per11").val(k4);

    $("#effective_date").val(k5);

    $("#agent_position11").append("<option selected value='Agent'>Agent</option>");

    $('#input_fields_wrap_2').css('background', '#438bd6').css('padding', '10px 0 1px 0').css('height', '75px');

    }

    else {

    $("#agent_position").empty();

    $("#agent_position").append("<option value=''>Position</option><option  @if(empty($agent->agent_position)) Selected @else disabled  @endif value='Agent'>Agent</option><option value='CEO' @if(empty($ceo->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CEO</option><option value='CFO' @if(empty($cfo->agent_position)) @else   disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CFO</option><option value='Secretary' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Secretary</option><option value='Sec' @if(empty($sec->agent_position)) @else  disabled @endif @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");

    $('.input_fields_wrap_1').css('background', '#438bd6').css('padding', '10px 0 1px 0').css('height', '75px');

    }

    }



    else

    { //alert(f.agent_fname1.value);

    f.agent_fname2.value = '';

    f.agent_mname2.value = '';

    f.agent_lname2.value = '';

    if (vv3 == 'Agent' || k3 == 'Agent')

    {

    $("#agent1").val(vv);

    $("#agent2").val(vv1);

    $("#agent3").val(vv2);

    $("#agent4").val(vv3);

    $("#agent5").val(vv4);

    $("#agent6").val(vv5);

    $("#agent_position11").empty();

    $("#agent_fname1").val(''); $("#agent_per11").val('');

    $("#agent_mname1").val(''); $("#agent_lname1").val(''); $("#effective_date").val('');

    $('#input_fields_wrap_2').css('background', 'transparent').css('padding', '0');

    }

    $("#agent_position").empty();

    $("#agent_position").append("<option value=''>Position</option><option value='Agent'  @if(empty($agent->agent_position))  @else disabled   @endif>Agent</option><option value='CEO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($ceo->agent_position))  @else disabled   @endif >CEO</option><option value='CFO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($cfo->agent_position))  @else disabled   @endif>CFO</option><option value='Secretary' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Secretary</option><option @if(empty($sec->agent_position))  @else disabled @endif value='Sec'   @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");

    $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '0');

    }

    }

</script>



<script type="text/javascript">

    $(function () {

    $("#type_form3").change(function () {

    var selectedText = $('#fedral_state_1').val() //$(this).find("#fedral_state_1").text();

//alert(selectedText);

            var selectedValue = $(this).val();

    if (selectedValue == 'County')

            {

            var val = $('#physical_county_no').val();

            var val1 = $('#physical_county').val();

            $('#business_license1').val(val);

            $('#business_license2').append('<option value="' + val1 + '">' + val1 + '</option>');

            $("#county-change").show();

            $("#county-change1").show();

            $("#city-change").hide();

            $("#city-change1").hide();

            }

    else if (selectedValue == 'City')

            {

            var val2 = $('#physical_city').val();

            $('#business_license1').val('');

            $('#business_license2').val('');

            $('#business_license2').append('<option value="' + val1 + '">' + val1 + '</option>');

//$('#business_license2').append('<input tpye="" name="" value="'+val2+'"'>'); 

            $("#county-change").hide();

            $("#county-change1").hide();

            $("#city-change").show();

            $("#city-change1").show();

            }

    else

            {

            $("#county-change").show();

//$("#county-change1").show();

            }

    });

    });</script>



<script>

    $(document).ready(function(){

        $('#AgentNote').on('click',function() {

            $('.NoteTitleLeft').html('{{$agent->agent_id}}');

            $('.NoteTitleRight').html('{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}');

            $('#notetype_user').val('Agent/Agency');

            $('#notetype_user').attr('style','pointer-events:none;appearance:none;');

            $('#notetype_user').attr('readonly','readonly');

            $('#noteagentbrokerid').show();

            $('#noteagentagency').val("{{$agent->id}}");

            $('#noteagentagency').attr('style','pointer-events:none;appearance:none;');

            $('#noteagentagency').attr('readonly','readonly');

            $('#moduletoredirect_note').val('agent');

        });

    $(document).on('change', '#type_form3', function()

    {

    var selectedCountry = $('#company_state').val();

    var physical_county = $('#physical_county').val();

    var physical_city = $('#physical_city').val(); //alert(physical_city);

// alert(selectedCountry);

    var id = $(this).val();

    $.get('{!!URL::to('getcount')!!}?id=' + id + '&state=' + selectedCountry, function(data)

    {

    $('#business_license2').empty();

    $('#business_license2').append('<option value="">Select</option>');

    if (physical_city)

    {

    $('#business_license3').val(physical_city);

    $('#business_license2').hide();

    $('#business_license3').show();

    }



    $.each(data, function(index, subcatobj)

    {



    if (subcatobj.county == physical_county)

    {

    $('#business_license3').hide();

    $('#business_license2').show();

    $('#business_license2').append('<option value="' + physical_county + '" selected>' + physical_county + '</option>');

    }

    else

    {

    $('#business_license2').append('<option value="' + subcatobj.county + '">' + subcatobj.county + '</option>');

    }





    })



    });

    });

    });</script>

<script>

    $(document).on("change", ".numeric1", function() {



    var sum = 0;

    $(".numeric1").each(function(){

    sum += + $(this).val().replace("%", "");

    var num = parseFloat($(this).val());

    $(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "%");

    //$(".numeric2").val(num.toFixed(2)); 

    if ($(this).val() == 'NaN%')

    {

    // alert();

    // $(this).val(parseFloat($(this).val('0')).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"%");

    $(this).val('0.00%');

    }

    });

    if (sum > 100)

            {

            $(".total").val(sum.toFixed(2) + "%");

            $('.btn-primary1').addClass("disabled");

            }

    else if (sum < 100)

            {

            $(".total").val(sum.toFixed(2) + "%");

            $('.btn-primary1').addClass("disabled");

            }

    else if (sum = 100)

            {

            $(".total").val(sum.toFixed(2) + "%");

            $('.btn-primary1').removeClass("disabled");

            }

    else

            {

            $(".total").val(sum.toFixed(2) + "%");

            $('.btn-primary1').removeClass("disabled");

            }

    });</script>



<script>

    function FillBilling(f)

    {

    var vv = $("#agent_fname1").val();

    var vv1 = $("#agent_mname1").val();

    var vv2 = $("#agent_lname1").val();

    var vv3 = $("#agent_position11").val();

    var vv4 = $("#agent_per11").val();

    var vv5 = $("#effective_date").val(); //alert(vv4)

    var k = $("#agent1").val();

    var k1 = $("#agent2").val();

    var k2 = $("#agent3").val();

    var k3 = $("#agent4").val();

    var k4 = $("#agent5").val();

    var k5 = $("#agent6").val();

    //alert(vv);

    if (f.billingtoo.checked == true) {

    f.agent_fname2.value = f.agent_fname.value;

    f.agent_mname2.value = f.agent_mname.value;

    f.agent_lname2.value = f.agent_lname.value;

    if (vv3 == 'Agent' || k3 == 'Agent')

    {

    $("#agent_fname1").val(k);

    $("#agent_mname1").val(k1);

    $("#agent_lname1").val(k2);

    $("#agent_position11").val(k3);

    $("#agent_per11").val(k4);

    $("#effective_date").val(k5);

    $("#agent_position11").append("<option selected value='Agent'>Agent</option>");

    $('#input_fields_wrap_2').css('background', '#438bd6').css('padding', '10px 0 1px 0').css('height', '75px');

    }

    else {

    $("#agent_position").empty();

    $("#agent_position").append("<option value=''>Position</option><option  @if(empty($agent->agent_position)) Selected @else disabled  @endif value='Agent'>Agent</option><option value='CEO' @if(empty($ceo->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CEO</option><option value='CFO' @if(empty($cfo->agent_position)) @else   disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CFO</option><option value='Secretary' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Secretary</option><option value='Sec' @if(empty($sec->agent_position)) @else  disabled @endif @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");

    $('.input_fields_wrap_1').css('background', '#438bd6').css('padding', '10px 0 1px 0').css('height', '75px');

    }

    }



    else

    { //alert(f.agent_fname1.value);

    f.agent_fname2.value = '';

    f.agent_mname2.value = '';

    f.agent_lname2.value = '';

    if (vv3 == 'Agent' || k3 == 'Agent')

    {

    $("#agent1").val(vv);

    $("#agent2").val(vv1);

    $("#agent3").val(vv2);

    $("#agent4").val(vv3);

    $("#agent5").val(vv4);

    $("#agent6").val(vv5);

    $("#agent_position11").empty();

    $("#agent_fname1").val(''); $("#agent_per11").val('');

    $("#agent_mname1").val(''); $("#agent_lname1").val(''); $("#effective_date").val('');

    $('#input_fields_wrap_2').css('background', 'transparent').css('padding', '0');

    }

    $("#agent_position").empty();

    $("#agent_position").append("<option value=''>Position</option><option value='Agent'  @if(empty($agent->agent_position))  @else disabled   @endif>Agent</option><option value='CEO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($ceo->agent_position))  @else disabled   @endif >CEO</option><option value='CFO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($cfo->agent_position))  @else disabled   @endif>CFO</option><option value='Secretary' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Secretary</option><option @if(empty($sec->agent_position))  @else disabled @endif value='Sec'   @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");

    $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '0');

    }

    }

</script>

<script>

    $(document).ready(function(){



    //group add limit

    var maxGroup = 120;

    count = 1;

    $(".addbtn").click(function(){

    count += 1; // alert( count);

    var aa = $('body').find('.input_fields_wrap').length;

    if (count > aa)

    { //alert();

    //$('.input_fields_wrap').css('display', 'block');

    if ($('body').find('.input_fields_wrap').length < maxGroup){

    var fieldHTML = '<div class="input_fields_wrap" style="display:block">' + $(".input_fields_wrap_1").html() + '</div>';

    $('body').find('.input_fields_wrap:last').after(fieldHTML);

    } else{

    alert('Maximum ' + maxGroup + ' Persons are allowed.');

    }

    }

    else

    {

    $('.input_fields_wrap').css('display', 'block');

    }

    });

    //remove fields group

    $("body").on("click", ".remove", function(){

    $(this).parents(".input_fields_wrap").remove();

    });

    });</script>

<div id="alertss" class="modal fade" role="dialog" >

    <div class="modal-dialog">

        <!-- Modal content-->

        <div class="modal-content" style="background-color: #ededed;">

            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal">&times;</button>

                <h4 class="modal-title">Save</h4>

            </div>

            <div class="modal-body">

                <p>Admin Profile Successfully Saved.</p>

            </div>

            <div class="modal-footer">

                <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>



            </div>

        </div> 



    </div>

</div>

<div id="alertss1" class="modal fade" role="dialog" >

    <div class="modal-dialog">

        <!-- Modal content-->

        <div class="modal-content" style="background-color: #ededed;">

            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal">&times;</button>

                <h4 class="modal-title">Save</h4>

            </div>

            <div class="modal-body">

                <p>Admin Profile not Successfully Saved.</p>

            </div>

            <div class="modal-footer">

                <button data-dismiss="modal" class="btn btn-default" style="background-color: #bfbfbf;">Close</button>



            </div>

        </div> 



    </div>

</div>



<div id="alerts" class="modal fade" role="dialog" >

    <div class="modal-dialog">

        <!-- Modal content-->

        <div class="modal-content model-width" style="background-color: #f3f3f3;">

            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal">&times;</button>

                <h4 class="modal-title">Save changes</h4>

            </div>

            <div class="modal-body">

                <center><p>Do you want to save the changes ?</p></center>

            </div>

            <div class="modal-footer">

                <button type="submit" class="btn btn-default primary1 primary" style="">Yes</button>

                <button type="button" id="button" class="btn btn-default primary">No</button>

                <a class="btn btn-default primary no-button">Cancel</a>

            </div>

        </div> 



    </div>

</div>



<script>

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

    });</script>



<!-- <script>

    $(function () {

    $('.primary1').click(function () {  //alert(newopt);

    $.ajax({

    type: "post",

            url: "{{route('agent.update',$agent->id)}}",

            dataType: "json",

            data: $('#adminform').serialize(),

            success: function(data){

            $('#alertss').modal('show');

            var vf = $('#text1').val('');

            // $("#adminform").load(" #adminform > *");

            },

            error: function(data){

            $('#alerts').modal('hide');

            $('#alertss1').modal('show');

            }

    });    $('#alerts').modal('hide');

        

    });

    });</script> -->

<script type="text/javascript">

    $(document).ready(function(){

    $("#button").click(function(){

    location.reload(true);

    });

    });</script>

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

    });</script>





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

    });</script>

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>

<script type="text/javascript">



    function checkValidation(e) {

        e.preventDefault();

        var valid = $('#saveConversation1').valid();

        if(valid)

        {

            return true;

        }

        else

        {

            return false;

        }

    }



    $(document).ready(function()

            {



                $('#email').keyup(function() {

            $('span.error-keyup-7').remove();

            var inputVal = $(this).val();

            var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;

            if (!emailReg.test(inputVal)) {

                $(this).after('<span class="error error-keyup-7">Invalid Email Format.</span>');

            }

        });

        



        $('#saveConversation1').validate({

            rules: {

                conrelatedname: {

                    required: true

                },

                condescription: { 

                    required: true

                }

            },

            messages: {

                conrelatedname: {

                    required: "This field is required."

                },

                condescription: { 

                    required: "This field is required."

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

         }

        });



            $('#saveAgent').validate({ // initialize the plugin

            rules: {

            agent_id: {

            required: true,

            

            },

                    fname: {

                    required: true,

                    },

                    mname:{

                    required : true,

                    },

                    lname:{

                    required : true,

                    },

                    address1:{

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

//                            pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                    },

                    telephone2:{

//                    pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                    },

                    fax:{

//                    pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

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

                                    url: "{{route('agent.emailValidation')}}",

                                    data: {

                                    email:email,

                                            id:id,

                                    },

                                    dataType: "json",

                                    success: function (result, status, xhr) {

                                    if (result['email'] == email){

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

                    agent_id:{

                    required : "This field is required.",

                    },

                            fname:{

                            required : "This field is required.",

                            },

                            mname:{

                            required : "This field is required.",

                            },

                            lname:{

                            required : "This field is required.",

                            },

                            address1:{

                            required : "This field is required.",

                            },

                            city:{

                            required : "This field is required.",

                            },

                            state:{

                            required : "This field is required.",

                            },

                            zip:{

                            required : "This field is required.",

                            },

                            telephone1:{

                            required : "This field is required.",

                                    pattern: "Please enter numbers only",

                            },

                            telephone2:{

                            pattern: "Please enter numbers only",

                            },

                            fax:{

                            pattern: "Please enter numbers only",

                            },

                            email:{

                            required : "This field is required.",

                            },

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

            $('input').on('keyup',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      // alert(name);

      if(input)

      {

         if(name == 'basic_city' || name == 'basic_state' || name == 'basic_zip')

         {

            var city = $('#basic_city').val();

            var state = $('#basic_state').val();

            var zip = $('#basic_zip').val();

            // alert(zip);

            if(city !== '' && state !== '' && zip !== '_____')

            {

               $(this).parent().parent().parent().parent().find('.Req_S').hide();

            }

            else

            {

               $(this).parent().parent().parent().parent().find('.Req_S').show();

            }

         }

         else if(name == 'fname' || name == 'lname')

         {

            var fname = $('#fname').val();

            var lname = $('#lname').val();

            if(fname !== '' && lname !== '')

            {

               $(this).parent().parent().parent().parent().find('.Req_S').hide();

            }

            else

            {

               $(this).parent().parent().parent().parent().find('.Req_S').show();

            }

         }

         else if(name == 'basic_telephone1')

         {

            var telephone1 = $('#basic_telephone1').val();

            var telephone_type1 = $('#basic_telephone_type1').val();

            alert(telephone1);

            if(telephone1 !== '' && telephone_type1 !== '')

            {

               $(this).parent().parent().parent().parent().find('.Req_S').hide();

            }

            else

            {

               $(this).parent().parent().parent().parent().find('.Req_S').show();

            }

         }

         else if(name == 'email')

         {

           var email = $('#email').val();

           if(email !== '')

           {

               $(this).parent().parent().parent().parent().find('.Req_S').hide();

           }

           else

            {

               $(this).parent().parent().parent().parent().find('.Req_S').show();

            }

         }

         else

         {

            $(this).parent().parent().find('.Req_S').hide();

         }

      }

      else

      {

         if(name == 'basic_city' || name == 'basic_state' || name == 'basic_zip' || name == 'basic_telephone1' || name == 'basic_telephone_type1' || name == 'fname' || name == 'lname')

         {

            $(this).parent().parent().parent().parent().find('.Req_S').show();

         }

         else

         {

            $(this).parent().parent().find('.Req_S').show();

         }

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

   $('#basic_telephone1').on('change',function() {

      var telephone1 = $('#basic_telephone1').val();

      var telephone_type1 = $('#basic_telephone_type1').val();

      if(telephone1 !== '' && telephone_type1 !== '')

      {

         $(this).parent().parent().parent().parent().find('.Req_S').hide();

      }

      else

      {

         $(this).parent().parent().parent().parent().find('.Req_S').show();

      }

   });

   $('select').on('change',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      if(input)

      {

         if(name == 'basic_state')

         {

            var city = $('#basic_city').val();

            var state = $('#basic_state').val();

            var zip = $('#basic_zip').val();

            if(city !== '' && state !== '' && zip !== '')

            {

               $(this).parent().parent().parent().parent().find('.Req_S').hide();

            }

            else

            {

               $(this).parent().parent().parent().parent().find('.Req_S').show();

            }

         }

         else if(name == 'telephone_type1')

         {

            var telephone1 = $('#telephone1').val();

            var telephone_type1 = $('#telephone_type1').val();

            var ext1 = $('#ext1').val();

            // alert(telephone_type1);

            if(telephone_type1 == 'Office')

            {

               if(telephone1 !== '' && telephone_type1 !== '')

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').hide();

               }

               else

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').show();

               }

            }

            else

            {

               if(telephone1 !== '' && telephone_type1 !== '')

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').hide();

               }

               else

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').show();

               }

            }

         }

         else

         {

            $(this).parent().parent().find('.Req_S').hide();

         }

      }

      else

      {

         if(name == 'state' || name == 'telephone_type1')

         {

            $(this).parent().parent().parent().parent().find('.Req_S').show();

         }

         else

         {

            $(this).parent().parent().find('.Req_S').show();

         }

      }

   });

            $("input[name='telephone1']").keyup(function() {

    $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    });

    $("input[name='telephone2']").keyup(function() {

    $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    });

    $("input[name='fax']").keyup(function() {

    $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    });

    

     $(document).ready(function()

    {

        $('#type_user_edit_conversation').on('change', function()

        {   

             //otherid,insurancecompanyid,employeeuserid,vendorid

             //Client,EE-User,Vendor,Other

             var thisss=$('#type_user_edit_conversation').val();

            //  alert(thisss);

             if(thisss =='Insurance Company')

             {

                 $('#insurancecompanyid_ins').show();

                 $('#employeeuserid_ins').hide();

                 $('#agentbrokerid_ins').hide();

                 $('#customerid_ins').hide();

             }

             else if(thisss =='EE-User')

             {

                //  alert(thisss);

                 $('#insurancecompanyid_ins').hide();

                 $('#employeeuserid_ins').show();

                 $('#agentbrokerid_ins').hide();

                 $('#customerid_ins').hide();

             }

             else if(thisss =='Agent/Agency')

             {

                 $('#insurancecompanyid_ins').hide();

                 $('#employeeuserid_ins').hide();

                 $('#agentbrokerid_ins').show();

                 $('#customerid_ins').hide();

             }

             else if(thisss =='Customer')

             {

                 $('#insurancecompanyid_ins').hide();

                 $('#employeeuserid_ins').hide();

                 $('#agentbrokerid_ins').hide();

                 $('#customerid_ins').show();

             }

        });

    });

</script>



@endsection()



