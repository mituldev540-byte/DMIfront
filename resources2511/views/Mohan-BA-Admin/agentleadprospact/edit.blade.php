@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp
<style>
    /* .skin-blue .content-header {
        border-top: 2px solid #fff;
        text-align: center;
        color: #fff;
    }
    .skin-blue .content-header {
        margin-top: 0 !important;
    }
    .skin-blue .content-header {
        border: none !important;
        padding: 8px;
    } */
    .skin-blue .content-header {
	background: #fafbfc !important;
	color: #6c757d !important;
}
.nav > li.disabled > a:focus, .nav > li.disabled > a:hover {
	color: #075387;
	text-decoration: none;
	cursor: not-allowed;
	background-color: #0cd1f1;
	border-color: #075387;
}
    .new_company_name {
        padding: 4px 0 !important;
    }
.form-tab label {
        color: #444;
    }
    .fancy-radio input[type="radio"] + span {
        font-size: 16px;
    }
    /* .skin-blue .content-header {
        background: #075387 !important;
    } */
    .content-header {
        position: relative;
        padding: 7px 15px 7px 15px;
    }
    .new_company_name p {
        color: black;
    }
    .new_company_name p {
        font-size: 15px !important;
    }
    .tab-content {
        background: transparent;
    }
    .form-control:active,.form-control:focus,.form-control:focus:active {background-color:rgb(255,250,205) !important;}

 .Req_S {

    color: red;

    display:none;

}

.tess {

        text-align: right;

        position: absolute;

        font-size: 11px;

        margin: 22px 8px 0 0;

        right: 0;

        width: 100%;

    }

    .toggle-password {

            position: absolute;

            right: 23px;

            top: 10px;

        }

    .new_company_name{

        background:#fff;

    }

    .Red {

            background-color: red;
            color:white !important;
        }



        .Green {

            background-color: green !important;

        }



    .error{color:red !important;}

    .btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.buttons-copy{

    display:none;

}

.btn-view-edit,.btn-delete {

    background: transparent;

}

.fa-edit{

    color: #0f4cc5!important;

}

.fa-trash{

    color: #ef1010!important;

}

@media (max-width:991px) {
    .tess {position: unset;}
    .form-tab label {padding-left: 15px;}
    .form-tab .col-md-1 {	padding-left: 15px !important;	margin-top: 5px;}
}
@media (max-width:767px) {
    .nav-tabs > li {
        width: 100%;
    }
}
@media (max-width:550px) {
    .col-xs-4{width: 100%;margin-bottom: 5px;}
    
}

</style>

<!-- MAIN -->

<section class="content-header">

    <div class="col-md-12">

        <div class="row">

            <div class="col-md-4">

                <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">

                    

                </div>

            </div>

            <div class="col-md-4">

                <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">

                    <p> <lable> Name :</lable> {{$leadprospact->fname}} {{$leadprospact->lname}}</p> 

                </div>

            </div>

            <div class="col-md-4">

                <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">

                    <p>  <lable> Type :</lable> {{$leadprospact->type}}</p>

                </div>

            </div>

        </div>

    </div>



</section>

<div class="main">

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body" style="padding:0;">

                @if (session()->has('success'))

                        <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                    @endif

                    @if (session()->has('error'))

                        <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                    @endif

                    <div class="">

                        <div class="col-md-12">

                            <div class="wizard">

                                <div class="wizard-inner">

                                    <div class="connecting-line"></div>

                                    <?php

                                      $activeTab = (int) request('tab', 1);

                                        if ($activeTab < 1 || $activeTab > 10) {
                                            $activeTab = 1;
                                        }

                                        for ($i = 1; $i <= 10; $i++) {
                                            ${'active' . $i} = ($i == $activeTab) ? 'active' : '';
                                        }

                                    ?>

                                    <ul class="nav nav-tabs nav-justified" role="tablist">

                                        <li role="presentation" class="{{$active1}}">

                                            <a href="#step1" data-toggle="tab" aria-controls="step1" role="tab" title="Step 1">Basic Info</a>

                                        </li>
                                        <li role="presentation" class="disabled">

                                            <a href="#step5" data-toggle="tab" aria-controls="step5" role="tab" title="Step 5">Product Info</a>

                                        </li>
                                       
                                        <li role="presentation" class="{{$active2}}">

                                            <a href="#step2" data-toggle="tab" aria-controls="complete" role="tab" title="Complete">History</a>

                                        </li>
                                      

                                        

                                        

                                       

                                       

                                        <!--<li role="presentation" class="{{$active8}}">

                                            <a href="#step8" data-toggle="tab" aria-controls="complete" role="tab" title="Complete">History</a>

                                        </li>-->

                                       

                                    </ul>

                                </div>
                             

                                          

                        </div>                           

    

                                        </div>
                                               
                                   <form role="form" action="{{route('agentupdate',$leadprospact->id)}}" method="post" id="editCustomerForm">
                                    {{csrf_field()}} 
                                    <div class="tab-content">
                                    <input type="hidden" id="adminformId" value="{{$leadprospact->id}}">
                                    <div class="tab-pane {{$active1}}" role="tabpanel" id="step1">     
                                    <div class="form-tab">
                                    <label class="col-md-3"></label>
                                    <div class="col-lg-7 col-md-8">
                                        <div class="row" style="pointer-events:none;">
                                            <div class="col-md-4">
                                                <label class="fancy-radio">
                                                <input name="businesstype" type="radio"  @if($leadprospact->type=='Agent') checked @endif value="Agent" readonly>
                                                <span><i></i>Agent</span>
                                                </label>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="fancy-radio">
                                                <input name="businesstype"  type="radio" @if($leadprospact->type=='Agency') checked @endif value="Agency" readonly>
                                                <span><i></i>Agency</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="form-tab">
                                    <label class="col-md-3">Position :</label>
                                    <div class="col-lg-7 col-md-8">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <select name="position" id="position" class="form-control" placeholder="State">
                                                <option value="">Position</option>
                                                <option value="Manager" @if($leadprospact->position=='Manager') Selected @endif>Manager</option>
                                                <option value="CEO" @if($leadprospact->position=='CEO') Selected @endif>CEO</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="form-tab per">
                                    <label class="col-md-3">Member ID :</label>
                                    <div class="col-lg-7 col-md-8">
                                        <input class="form-control" name="filename" value="{{$leadprospact->filename}}" disabled>
                                        <input class="form-control" name="filename" id="filename" type="hidden" placeholder="Company Name">
                                    </div>
                                    </div>
                                    @if($leadprospact->type == 'Business')
                                    <div class="form-tab per">
                                    <label class="col-md-3">Company Name :<span class="tess">(Legal Name)</span></label>
                                    <div class="col-lg-7 col-md-8">
                                        <input class="form-control" name="company_name" id="company_name" placeholder="Company Name" value="{{$leadprospact->legal_name}}" required>
                                        <input class="form-control" name="text1" id="text1" type="hidden" placeholder="Company Name">
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                    <div class="form-tab per">
                                    <label class="col-md-3">Business Name :<span class="tess">(DBA Name)</span></label>
                                    <div class="col-lg-7 col-md-8">
                                        <input class="form-control" name="business_name" id="business_name" placeholder="Business Name" value="{{$leadprospact->dba_name}}">
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                    @endif
                                    <div class="form-tab">
                                    <label class="col-md-3">Name :</label>
                                    <div class="col-lg-7 col-md-8">
                                        <div class="row">
                                            <div class="col-md-4  col-xs-4">
                                                <input type="text" name="fname" id="fname" class="form-control" placeholder="First Name" value="{{$leadprospact->fname}}">
                                            </div>
                                            <div class="col-md-4 col-xs-4">
                                                <input type="text" class="form-control" name="mname" id="mname" placeholder="Middle Name" value="{{$leadprospact->mname}}">
                                            </div>
                                            <div class="col-md-4 col-xs-4">
                                                <input type="text" class="form-control" name="lname" id="lname" placeholder="Last Name" value="{{$leadprospact->lname}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                    <div class="form-tab">
                                    <label class="col-md-3"><span class="per">Business</span> Address :<span class="tess">(Physical Address)</span></label>
                                    <div class="col-lg-7 col-md-8">
                                        <input class="form-control" name="address1" id="address1" rows="1" placeholder="Address" value="{{$leadprospact->address1}}">
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                    <div class="form-tab">
                                    <label class="col-md-3"><span class="per">Business</span> Address 1 :<span class="tess">(Physical Address)</span></label>
                                    <div class="col-lg-7 col-md-8">
                                        <input class="form-control" name="address2" id="address2" rows="1" placeholder="Address" value="{{$leadprospact->address2}}">
                                    </div>
                                    </div>
                                    <div class="form-tab">
                                    <label class="col-md-3">Country :</label>
                                    <div class="col-lg-7 col-md-8">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <select name="country" id="countries_states1" data-country="{{$leadprospact->country}}" class="form-control bfh-countries">
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                    <div class="form-tab">
                                    <label class="col-md-3">City / State / Zip :</label>
                                    <div class="col-lg-7 col-md-8">
                                        <div class="row">
                                            <div class="col-md-4 col-xs-4">
                                                <input type="text" name="city" id="city" class="form-control" placeholder="City" value="{{$leadprospact->city}}">
                                            </div>
                                            <div class="col-md-4 col-xs-4">
                                    

                                                 <?php 
                                                        $allstate=DB::table('statemaster')->where('countrycode',$leadprospact->country)->get();

                                                    ?>
                                                 <select id="stateold" name="state"
                                                    class="form-control  bfh-states1" data-country="countries_states1"
                                                    data-state="{{ $leadprospact->state }}" >
                                                    @foreach($allstate as $allstlist)
                                                        <option value="{{$allstlist->code}}" <?php if($allstlist->code == $leadprospact->state): ?> selected="selected"<?php endif; ?>>{{$allstlist->code}}</option>
                                                    @endforeach
                                                </select>

                                                <select id="state" name="state"
                                                    class="form-control  bfh-states1" data-country="countries_states1"
                                                    data-state="{{ $leadprospact->state }}" style="display: none;">

                                                </select>

                                            </div>
                                            <div class="col-md-4 col-xs-4">
                                                <input type="text" class="form-control" name="zipcode" id="zipcode" placeholder="Zip" value="{{$leadprospact->zipcode}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                    <div class="form-tab">
                                    <label class="col-md-3">Telephone 1 :</label>
                                    <div class="col-lg-7 col-md-8">
                                        <div class="row">
                                            <div class="col-md-4 col-xs-4">
                                                <input type="text" class="form-control "   id="telephone" placeholder="Telephone No" name="telephone" value="{{$leadprospact->telephone}}" >
                                            </div>
                                            <div class="col-md-4 col-xs-4">
                                                <select name="telephone1type" id="telephone1type" class="form-control" placeholder="Ext">
                                                <option value="Office" @if($leadprospact->teletype1=='Office') selected="" @endif>Office</option>
                                                <option value="Mobile"  @if($leadprospact->teletype1=='Mobile') selected="" @endif>Mobile</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 col-xs-4">
                                                <input type="text" onkeypress="return isNumberKey(event)" class="form-control"  id="telephone1ext" @if($leadprospact->teletype1=='Office') selected="" @else readonly @endif placeholder="Extension" name="telephone1ext" value="{{$leadprospact->ext1}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                    <div class="form-tab">
                                    <label class="col-md-3">Telephone 2 :</label>
                                    <div class="col-lg-7 col-md-8">
                                        <div class="row">
                                            <div class="col-md-4 col-xs-4">
                                                <input type="text" class="form-control " id="telephone2"   placeholder="Telephone No" name="telephone2" value="{{$leadprospact->telephone2}}" >
                                            </div>
                                            <div class="col-md-4 col-xs-4">
                                                <select name="telephone2type" id="telephone2type" class="form-control" placeholder="">
                                                <option value="Office" @if($leadprospact->telephone2type=='Office') selected="" @endif>Office</option>
                                                <option value="Mobile"  @if($leadprospact->telephone2type=='Mobile') selected="" @endif>Mobile</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 col-xs-4">
                                                <input type="text" onkeypress="return isNumberKey(event)" name="telephone2ext" id="telephone2ext" class="form-control" @if($leadprospact->teletype2=='Office') selected="" @else readonly @endif placeholder="Extension" value="{{$leadprospact->ext2}}">
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                   
                                    <div class="form-tab">
                                    <label class="col-md-3">Email :</label>
                                    <div class="col-lg-7 col-md-8">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <input type="text" class="form-control" placeholder="Email" name="email" id="email"  value="{{$leadprospact->email}}">
                                            </div>
                                            <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                    <div class="form-tab">
                                    <label class="col-md-3">Status : </label>
                                    <div class="col-md-7">
                                        <div class="row">
                                            <div class="col-md-4">
                                                @if ($leadprospact->frontend_login == '1')
                                                <select name="status"  id="country" class="form-control fsc-input @if ($leadprospact->status == '1') Green @else Red @endif">          
                                                <option value="2" class="Red" @if($leadprospact->status=='2') selected @endif>Reject</option>       
                                                <option value="1" class="Green" @if($leadprospact->status=='1') selected @endif>Active</option>
                                                <option value="3" class="Green" @if($leadprospact->status=='3') selected @endif>New Register</option>
                                                </select>
                                                @else
                                                <select name="status" id="country" class="form-control fsc-input @if ($leadprospact->status == '1') Green @else Red @endif">          
                                                <option value="0" class="Red" @if($leadprospact->status=='0') selected @endif>Inactive</option>       
                                                <option value="1" class="Green" @if($leadprospact->status=='1') selected @endif>Active</option>
                                                </select>
                                                @endif
                                                <!--<input class="form-control" name="status" id="status" type="hidden" value="{{$leadprospact->status}}">-->
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    

                                    <div class="form-tab" id="states">
                                    <label class="col-md-3"></label>
                                    <div class="col-lg-7 col-md-8">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <input type="text" class="form-control" placeholder="" name="rejectreason" id="rejectreason"  value="" >
                                            </div>
                                            <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;margin-left: 261px;"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>

                                    <div class="modal-footer col-md-12" style="border: none;padding-bottom: 0;">

                                        <div class="btn-box" style="padding-top: 10px;">
                                            <ul>
                                                <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                                <li><a href='{{url('/Ganesh-Admin/agentleadprospact')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- <div class="form-tab">
                                    <div class="col-md-7 col-md-offset-3">
                                        <div class="btn-box">
                                            <ul>
                                                <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                                <li><a href='{{url('/Ganesh-Admin/agentleadprospact')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a></li>
                                            </ul>
                                        </div>

                                    </div>
                                    </div> -->
                                                                </form>
                                    </div>



                                        <div class="tab-pane {{$active2}}" role="tabpanel" id="step2">

                                           
                                        History

                                        </div>



                                        



                                       



                                        <div class="tab-pane" role="tabpanel" id="step5">

                                        
                             <form role="form" action="{{route('productagentupdate',$leadprospact->id)}}" method="post" id="editCustomerForm">
                                    {{csrf_field()}} 
                                    <div class="tab-content">
                                    <input type="hidden" id="adminformId" value="{{$leadprospact->id}}">
                                    @if($leadprospact->type=='Agent')
                             <div class="form-tab per1" >

                                    <label class="col-md-3">Category :</label>
                                        
                                    <div class="col-lg-7 col-md-8">

                                        <div class="row">

                                            <div class="col-md-8">

                                                <select name="category" id="category" class="form-control " placeholder="Category" required>

                                                    <option value="">Category</option>

                                                    <option value="New" @if($leadprospact->category=='New') selected @endif> New</option>

                                                    <option value="Renew" @if($leadprospact->category=='Renew') selected @endif>Renew</option>

                                                </select>

                                            </div>
                                        </div>

                                    </div>

                                </div>
                                <div class="form-tab per1" >

                                    <label class="col-md-3">Type of Insurance :</label>

                                    <div class="col-lg-7 col-md-8">

                                        <div class="row">

                                            <div class="col-md-8">

                                                <select name="insurance_for" id="insurance_for" class="form-control " placeholder="Insurance" required>

                                                    <option value="">Insurance</option>

                                                    <option value="Personal Line" @if($leadprospact->insurance_for=='Personal Line') selected @endif>Personal Line</option>

                                                    <option value="Life" @if($leadprospact->insurance_for=='Life') selected @endif>Life</option>
                                                    
                                                    <option value="Health" @if($leadprospact->insurance_for=='Health') selected @endif>Health</option>
                                                    <option value="Bond" @if($leadprospact->insurance_for=='Bond') selected @endif>Bond</option>
                                                     

                                                </select>

                                            </div>
                                        </div>

                                    </div>

                                </div>
                                <div class="form-tab per1" >

                                        <label class="col-md-3">Effective date :</label>

                                        <div class="col-lg-7 col-md-8">

                                            <div class="row">

                                                <div class="col-md-4">


                                                    <input type="text" name="effectivedate" id="effectivedate" value="{{$leadprospact->effectivedate}}" class="form-control opendate" placeholder="Effective date">
                                                </div>

                                                

                                            </div>

                                        </div>

                                 </div>
                                 <div class="form-tab">
                                    <div class="col-md-7 col-md-offset-3">
                                        <div class="btn-box">
                                            <ul>
                                                <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                                <li><a href='{{url('/Ganesh-Admin/customer')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a></li>
                                            </ul>
                                        </div>
                                        
                                    </div>
                                    </div>
                                                                </form>

                                        </div>
                                   
                                    
                                    @endif
                                 

                                        


                                        





                                    <div class="tab-pane {{$active8}}" role="tabpanel" id="step8">

                                        <div class="form-tab-title">

                                            <h4>History</h4>

                                        </div>

                                        <div class="responsibility-8">                    

                                            <div id="responsibility">

                                                <h1>History</h1>

                                            </div>

                                        </div>



                                    </div>



                                                 

                            </div>
                           
                        </div>

                    </div>

                </div>



            </div>

        </div>

    </div>
    


    <!-- Copy Fields -->



    <div class="copy hide">



        <div class="control-group input-group" style="margin-top:10px;width:100%">



            <div class="form-tab">

                <label class="control-label col-md-3">Note :</label>

                <div class="col-md-5">

                    <input type="text" name="addmore[]" class="form-control" placeholder="Note">

                </div>

                <div class="col-md-3">

                    <div class="input-group-btn"> 



                        <button class="btn btn-danger remove" type="button"><i class="glyphicon glyphicon-remove"></i></button>



                    </div>

                </div>



            </div>





        </div>



    </div>

<!-- Modal Convesation Start-->

<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">

        <div class="modal-dialog" style="width:680px;">

            <form method="post" id="saveConversation" action="{{ route('addcoversationsheet_ico') }}"

                class="form-horizontal" enctype="multipart/form-data">

                {{ csrf_field() }}



                <!-- Modal content-->

                <div class="modal-content" style="width:770px; padding: 0 !important;">

                    <div class="modal-header icon-header">

                        <span class="pull-left col-md-3" style="font-weight:700;">{{$leadprospact->type}}</span>

                        <h4 class="modal-title col-md-6" style="font-weight:700;">Add Conversation Sheet</h4>

                        <span class="pull-right col-md-3" style="font-weight:700;text-align:right;">{{$leadprospact->fname}} {{$leadprospact->mname}} {{$leadprospact->lname}}</span>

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

                                                    id="type_user_add" required readonly style="pointer-events:none;">

                                                    <option>Select</option>

                                                    <option>EE-User</option>

                                                    <option >Insurance Company</option>

                                                    <option selected>Customer</option>

                                                    <option>Agent/Broker</option>

                                                </select>

                                            </div>

                                            @if ($errors->has('type_user'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('type_user') }}</strong>

                                                </span>

                                            @endif

                                        </div>

                                        <label class="control-label col-md-4"

                                            style=" text-align:right; width:140px;"><strong>Related to:</strong></label>

                                        <div class="col-md-2">

                                            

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

                                        

                                    </div>



                                </div>

                            </div>

                            <div class="form-group" id="insurancecompanyid_add" style="display:none">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right"

                                        style="width:100px;"><strong>Insurance Company :</strong></label>

                                    <div class="col-md-5">

                                       

                                    </div>



                                </div>

                            </div>



                            <div class="form-group" id="customerid_add" >

                                <div class="row">

                                    <label class="control-label col-md-3 text-right"

                                        style="width:100px;"><strong>Customer:</strong></label>

                                    <div class="col-md-5">

                                        

                                    </div>



                                </div>

                            </div>



                            <div class="form-group" id="agentbrokerid_add" style="display:none;">

                                <div class="row">

                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent

                                            / Broker:</strong></label>

                                    <div class="col-md-5">

                                      

                                    </div>



                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3"

                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong></label>

                                    <div class="col-md-10">

                                        <textarea rows="3" cols="12" class="form-control" name="condescription"> </textarea>

                                    </div>

                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3"

                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Details:</strong></label>

                                    <div class="col-md-10">

                                        <textarea rows="3" cols="12" class="form-control" name="connotes"> </textarea>

                                    </div>

                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3"

                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>

                                    <div class="col-md-2">

                                        <input class="btn_new_save btn-primary1" id="recInserts" type="submit"

                                            name="submit" value="Save">

                                    </div>

                                    <div class="col-md-2">

                                        <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>

                                    </div>

                                </div>

                            </div>





                        </div>

                    </div>

                    <div class="modal-footer">

                        <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->

                    </div>

                </div>



            </form>

        </div>

    </div>

    <div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">

        <div class="modal-dialog" style="width:900px;">

            <form method="post" id="saveConversation" action="{{route('updatecoversationsheet')}}" class="form-horizontal" enctype="multipart/form-data">

                {{csrf_field()}}

                <input type="hidden" name="cs_id" id="connotes_id" value="">

                <!-- Modal content-->

                <div class="modal-content" style="width:900px;">

                    <div class="modal-header">

                    <span class="pull-left col-md-3" style="font-weight:700;">{{$leadprospact->filename}}</span>

                        <h4 class="modal-title col-md-6" style="font-weight:700;">Add Conversation Sheet</h4>

                        <span class="pull-right col-md-3" style="font-weight:700;text-align:right;">@if($leadprospact->businesstype == 'Personal') {{$leadprospact->fname}} {{$leadprospact->lname}} @else {{$leadprospact->company_name}} @endif</span>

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

                            <div class="row" >

                                <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-5" style="pointer-events:none;">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Select:</strong></label>

                                        <div class="col-md-8">

                                            <div class="">

                                                <select class="form-control fsc-input type_users" name="type_user" id="type_user_edit_conversation" required="" >

                                                    <option>Select</option>

                                                    <option value="EE-User">Employee / User</option>

                                                    <option value="Insurance Company">Insurance Company</option>

                                                    <option value="Customer" selected>Customer</option>

                                                    <option value="Agent/Broker">Agent / Broker</option>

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

                            <div class="form-group" id="customerid" style="">

                                <div class="row" style="pointer-events:none;">

                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Customer:</strong></label>

                                    <div class="col-md-5" style="pointer-events:none;">

                                        

                                    </div>



                                </div>

                            </div>

                            <input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value>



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



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>

                                    <div class="col-md-2">

                                        <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save">

                                    </div>

                                    <div class="col-md-2">

                                        <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>

                                    </div>

                                </div>

                            </div>





                        </div>

                    </div>

                    <div class="modal-footer">

                        <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->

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

                        <button type="button" class="close" data-dismiss="modal">&times;</button>

                        <h4 class="modal-title"> Note</h4>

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

                                        <div class="col-md-8" style="width: 193px; padding-right: 0px;">

                                            <div class="">

                                                <select class="form-control fsc-input" name="notetype_user" id="note_type_user_edit" disabled>

                                                    <option>Select</option>

                                                    <option value="EE-User">Employee / User</option>

                                                    <option value="Insurance Company">Insurance Company</option>

                                                    <option value="Customer">Customer</option>

                                                    <option value="Agent/Broker">Agent / Broker</option>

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

                            <div class="form-group" id="notecustomerid">

                                <div class="row" style="pointer-events:none;">

                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Customer:</strong></label>

                                    <div class="col-md-5">

                                       

                                    </div>



                                </div>

                            </div>

                            <input type="hidden" id="editnoteagentbrokerid" name="editnoteagentbrokerid" value>

                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>Types of Note:</strong></label>

                                    <div class="col-md-5">

                                        <select class="form-control" name="notesrelatedcat" id="editnotesrelatedcat" required>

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

                                        <textarea rows="3" cols="12" class="form-control" id="types_of_notes_edit" name="notes"> </textarea>

                                    </div>

                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>

                                    
                                    <div class="col-md-3" style="margin-left:0% !important">

                                         <button type="submit" id="recInsert2" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>

                                                        </div>


                                    <div class="col-md-2">

                                        <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>

                                    </div>

                                </div>

                            </div>





                        </div>

                    </div>

                    <div class="modal-footer">

                        <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->

                    </div>

                </div>



        </div>

    </div> 

    <!--Modal Notes End-->



    <script type="text/javascript">





        $(document).ready(function() {





        $(".add-more").click(function(){



        var html = $(".copy").html();

        $(".after-add-more").after(html);

        });

        $("body").on("click", ".remove", function(){



        $(this).parents(".control-group").remove();

        });

        });

    </script>  



    <script>

        var dat2 = $('#telephone1ext').val();

        $('#telephone1type').on('change', function() {

        if (this.value == 'Office')

        {

        document.getElementById('telephone1ext').removeAttribute('readonly');

        $('#telephone1ext').val();

        }

        else

        {

        document.getElementById('telephone1ext').readOnly = true;

        $('#telephone1ext').val('');

        }

        })

    </script>

    <script>

                var dat2 = $('#telephone2ext').val();

        $('#telephone2type').on('change', function() {

        if (this.value == 'Office')

        {

        document.getElementById('telephone2ext').removeAttribute('readonly');

        $('#telephone2ext').val();

        }

        else

        {

        document.getElementById('telephone2ext').readOnly = true;

        $('#telephone2ext').val('');

        }

        })



        $("#zip").mask("99999");

    </script>







    <script>

        

        $(document).ready(function() {

            var dat2 = $('#ext2_1').val();

            $('#mobiletype_1').on('change', function() {

                if (this.value == 'Office')

                {

                    $('#ext2_1').removeAttr('readonly');

                    $('#ext2_1').val();

                }

                else

                {

                    $('#ext2_1').attr('readonly','readonly');

                    $('#ext2_1').val('');

                }

            });

            $('#edit_mobiletype_1').on('change', function() {

                if (this.value == 'Office')

                {

                    $('#edit_ext2_1').removeAttr('readonly');

                    $('#edit_ext2_1').val();

                }

                else

                {

                    $('#edit_ext2_1').attr('readonly','readonly');

                    $('#edit_ext2_1').val('');

                }

            });

            $('#edit_mobiletype_2').on('change', function() {

                if (this.value == 'Office')

                {

                    $('#edit_ext2_2').removeAttr('readonly');

                    $('#edit_ext2_2').val();

                }

                else

                {

                    $('#edit_ext2_2').attr('readonly','readonly');

                    $('#edit_ext2_2').val('');

                }

            });

            var dat2 = $('#ext2_2').val();

            $('#mobiletype_2').on('change', function() {

                if (this.value == 'Office')

                {

                    $('#ext2_2').removeAttr('readonly');

                    $('#ext2_2').val();

                }

                else

                {

                    $('#ext2_2').attr('readonly','readonly');

                    $('#ext2_2').val('');

                }

            });

        });

        

    </script>

    <script>

                



        $("#zip").mask("99999");

    </script>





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

    

    <!-------start add contact detail module------------->

    <div id="admincontactdetail" class="modal fade" role="dialog">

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

                                                    <label class="control-label col-md-3">Address 1 <span class="star-required">*</span>:</label>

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

                                                    <label class="control-label col-md-3">City / State / Zip <span class="star-required">*</span>:</label>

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

                                                    <label class="control-label col-md-3">Telephone 1 <span class="star-required">*</span>:</label>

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

                                                    <label class="control-label col-md-3">Telephone 2:</label>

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

                                    <div class="col-md-3">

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



    <div id="editContact" class="modal fade" role="dialog">

        <div class="modal-dialog" style="width:850px;">



            <!-- Modal content-->

            <div class="modal-content note" style="width:850px;">

                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                    <h4 class="modal-title"> Edit Contact Detail</h4>

                </div>

                <form action="" method="post">

                    {{csrf_field()}}

                    <input type="hidden" name="customerid" value="{{$leadprospact->id}}">

                    <input type="hidden" name="editcontactid" id="editcontactid">

                    <div class="modal-body" style="width:1000px;">

                      <div class="form-tab">

                                                    <label class="control-label col-md-3">Name <span class="star-required">*</span>:</label>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-3">

                                                                <select type="text" class="form-control txtOnly" id="edit_nametype" name="edit_nametype">

                                                                    <option value="mr" >Mr.</option>

                                                                    <option value="mrs">Mrs.</option>

                                                                    <option value="miss">Miss.</option>

                                                                </select>			

                                                            </div>



                                                            <div class="col-md-4">

                                                                <input type="text" class="form-control textonly" id="edit_firstname" name="edit_firstname" placeholder="First">				

                                                            </div>



                                                            <div class="col-md-1"><div class="row">

                                                                    <input type="text" class="form-control textonly" id="edit_middlename" name="edit_middlename" maxlength="1" placeholder="M">				

                                                                </div>

                                                            </div>

                                                            <div class="">

                                                                <div class="col-md-4">

                                                                    <input type="text" class="form-control textonly" id="edit_lastname" name="edit_lastname" placeholder="Last">				

                                                                </div>

                                                            </div>  

                                                        </div>

                                                    </div> 

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Address 1 <span class="star-required">*</span>:</label>

                                                    <div class="col-md-6">

                                                        <input type="text" class="form-control" id="edit_contact_address1" name="edit_contact_address1"  placeholder="Address 1">				

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Address 2 :</label>

                                                    <div class="col-md-6">

                                                        <input type="text" class="form-control" id="edit_contact_address2" name="edit_contact_address2" placeholder="Address 2">				

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">City / State / Zip <span class="star-required">*</span>:</label>

                                                    <div class="col-md-2">

                                                        <input name="edit_city_1" value="" type="text" id="edit_city_1" class="textonly form-control">

                                                    </div>

                                                    <div class="">

                                                        <div class="col-md-2">

                                                            <select name="edit_state" id="edit_stateId1" class="form-control">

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

                                                            <input name="edit_zip_1" value="" type="text" id="edit_zip_1" class="form-control zip">

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Telephone 1 <span class="star-required">*</span>:</label>

                                                    <div class="col-md-2">

                                                        <input name="edit_mobile_1" placeholder="(999) 999-9999" type="tel" id="edit_mobile_1" class="form-control phone" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

                                                        <select name="edit_mobiletype_1" id="edit_mobiletype_1" class="form-control">

                                                            <option value="Mobile">Mobile</option>

                                                            <option value="Office">Office</option>



                                                            <option value="Other">Other</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                        <input class="form-control fsc-input" id="edit_ext2_1" name="edit_ext2_1" readonly placeholder="Ext" type="text">

                                                    </div>

                                                </div>





                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Telephone 2:</label>

                                                    <div class="col-md-2">

                                                        <input name="edit_mobile_2" placeholder="(999) 999-9999" value="" type="tel" id="edit_mobile_2" class="form-control phone" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

                                                        <select name="edit_mobiletype_2" id="edit_mobiletype_2" class="form-control">

                                                            <option value="Mobile">Mobile</option>

                                                            <option value="Office">Office</option>

                                                            <option value="Other">Other</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                        <input class="form-control fsc-input" readonly  id="edit_ext2_2"  name="edit_ext2_2"   placeholder="Ext" type="text">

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



                                                        <input name="edit_contact_fax_1" placeholder="(999) 999-9999" value="" type="tel" id="edit_contact_fax_1" class="phone form-control" onkeypress="return isNumberKey(event)">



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

                                                        <input type="text" class="form-control" id="edit_email_1" name="edit_email_1" value="">	

                                                    </div>            

                                                </div>

                        <div class="form-tab-button">

                            <div class="col-md-7 col-md-offset-3">

                                <div class="row" style="margin-left:-4px;">

                                    <div class="col-md-3">

                                        <input type="button" class="btn_new_save" id="editContactInfo" name="submit" value="Save">

                                    </div>

                                    <div class="col-md-3">

                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel1 </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </div>		

    </div>

    <!-------end add contact detail module------------->



    <!--<div id="alertss1" class="modal fade" role="dialog" >

      <div class="modal-dialog">

         Modal content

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

    </div>-->



    <!--<div id="alerts" class="modal fade" role="dialog" >

      <div class="modal-dialog">

         Modal content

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

    </div>-->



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

            

            

              $('#telephone').mask("(999) 999-9999");

              $('#telephone').attr("placeholder", "(000) 000-0000");
              $("#zipcode").mask("999999");
              $('#zipcode').attr("placeholder", "000000");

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

        if (nametype == "" || firstname == "" || lastname == "" || con_address1 == "" || city_1 == "" || state_1 == "" || zip_1 == "" || mobile_1 == "" || mobiletype_1 == "" || email_1 == "") {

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

                    $('#admincontactdetail').modal('hide');

                    if (response['data'] === true){

                    $('.recordcontactUpdate').text(response['message']).show().fadeOut(5000);

                    $("#addcontactdetailTable").load(" #addcontactdetailTable");

                    }



                }

            });

        }

        });



        $('#permenant_note_add').on('click',function() {

                    $('.NoteTitleLeft').html('{{$leadprospact->filename}}');

                    $('.NoteTitleRight').html('{{$leadprospact->fname}} {{$leadprospact->lname}}');

                    $('#notetype_user').val('Customer');

                    $('#notetype_user').attr('style','pointer-events:none');

                    $('#notetype_user').attr('readonly','readonly');

                    $('#notecustomerid').show();

                    $('#notecustomername').val("{{$leadprospact->id}}");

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

            if (nametype == "" || firstname == "" || lastname == "" || con_address1 == "" || city_1 == "" || state_1 == "" || zip_1 == "" || mobile_1 == "" || mobiletype_1 == "" || email_1 == "") {

                alert("Please Fill All Required Field");

                return false;

            } else {

                $.ajaxSetup({

                    headers: {

                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                    }

                });

                $.ajax({

                    url: "{{ route('admin.updatememberContactInfo') }}",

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

        $.ajax({

        type: "post",

                url: "{{route('customer.update',$leadprospact->id)}}",

                dataType: "json",

                data: $('#adminform').serialize(),

                success: function(data){

                $('#alerts').modal('hide');

                $('#alertss').modal('show');

                var vf = $('#text1').val('');

                // $("#adminform").load(" #adminform > *");

                },

                error: function(data){

                $('#alerts').modal('hide');

                $('#alertss1').modal('show');

                }

        });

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

        $('#company_name').removeAttr('required');

        $('#business_name').removeAttr('required');


        }

        else if (this.value == 'Business') {

        $('.per1').hide();

        $('.per').show();

        $('#company_name').addAttr('required');

        $('#business_name').addAttr('required');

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
</script>
<script>
    $(document).ready(function() {
        $("#effectivedate").datepicker({
            dateFormat: 'mm/dd/yy', // Set the date format to "mm/dd/yyyy"
        });
    });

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
    document.getElementById('effectivedate').addEventListener('input', function (e) {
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    @endsection()



