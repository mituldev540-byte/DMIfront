@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>
    .member-id > .row > div:not(:last-child) {
        position: relative;
    }
    .member-id > .row > div:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 50%;
        right: -10px;
        height: 2px;
        width: 6px;
        background-color: #000;
        transform: translateY(-50%);
    }
    .pr-0 {
        padding-right: 0;
    }
    .fancy-radio input[type="radio"] + span {
        display: block;
        cursor: pointer;
        position: relative;
        font-size: 16px;
    }
    .form-tab label {
        font-size: 16px;
        color: #444;
    }
    
    .tab-content {
        background: transparent;
    }
    .form-control-feedback {
        position: relative;
    }
    .panel {
        padding-bottom: 0px !important;
        padding-top: 5px;
    }
    .panel .panel-body {
        padding-top: 0px;
        padding-bottom: 0px;
    }
    .button-box > ul, .btn-box > ul {
        width: 100%;
    }
    .modal-footer {
        border: none;
    }
    .tess {

        text-align: right;

        position: absolute;

        font-size: 11px;

        margin: 22px 8px 0 0;

        right: 0;

        width: 100%;

    }

    .error {

        color: #fb3b37 !important;

        font-weight: 700 !important;

        text-align: left !important;

    }

    .error.form-control {

        border-color: #fb3b37;

    }
    .form-control {
        color: #000000;
        font-size: 14px;
        height: 34px !important;
        padding-left: 12px;
    }
    .Req_S {

        color: red;

    }

    .form-control:active,
    .form-control:focus,
    .form-control:focus:active {
        background-color: rgb(255, 250, 205) !important;
    }

    /* == */

    .btn-box {
        display: flex;
        align-items: center;
    }

    .row.pc-radio {
        display: flex;
    }

    @media (max-width:991px) {
        .tess {
            position: unset;
        
        }

        #step1 .form-tab .col-md-7 {
            padding: 0;
        }

        #step1 .form-tab .col-md-7 .row>div {
            margin-bottom: 5px;
        }

    }

    @media (max-width: 550px) {
        .col-xs-4{ width: 100%;}
    }

    @media (max-width: 480px) {
        .form-tab {
            margin-bottom: 0;
        }

        .form-tab label {
            padding-left: 0;
        }

        #step1 {
            padding-top: 0;
        }
    }
</style>

<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>

<!-- MAIN -->

<section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('/Ganesh-Admin/customer')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Member</h3>
      </div>
   </div>
</section>


<div class="main">

    <!-- MAIN CONTENT -->

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="">

                        <div class="col-md-12" style="padding: 0;">

                            <div class="wizard">

                                <div class="wizard-inner">

                                    <div class="connecting-line"></div>

                                    <!-- <ul class="nav nav-tabs nav-justified" role="tablist">

                                        <li role="basic" class="a_basic active" >

                                            <a href="#step1" class="activeli" data-toggle="tab" aria-controls="step1" role="tab" title="Step 1">Basic</a>

                                        </li>

                                        <li role="security" class="a_security" >

                                            <a href="#step4" class="activeli" data-toggle="tab" aria-controls="step2" role="tab" title="Step 2">Security</a>

                                        </li>

                                        <li role="product" class="a_product" >

                                            <a href="#step5" class="activeli" data-toggle="tab" aria-controls="step5" role="tab" title="Step 5">Product</a>

                                        </li>

                                        <li role="contact" class="a_contact" >

                                            <a href="#step3" class="activeli" data-toggle="tab" aria-controls="step3" role="tab" title="Step 3">Contact</a>

                                        </li>

                                        

                                        <li role="notes" class="a_notes" >

                                            <a href="#step2" class="activeli" data-toggle="tab" aria-controls="complete" role="tab" title="Complete">Notes</a>

                                        </li>

                                    </ul> -->

                                </div>



                                <form role="form" action="{{route('customer.store')}}" id="saveCustomerForm" method="post">

                                    {{csrf_field()}}

                                    <div class="tab-content">

                                        <input class="form-control" name="text1" id="text1" type="hidden" placeholder="Company Name">

                                        <div class="tab-pane active" role="tabpanel" id="step1">

                                            <div class="form-tab">

                                                <label class="col-md-3">Type :</label>

                                                <div class="col-lg-7 col-md-8">

                                                   <!-- <div class="row pc-radio">
                                                        <div class="col-md-4">
                                                            <label class="fancy-radio">
                                                                <input name="businesstype" id="Personal" value="Personal" type="radio">
                                                                <span><i></i>Personal</span>
                                                            </label>
                                                        </div>
                                                        <div class="col-md-5">
                                                            <label class="fancy-radio">
                                                                <input name="businesstype" id="Commercial" value="Business" type="radio" checked>
                                                                <span><i></i>Commercial</span>
                                                            </label>
                                                        </div>
                                                    </div>-->
                                                    <div class="row pc-radio">
                                                        <div class="col-md-4">
                                                            <select id="businesstype" name="businesstype" class="form-control">
                                                                <option value="Personal">Personal</option>
                                                                <option value="Business" selected>Commercial</option>
                                                                <option value="Both (Com & Per)">Both (Com & Per)</option>
                                                            </select>
                                                        </div>
                                                    </div>


                                                </div>
                                            </div>

                                            

                                            <div class="form-tab per">
                                                <label class="col-md-3">Company Name :<span class="tess">(Legal Name)</span></label>
                                                <div class=" col-lg-7 col-md-8">
                                                    <input class="form-control" name="company_name" id="company_name" placeholder="Company Name" required>
                                                </div>
                                                <div class="col-lg-1 purchase_estimate_date-asteriskcompany_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>	
                                            </div>
                                            <div class="form-tab per">
                                                <label class="col-md-3">Personal Name :<span class="tess">(DBA Name)</span></label>
                                                <div class=" col-lg-7 col-md-8">
                                                    <input class="form-control" name="business_name" id="business_name" placeholder="Business Name">
                                                </div>
                                            </div>
                                            <div class="form-tab">

                                            <label class="col-md-3" id="nameLabel">Primary Contact Name :</label>

                                            <div class="col-lg-7 col-md-8">
                                                <div class="row">
                                                    <div class="col-md-2 col-xs-2 pr-0">
                                                        <select name="typename" id="typename" class="form-control valid" aria-invalid="false">
                                                        <option value="mr">Mr.</option>
                                                        <option value="mrs">Mrs.</option>
                                                        <option value="miss">Miss.</option>
                                                        </select>

                                                    </div>
                                                    <div class="col-md-4 col-xs-4 ">
                                                        <input type="text" name="fname" id="fname" onkeyup="checkasterisk('fname')" class="form-control" placeholder="First Name">
                                                    </div>
                                                    <div class="col-md-2  col-xs-2">
                                                        <input type="text" class="form-control" name="mname" id="mname" placeholder="M">
                                                    </div>
                                                    <div class="col-md-4 col-xs-4 ">
                                                        <input type="text" class="form-control" name="lname" id="lname" onkeyup="checkasterisk('lname')" placeholder="Last Name">
                                                    </div>
                                                </div>
                                            </div>
                                                <!-- <div class=" col-lg-7 col-md-8">

                                                    <div class="row">

                                                        <div class="col-md-4 col-xs-4">

                                                            <input type="text" name="fname" id="fname" onkeyup="checkasterisk('fname')" class="form-control" placeholder="First Name">

                                                        </div>

                                                        <div class="col-md-4 col-xs-4">

                                                            <input type="text" class="form-control" name="mname" id="mname" placeholder="Middle Name">

                                                        </div>

                                                        <div class="col-md-4 col-xs-4">

                                                            <input type="text" class="form-control" name="lname" id="lname" onkeyup="checkasterisk('lname')" placeholder="Last Name">

                                                        </div>

                                                    </div>

                                                </div> -->

                                                <div class="col-lg-1 businessasterisk error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                </div>   


                                    
                                            <?php $personalData = DB::table('industries_master')->get(); ?>

                                            <div class="form-tab">

                                                <label class="col-md-3">Type of Insurance :</label>

                                                <div class=" col-lg-7 col-md-8">

                                                    <div class="row">

                                                        <div class="col-md-8">

                                                            <select name="productname" id="productname" class="form-control" placeholder="">

                                                            
                                                            <option value="">Select</option>
                                                            @foreach($personalData->sortBy('name') as $data)
                                                            <option value="{{$data->name}}">{{$data->name}}</option>
                                                            @endforeach

                                                            </select>

                                                        </div>

                                                        <div class="col-md-2" style="padding: 0;" bis_skin_checked="1">
                                                            <a href="{{url('/Ganesh-Admin/product')}}" title="Product" target="_blank" style="display: inline-block;">
                                                            <img src="{{s3_public_url('insuranceCompanylogo/Conv.png')}}" style="height: 20px;"></a>   
                                                        </div>

                                                    </div>

                                                </div>

                                            </div>
                                        
                                            <div class="form-tab">

                                                <label class="col-md-3"><span class="per"></span> Address 1 :</label>

                                                <div class=" col-lg-7 col-md-8">


                                                    <input class="form-control" name="address" id="address" placeholder="Address">
                                                </div>

                                                <div class="col-lg-1 purchase_estimate_date-asteriskaddress error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>	

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3"><span class="per"></span> Address 2 :</label>

                                                <div class=" col-lg-7 col-md-8">
                                                    <input class="form-control" name="address1" id="address1" placeholder="Address">
                                                </div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">Country :</label>

                                                <div class=" col-lg-7 col-md-8">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <select name="country" id="countries_states1" data-country="USA" class="form-control bfh-countries" placeholder="State" required>

                                                                <option value="">Country</option>

                                                                <option value="USA">USA</option>

                                                                <option value="India">India</option>

                                                            </select>

                                                        </div>

                                                        <!-- <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">City / State / Zip :</label>

                                                <div class=" col-lg-7 col-md-8">

                                                    <div class="row">

                                                        <div class="col-md-4 col-xs-4">

                                                            <input type="text" name="city" id="city" onkeyup="checkasterisk('city')" class="form-control" placeholder="City" required>

                                                        </div>

                                                        <div class="col-md-4 col-xs-4">
                                                            <?php
                                                            $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                                            ?>
                                                            <select id="stateold" onchange="checkasterisk('stateold')" name="state" class="form-control  bfh-states1" data-country="countries_states1" data-state="">
                                                                <option value="">Select</option>
                                                                @foreach($allstate as $allstlist)
                                                                <option value="{{$allstlist->code}}">{{$allstlist->code}}</option>
                                                                @endforeach
                                                            </select>
                                                            <select id="state" name="state" class="form-control bfh-stateshello" data-country="countries_states1" placeholder="State" style="display:none;">
                                                            </select>

                                                        </div>

                                                        <div class="col-md-4 col-xs-4">

                                                            <input type="text" class="form-control" name="zip" placeholder="Zip" id="zip" onkeyup="checkasterisk('zip')" required>

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-md-1 businesasterisk" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">Telephone 1 :</label>

                                                <div class=" col-lg-7 col-md-8">

                                                    <div class="row">

                                                        <div class="col-md-4 col-xs-4">

                                                            <input type="text" class="form-control " placeholder="Telephone No" name="telephone1" id="telephone1" onkeyup="checkasterisk('telephone1')" required>

                                                        </div>

                                                        <div class="col-md-4 col-xs-4">

                                                            <select name="telephone1type" id="telephone1type" onchange="checkasterisk('telephone1type')" class="form-control" placeholder="">
                                                                <option value="">Select</option>
                                                                <option value="Mobile">Mobile</option>
                                                                <option value="Office">Office</option>
                                                                <option value="Store">Store</option>
                                                                <option value="Resid">Resid</option>
                                                            </select>

                                                        </div>

                                                        <div class="col-md-4 col-xs-4">

                                                            <input type="text" onkeypress="return isNumberKey(event)" class="form-control" placeholder="Extension" readonly name="telephone1ext" id="telephone1ext">

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-md-1 businessasteriskk" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>



                                            <div class="form-tab">

                                                <label class="col-md-3">Telephone 2 :</label>

                                                <div class=" col-lg-7 col-md-8">

                                                    <div class="row">

                                                        <div class="col-md-4 col-xs-4">

                                                            <input type="text" class="form-control " placeholder="Telephone No" name="telephone2" id="telephone2">

                                                        </div>

                                                        <div class="col-md-4 col-xs-4">

                                                            <select name="telephone2type" id="telephone2type" class="form-control" placeholder="">
                                                                <option value="">Select</option>
                                                                <option value="Mobile">Mobile</option>
                                                                <option value="Office">Office</option>
                                                                <option value="Store">Store</option>
                                                                <option value="Resid">Resid</option>



                                                            </select>

                                                        </div>

                                                        <div class="col-md-4 col-xs-4">

                                                            <input type="text" onkeypress="return isNumberKey(event)" name="telephone2ext" id="telephone2ext" class="form-control" readonly placeholder="Extension">

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">Fax :</label>

                                                <div class=" col-lg-7 col-md-8">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <input type="text" class="form-control " placeholder="Fax" name="fax" id="fax">

                                                        </div>



                                                    </div>

                                                </div>

                                            </div>



                                            <div class="form-tab">

                                                <label class="col-md-3">Email :</label>

                                                <div class=" col-lg-7 col-md-8">

                                                    <div class="row">

                                                        <div class="col-md-8">

                                                            <input type="text" class="form-control" placeholder="Email" name="email" id="email" required>

                                                        </div>

                                                        <div class="col-md-1 purchase_estimate_date-asteriskemail error"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                                        <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                                    </div>

                                                </div>

                                            </div>
                                
                                            <div class="form-tab">
                                            <label class="col-md-3">DMI Member ID :</label>
                                                <div class="col-md-7 member-id">
                                                    <div class="row">
                                                        <div class="col-md-2 pr-0" style="width: 70px;">
                                                            <input class="form-control filename1" name="filename1" value="DMI" readonly>
                                                        </div>
                                                        <div class="col-md-1 pr-0" style="width: 60px;">
                                                            <input class="form-control filename2" name="filename2" value="B" readonly>
                                                        </div>
                                                        <div class="col-md-2 pr-0"style="width: 70px;">
                                                            <input class="form-control filename3" name="filename3"  value="USA" readonly>
                                                        </div>
                                                        <div class="col-md-1 pr-0" style="width: 60px;">
                                                            <input class="form-control filename4" name="filename4"  readonly>
                                                        </div>
                                                        <div class="col-md-2" style="width: 96px;">
                                                            <input class="form-control filename5" name="filename5" style="padding: 0px 0;">
                                                             <em style="display:none;color:red;" id="clientid2-error"
                                                                class="clientid2-error existmessage">ID Already
                                                                in use!</em>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                            



                                        </div>

                                        <div class="modal-footer" style="display: flex; justify-content: center;">
                                                
                                                <div class="">
                                                    <div class="btn-box">
                                                        <ul>
                                                            <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                                                            <li><a href='{{url('/Ganesh-Admin/customer')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;"> Cancel </a></li>
                                                        </ul>
                                                        
                                                        
                                                    </div>

                                                </div>

                                            </div>

                                        <div class="tab-pane" role="tabpanel" id="step2">

                                            <div class="input-group control-group after-add-more" style="width: 100%;">

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Note :</label>

                                                    <div class="col-md-5">

                                                        <input type="text" name="addmore[]" class="form-control" placeholder="Note">

                                                    </div>

                                                    <div class="col-md-3">

                                                        <div class="input-group-btn">

                                                            <button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i></button>

                                                        </div>

                                                    </div>



                                                </div>





                                            </div>

                                            <ul class="list-inline pull-right">

                                                <a class="btn btn-default prev-step activeli" href="#step3" data-toggle="tab" aria-controls="a_contact" role="tab" title="Step 3">Previous</a>

                                                <li><button type="submit" class="btn btn-primary next-step">Save and continue</button></li>

                                            </ul>

                                        </div>



                                        <div class="tab-pane" role="tabpanel" id="step3"><br>

                                            <div class="col-md-12 col-sm-12 col-xs-12">



                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Name :</label>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-3">

                                                                <select type="text" class="form-control txtOnly" id="nametype" name="nametype">

                                                                    <option value="Mr">Mr.</option>

                                                                    <option value="Mrs">Mrs.</option>

                                                                    <option value="Miss">Miss.</option>

                                                                </select>

                                                            </div>



                                                            <div class="col-md-4">

                                                                <input type="text" class="form-control textonly" id="firstname" name="firstname" placeholder="First">

                                                            </div>



                                                            <div class="col-md-1">
                                                                <div class="row">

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

                                                        <input type="text" class="form-control" id="con_address1" name="con_address1" placeholder="Address 1">

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Address 2 :</label>

                                                    <div class="col-md-6">

                                                        <input type="text" class="form-control" id="con_address2" name="con_address2" placeholder="Address 2">

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">City / State / Zip :</label>

                                                    <div class="col-md-2">

                                                        <input name="city_1" value="" type="text" id="city_1" class="textonly form-control">

                                                    </div>

                                                    <div class="">

                                                        <div class="col-md-2">

                                                            <select name="state_1" id="stateId1" class="form-control">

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

                                                    <label class="control-label col-md-3">Telephone No. 1:</label>

                                                    <div class="col-md-2">

                                                        <input name="mobile_1" placeholder="(999) 999-9999" value="" type="tel" id="mobile_1" class="form-control phone" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

                                                        <select name="mobiletype_1" id="mobiletype_1" class="form-control">

                                                            <option value="Mobile">Mobile</option>

                                                            <option value="Office">Office</option>



                                                            <option value="Other">Other</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                        <input class="form-control" id="ext2_1" name="ext2_1" readonly placeholder="Ext" type="text">

                                                    </div>

                                                </div>





                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Telephone No. 2:</label>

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

                                                        <input class="form-control fsc-input" readonly id="ext2_2" name="ext2_2" value="" placeholder="Ext" type="text">

                                                    </div>

                                                </div>

                                                <div class="form-tab" style="margin-bottom:0px;">

                                                    <label class="control-label col-md-3"></label>

                                                    <div class="col-md-5">

                                                        <label><input type="checkbox" class="" name="faxbli1" onclick="faxbli(this.form)"> Same As Above Personal Fax</label>

                                                    </div>



                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Fax No. :</label>

                                                    <div class="col-md-4">



                                                        <input name="contact_fax_1" placeholder="(999) 999-9999" value="" type="tel" id="contact_fax_1" class="phone form-control" onkeypress="return isNumberKey(event)">



                                                    </div>



                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3"></label>

                                                    <div class="col-md-5">

                                                        <label><input type="checkbox" class="" name="emailbli1" onclick="emailbli(this.form)"> Same As Above Email</label>

                                                    </div>



                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Email :</label>

                                                    <div class="col-md-4">

                                                        <input type="text" class="form-control" id="email_1" name="email_1" value="">

                                                    </div>

                                                </div>



                                            </div>







                                            <ul class="list-inline pull-right">

                                                <a href="#step5" data-toggle="tab" aria-controls="a_product" role="tab" title="Step 5" class="btn btn-default prev-step activeli">Previous</a>

                                                <a href="#step2" data-toggle="tab" aria-controls="a_notes" role="tab" title="Step 2" class="btn btn-info prev-step activeli">Next</a>

                                            </ul>

                                        </div>



                                        <div class="tab-pane" role="tabpanel" id="step4">

                                            <div class="row"><br>

                                                <div class="col-md-7 col-sm-7 col-xs-12">

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Username :</label>

                                                        <div class="col-md-8">



                                                            <input type="text" readonly="" class="form-control" id="" value="" name="">



                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Question 1 :</label>

                                                        <div class="col-md-8">

                                                            <select name="question1" id="question1" class="form-control" name="question1">

                                                                <option value="What is the name of your favorite pet?">What is the name of your favorite pet?</option>

                                                            </select>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Question 2 :</label>

                                                        <div class="col-md-8">

                                                            <select name="question2" id="question2" class="form-control" name="question2">

                                                                <option value="What is your favorite movie?">What is your favorite movie?</option>

                                                            </select>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Question 3 :</label>

                                                        <div class="col-md-8">

                                                            <select name="question3" id="question3" class="form-control" name="question3">

                                                                <option value="In what year was your father born?">In what year was your father born?</option>

                                                            </select>

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-md-5 col-sm-5 col-xs-12">

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Reset Days:</label>

                                                        <div class="col-md-4">



                                                            <select name="resetdays" id="resetdays" class="form-control" style="pointer-events:none;">

                                                                <option value="">---Select---</option>

                                                                <option value="30">30</option>

                                                                <option value="45">45</option>

                                                                <option value="90">90</option>

                                                                <option value="120">120</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-md-4"> <input name="resetdate" value="" type="text" id="reset_date" class="form-control" readonly=""></div>

                                                    </div>



                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Answer 1:</label>

                                                        <div class="col-md-8">

                                                            <input readonly="" name="answer1" type="text" id="answer1" class="form-control">

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Answer 2:</label>

                                                        <div class="col-md-8">

                                                            <input name="answer2" readonly="" type="text" id="answer2" class="form-control">

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Answer 3:</label>

                                                        <div class="col-md-8">

                                                            <input name="answer3" readonly="" value="" type="text" id="answer3" class="form-control">

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                            <ul class="list-inline pull-right">

                                                <a href="#step1" data-toggle="tab" aria-controls="a_basic" role="tab" title="Step 1" class="btn btn-default prev-step activeli">Previous</a>

                                                <a href="#step5" data-toggle="tab" aria-controls="a_product" role="tab" title="Step 5" class="btn btn-info prev-step activeli">Next</a>



                                            </ul>

                                        </div>

                                        <div class="tab-pane" role="tabpanel" id="step5">

                                            <div class="row"><br>

                                                <ul class="nav nav-tabs nav-justified" role="tablist">

                                                    <li role="personal" class=" active">

                                                        <a href="#step111" data-toggle="tab" aria-controls="step111" role="tab" title="Step 111">Personal</a>

                                                    </li>

                                                    <li role="commercial" class="">

                                                        <a href="#step211" data-toggle="tab" aria-controls="step211" role="tab" title="Step 211">Commercial</a>

                                                    </li>

                                                    <li role="life" class="">

                                                        <a href="#step311" data-toggle="tab" aria-controls="step311" role="tab" title="Step 311">Life</a>

                                                    </li>

                                                    <li role="health" class="">

                                                        <a href="#step411" data-toggle="tab" aria-controls="step411" role="tab" title="Step 411">Health</a>

                                                    </li>



                                                    <li role="bond" class="">

                                                        <a href="#step511" data-toggle="tab" aria-controls="step511" role="tab" title="Step 511">Bond</a>

                                                    </li>

                                                    <li role="other" class="">

                                                        <a href="#step611" data-toggle="tab" aria-controls="step611" role="tab" title="Step 611">Other</a>

                                                    </li>

                                                </ul>



                                            </div>

                                            <ul class="list-inline pull-right">

                                                <a href="#step4" data-toggle="tab" aria-controls="a_security" role="tab" title="Step 4" class="btn btn-default prev-step activeli">Previous</a>

                                                <a href="#step3" data-toggle="tab" aria-controls="a_contact" role="tab" title="Step 3" class="btn btn-info prev-step activeli">Next</a>



                                            </ul>

                                        </div>

                                        <div class="tab-pane" role="tabpanel" id="complete">

                                            <h3>Complete</h3>

                                            <p>You have successfully completed all steps.</p>

                                        </div>



                                        <div class="clearfix"></div>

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



<script type="text/javascript">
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

        if (f.emailbli1.checked == true) { //alert();

            $('#email_1').val(f.email.value);

            $('#email_1').attr('readonly', 'readonly');

        } else {

            $('#email_1').val('');

            $('#email_1').removeAttr('readonly');

        }

    }



    $("#mobile_1").mask("(999) 999-9999");

    $("#mobile_2").mask("(999) 999-9999");

    $("#ext2_1").mask("99999");

    $("#ext2_2").mask("99999");

    $("#zip_1").mask("99999");



    $('#zip').mask("99999");





    $('#telephone1').mask("(999) 999-9999");

    $('#telephone1').attr("placeholder", "(000) 000-0000");



    $('#telephone2').mask("(999) 999-9999");

    $('#telephone2').attr("placeholder", "(000) 000-0000");



    $('#fax').mask("(999) 999 -9999");

    $('#fax').attr("placeholder", "(000) 000-0000");

    $("#countries_states1").change(function()

        {

            var id = $(this).val();

            if (id == 'USA')

            {

                $('#zip').mask("99999");



                //$('#zipcodes').mask("99999");

                $('#telephone1').mask("(999) 999-9999");

                $('#telephone1').attr("placeholder", "(000) 000-0000");



                $('#telephone2').mask("(999) 999-9999");

                $('#telephone2').attr("placeholder", "(000) 000-0000");



                $('#fax').mask("(999) 999 -9999");

                $('#fax').attr("placeholder", "(000) 000-0000");



            } else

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

    $('.activeli').on('click', function() {

        //alert($(this).attr('aria-controls'));

        if ($('#saveCustomerForm').valid()) {

            var step = $(this).attr('aria-controls');

            $('.nav-tabs li.active').removeClass('active');

            $('.' + step).addClass('active');

        } else

        {

            return false;

        }



    });



    $(document).ready(function() {





        $('#saveCustomerForm').validate({ // initialize the plugin

            rules: {

                company_name: {

                    required: true,

                },



                fname: {

                    required: true,

                },



                lname: {

                    required: true,

                },

                address: {

                    required: true,

                },

                city: {

                    required: true,

                },

                state: {

                    required: true,

                },

                zip: {

                    required: true,

                },

                telephone1: {

                    required: true,

                    // pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                },

                telephone2: {

                    // pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                },

                fax: {

                    // pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                },

                email: {

                    required: true,

                    email: true,

                    remote: function() {

                        var email = $('#email').val();

                        if (email != '') {

                            $.ajaxSetup({

                                headers: {

                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                }

                            });

                            $.ajax({

                                type: "POST",

                                url: "{{route('customer.emailValidation')}}",

                                data: {

                                    email: email,

                                },

                                dataType: "json",

                                success: function(result, status, xhr) {

                                    if (result['email'] === email) {

                                        $('.emailError').text('The email has already been taken.').show();

                                        $(':button[type="submit"]').prop('disabled', true);

                                    } else {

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

                company_name: {

                    required: "The Company Name field is required.",

                },



                fname: {

                    required: "The fname field is required.",

                },

                lname: {

                    required: "The lname field is required.",

                },

                address: {

                    required: "The address field is required.",

                },

                city: {

                    required: "The city field is required.",

                },

                state: {

                    required: "The state field is required.",

                },

                zip: {

                    required: "The zip field is required.",

                },

                telephone1: {

                    required: "The telephone1 field is required.",

                    // pattern: "Please enter numbers only",

                },

                telephone2: {

                    pattern: "Please enter numbers only",

                },

                fax: {

                    pattern: "Please enter numbers only",

                },

                email: {

                    required: "The email field is required.",

                },

                mobile_1: {

                    pattern: "Please enter numbers only",

                },

            },

            errorElement: "em",

            errorPlacement: function(error, element) {

                // Add the `help-block` class to the error element

                error.addClass("help-block");

                // Add `has-feedback` class to the parent div.form-group

                // in order to add icons to inputs

                element.parents(".form-group").addClass("has-feedback");

                if (element.prop("type") === "checkbox") {

                    error.insertAfter(element.parent("label"));

                } else {

                    error.insertAfter(element);

                }

                // Add the span element, if doesn't exists, and apply the icon classes to it.

                if (!element.next("span")[0]) {

                    $("<span class='glyphicon glyphicon-remove form-control-feedback'></span>").insertAfter(element);

                }

                $(element).parent().parent().find('.Req_S').show();

            },

            // success: function (label, element) {

            //     // Add the span element, if doesn't exists, and apply the icon classes to it.

            //     if (!$(element).next("span")[0]) {

            //         $("<span class='glyphicon glyphicon-ok form-control-feedback'></span>").insertAfter($(element));

            //     }

            // },

            highlight: function(element, errorClass, validClass) {

                $(element).closest('.form-group, .has-feedback').removeClass('has-success').addClass('has-error')

                $(element).next("span").addClass("glyphicon-remove").removeClass("glyphicon-ok");

                $('.previous2').css({
                    "display": "none"
                });

            },

            unhighlight: function(element, errorClass, validClass) {

                $(element).closest('.form-group, .has-feedback').removeClass('has-error').addClass('has-success');

                $(element).next("span").addClass("glyphicon-ok").removeClass("glyphicon-remove");



                var company_name = $('#company_name').val();

                var business_name = $('#business_name').val();



                var fname = $('#fname').val();

                var lname = $('#lname').val();

                var address = $('#address').val();

                var city = $('#city').val();



                var state = $('#stateId').val();

                var zip = $('#zip').val();

                var telephone1 = $('#telephone1').val();

                var email = $('#email').val();





                if (company_name != '' && business_name != '' && fname != '' && lname != ''

                    &&
                    address != '' && city != '' && state != '' && zip != '' && telephone1 != '' && email != '')

                {

                    $('.activeli').css({
                        "display": "block"
                    });







                }



            }

        });



        $('input').on('keyup', function() {

            var input = $(this).val();

            var name = $(this).attr('name');

            // alert(name);

            if (input)

            {

                if (name == 'city' || name == 'state' || name == 'zip')

                {

                    var city = $('#city').val();

                    var state = $('#state').val();

                    var zip = $('#zip').val();

                    if (city !== '' && state !== '' && zip !== '')

                    {

                        $(this).parent().parent().parent().parent().find('.Req_S').hide();

                    } else

                    {

                        $(this).parent().parent().parent().parent().find('.Req_S').show();

                    }

                } else if (name == 'fname' || name == 'lname')

                {

                    var fname = $('#fname').val();

                    var lname = $('#lname').val();

                    if (fname !== '' && lname !== '')

                    {

                        $(this).parent().parent().parent().parent().find('.Req_S').hide();

                    } else

                    {

                        $(this).parent().parent().parent().parent().find('.Req_S').show();

                    }

                } else if (name == 'telephone1')

                {

                    var telephone1 = $('#telephone1').val();

                    var telephone_type1 = $('#telephone_type1').val();

                    if (telephone1 !== '' && telephone_type1 !== '')

                    {

                        $(this).parent().parent().parent().parent().find('.Req_S').hide();

                    } else

                    {

                        $(this).parent().parent().parent().parent().find('.Req_S').show();

                    }

                } else if (name == 'email')

                {

                    var email = $('#email').val();

                    if (email !== '')

                    {

                        $(this).parent().parent().find('.Req_S').hide();

                    } else

                    {

                        $(this).parent().parent().find('.Req_S').show();

                    }

                } else

                {

                    $(this).parent().parent().find('.Req_S').hide();

                }

            } else

            {

                if (name == 'city' || name == 'state' || name == 'zip' || name == 'telephone1' || name == 'telephone_type1' || name == 'fname' || name == 'lname')

                {

                    $(this).parent().parent().find('.Req_S').show();

                } else

                {

                    $(this).parent().parent().find('.Req_S').show();

                }

            }

        });

        $('textarea').on('keyup', function() {

            var input = $(this).val();

            if (input)

            {

                $(this).parent().parent().find('.Req_S').hide();

            } else

            {

                $(this).parent().parent().find('.Req_S').show();

            }

        });

        $('#telephone1').on('change', function() {

            var telephone1 = $('#telephone1').val();

            var telephone_type1 = $('#telephone_type1').val();

            if (telephone1 !== '' && telephone_type1 !== '')

            {

                $(this).parent().parent().find('.Req_S').hide();

            } else

            {

                $(this).parent().parent().find('.Req_S').show();

            }

        });

        $('select').on('change', function() {

            var input = $(this).val();

            var name = $(this).attr('name');

            if (input)

            {

                if (name == 'state')

                {

                    var city = $('#city').val();

                    var state = $('#state').val();

                    var zip = $('#zip').val();

                    if (city !== '' && state !== '' && zip !== '')

                    {

                        $(this).parent().parent().find('.Req_S').hide();

                    } else

                    {

                        $(this).parent().parent().find('.Req_S').show();

                    }

                } else if (name == 'telephone_type1')

                {

                    var telephone1 = $('#telephone1').val();

                    var telephone_type1 = $('#telephone_type1').val();

                    var ext1 = $('#ext1').val();

                    // alert(telephone_type1);

                    if (telephone_type1 == 'Office')

                    {

                        if (telephone1 !== '' && telephone_type1 !== '')

                        {

                            $(this).parent().parent().find('.Req_S').hide();

                        } else

                        {

                            $(this).parent().parent().find('.Req_S').show();

                        }

                    } else

                    {

                        if (telephone1 !== '' && telephone_type1 !== '')

                        {

                            $(this).parent().parent().find('.Req_S').hide();

                        } else

                        {

                            $(this).parent().parent().find('.Req_S').show();

                        }

                    }

                } else

                {

                    $(this).parent().parent().find('.Req_S').hide();

                }

            } else

            {

                if (name == 'state' || name == 'telephone_type1')

                {

                    $(this).parent().parent().find('.Req_S').show();

                } else

                {

                    $(this).parent().parent().find('.Req_S').show();

                }

            }

        });

        $(".add-more").click(function() {



            var html = $(".copy").html();



            $(".after-add-more").after(html);



        });





        $("body").on("click", ".remove", function() {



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

        } else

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

        } else

        {

            document.getElementById('telephone2ext').readOnly = true;

            $('#telephone2ext').val('');

        }

    })



    $("#zip").mask("99999");
</script>







<script>
    var dat2 = $('#ext2_1').val();

    $('#mobiletype_1').on('change', function() {

        if (this.value == 'Office')

        {

            document.getElementById('ext2_1').removeAttribute('readonly');

            $('#ext2_1').val();

        } else

        {

            document.getElementById('ext2_1').readOnly = true;

            $('#ext2_1').val('');

        }

    })
</script>

<script>
    var dat2 = $('#ext2_2').val();

    $('#mobiletype_2').on('change', function() {

        if (this.value == 'Office')

        {

            document.getElementById('ext2_2').removeAttribute('readonly');

            $('#ext2_2').val();

        } else

        {

            document.getElementById('ext2_2').readOnly = true;

            $('#ext2_2').val('');

        }

    });



    $("#ext2_2").mask("99999");

    $("#ext2_1").mask("99999");

    $("#zip").mask("99999");



    // $("input[name='telephone1']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='telephone2']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='fax']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='mobile_1']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='mobile_2']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='contact_fax_1']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });
</script>





<div id="alertss" class="modal fade" role="dialog">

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
    $('select').on('change', function() {

        $('#text1').val(this.value);

    });

    jQuery(function($) {

        var input = $('input,textarea,select');

        input.on('keydown', function() {

            var key = event.keyCode || event.charCode || event.which;



            if (key == 8 || key == 46) {

                $('#text1').val(key);

            } else {

                $('#text1').val(key);

            }

        });

    });

    $(document).ready(function() {

        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {

            var currentTab = $(e.target).text(); // get current tab

            var vf = $('#text1').val(); //alert(vf);

            var current_tab = e.target;

            var previousTab = $(e.relatedTarget).text();

            var target = $(e.relatedTarget).attr("href");

            $('.no-button').eq(0).attr('href', target);

            var href = $('.no-button').attr('href');



            if (target == href) {

                if (vf)

                { // alert('2');

                    $("#alerts").modal({

                        show: true,

                    });



                } else

                {



                }

            } else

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

    $(document).on('click', '.no-button', function() {

        var href = $(this).attr('href');

        var $link = $('li.active a[data-toggle="tab"]');

        $link.parent().removeClass('active');

        var tabLink = $link.attr('href'); //alert(tabLink);

        $('#alerts').modal('hide');

        $('#myTab a[href="' + href + '"]').tab('show');



    });
</script>



<script>
    $(function() {

        $('.primary1').click(function() { //alert(newopt);

            $.ajax({

                type: "post",

                url: "{{route('customer.store')}}",

                dataType: "json",

                data: $('#adminform').serialize(),

                success: function(data) {

                    $('#alerts').modal('hide');

                    $('#alertss').modal('show');

                    var vf = $('#text1').val('');

                    // $("#adminform").load(" #adminform > *");

                },

                error: function(data) {

                    $('#alerts').modal('hide');

                    $('#alertss1').modal('show');

                }

            });



            //$('#myModal2').modal('hide');

        });

    });
</script>

<script type="text/javascript">
    $(document).ready(function() {

        $("#button").click(function() {

            location.reload(true);

        });

    });
</script>



<!--<script>
    $('input[type=radio][name=businesstype]').change(function() {

        if (this.value == 'Personal') {

            $('.per').hide();

            $('.per1').show();

            $('#company_name').removeAttr('required');

            $('#business_name').removeAttr('required');

        } else if (this.value == 'Business') {

            $('.per1').hide();

            $('.per').show();

            $('#company_name').addAttr('required');

            $('#business_name').addAttr('required');

        }

    });
</script>-->
<script>
    $('#businesstype').change(function() {
        if (this.value == 'Personal') {
            $('.per').hide();
            $('.per1').show();
            $('#company_name').removeAttr('required');
            $('#business_name').removeAttr('required');
            $('.filename2').val('P');
        } else if (this.value == 'Business') {
            $('.per1').hide();
            $('.per').show();
            $('#company_name').attr('required', 'required');
            $('#business_name').attr('required', 'required');
            $('.filename2').val('B');
        } else if (this.value == 'Both (Com & Per)') {
            $('.per1').show();
            $('.per').show();
            $('#company_name').attr('required', 'required');
            $('#business_name').attr('required', 'required');
            $('.filename2').val('CP');
        }
    });
</script>


<script type="text/javascript">
    function isNumberKey(evt) {

        var charCode = (evt.which) ? evt.which : event.keyCode

        if (charCode > 31 && (charCode < 48 || charCode > 57))

            return false;

        return true;

    }
    $('#countries_states1').on('change', function() {
        var countcode = $('#countries_states1').find(":selected").text();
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
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
/*$(document).ready(function() {
    // Your code goes here
    const businessTypeRadios = $("input[name='businesstype']");

    businessTypeRadios.on('change', function() {
        if ($(this).is(':checked')) {
            const selectedValue = $(this).val();
            
            var url = '{!! URL::to('get-personal-data') !!}?selectedValue=' + encodeURIComponent(selectedValue);

                $.get(url, function(data) {

                    console.log(data);
                    $('#productname').empty(); 
                    $('#productname').append('<option value="">Select</option>');

                    // Check if the response contains data and display product names
                    if (data.data.length > 0) {
                        $.each(data.data, function(index, item) {
                            // Use the correct field name based on the available property in the response
                            var displayName = item.productname || item.name; // Check for 'productname' first, fallback to 'name'
                            $('#productname').append('<option value="' + displayName + '">' + displayName + '</option>');
                        });
                    }
                }).fail(function(xhr, status, error) {
                console.error('Error fetching data:', error);
                                    
                });
        }
    });

    
});*/

$(document).ready(function() {
    // Reference the dropdown
    const businessTypeSelect = $("#businesstype");

    // Listen to the change event
    businessTypeSelect.on('change', function() {
        const selectedValue = $(this).val();

        // Build the URL with the selected value
        const url = '{!! URL::to('get-personal-data') !!}?selectedValue=' + encodeURIComponent(selectedValue);

        // Send AJAX GET request
        $.get(url, function(data) {
            console.log(data); // Log response for debugging

            // Clear the product dropdown and add a default option
            $('#productname').empty();
            $('#productname').append('<option value="">Select</option>');

            // Populate the dropdown if data is returned
            if (data.data && data.data.length > 0) {
                $.each(data.data, function(index, item) {
                    // Use 'productname' if available, fallback to 'name'
                    const displayName = item.productname || item.name;
                    $('#productname').append('<option value="' + displayName + '">' + displayName + '</option>');
                });
            } else {
                console.warn('No data returned from the server');
            }
        }).fail(function(xhr, status, error) {
            console.error('Error fetching data:', error);
            alert('Failed to fetch product names. Please try again.');
        });
    });

    // Trigger the change event on page load to initialize data for the default selected value
    businessTypeSelect.trigger('change');
});

</script>

<script>
    function checkasterisk(value) {
            if (value == "fname" || value == "lname") {
                var fname = $('#fname').val();
                var lname = $('#lname').val();
                if (fname.length > 0 && lname.length > 0) {
                    $('.businessasterisk').hide();
                } else {
                    $('.businessasterisk').show();
                }
            }
            else if (value == "city" || value == "stateold" || value == "zip") {
                var city = $('#city').val();
                var stateold = $('#stateold').val();
                var zip = $('#zip').val();
                if (city.length > 0 && stateold.length > 0 && zip.length > 0) {
                    $('.businesasterisk').hide();
                } else {
                    $('.businesasterisk').show();
                }
            }
            else if (value == "telephone1" || value == "telephone1type") {
                var telephone1 = $('#telephone1').val();
                var telephone1type = $('#telephone1type').val();
                if (telephone1.length > 0 && telephone1type.length > 0) {
                    $('.businessasteriskk').hide();
                } else {
                    $('.businessasteriskk').show();
                }
            }
        }
        
		$(document).ready(function() {
                $('#city').on('input', function() {
                checkasterisk('city');
            });

            $('#stateold').on('change', function() {
                checkasterisk('stateold');
            });

             $('#zip').on('input', function() {
                checkasterisk('zip');
            }); 
            $('#fname').on('input', function() {
                checkasterisk('fname');
            });

            $('#lname').on('input', function() {
                checkasterisk('lname');
            });

             $('#telephone1').on('input', function() {
                checkasterisk('telephone1');
            }); 

            $('#telephone1type').on('change', function() {
                checkasterisk('telephone1type');
            }); 
        }); 

        $('#company_name').keyup(function(e) {
		$('.purchase_estimate_date-asteriskcompany_name').hide();
	});
		$('#address').keyup(function(e) {
		$('.purchase_estimate_date-asteriskaddress').hide();
	});

    $('#email').keyup(function(e) {
		$('.purchase_estimate_date-asteriskemail').hide();
	});

    </script>

<script>
    $(document).ready(function () {
        // Function to update the label based on selected businesstype
        function updateLabel() {
            var businesstype = $('#businesstype').val();

            if (businesstype == 'Personal') {
                $('#nameLabel').text('Name :');
            } else if (businesstype == 'Business') {
                $('#nameLabel').text('Primary Contact Name :');
            }
        }

        // Trigger the update on page load
        updateLabel();

        // Trigger the update when the businesstype dropdown value changes
        $('#businesstype').change(function () {
            updateLabel();
        });
    });


    $('#countries_states1').change(function() {
        var selectedValue = $(this).val();
        $('.filename3').val(selectedValue);
    });
    $('#stateold').change(function() {
        var stateold = $(this).val();
        $('.filename4').val(stateold);
    });

$('#businesstype, #countries_states1, #stateold').on('change', function() {
    // Get the value of the selected option for either countries_states1 or stateold
    var filename3 = $('#countries_states1').val();
    var filename4 = $('#stateold').val();
    var filename1 = $('.filename1').val();
    var filename2 = $('#businesstype').val();

    // Build the URL with the selected values as query parameters
    const url = '{!! URL::to('get-memberid-data') !!}?filename3=' + encodeURIComponent(filename3) +
                '&filename4=' + encodeURIComponent(filename4) + 
                '&filename1=' + encodeURIComponent(filename1) +
                '&filename2=' + encodeURIComponent(filename2);

    // Send an AJAX request to the backend
    $.ajax({
        url: url,
        method: 'GET',
        success: function(response) {
            // Handle the response from the server (e.g., display the returned data)
            console.log('Data received:', response);
            
            const filename = response.filename; 
            
            const numberMatch = filename.match(/(\d+)$/);  
            const extractedNumber = numberMatch[0];  // This will give you "00004" or "00005"
            console.log('Extracted number:', extractedNumber);

            // Convert the extracted number to an integer and increment it by 1
            let incrementedNumber = parseInt(extractedNumber, 10) + 1;

            // Format the number back to a string with leading zeros (ensure it has 5 digits, like "00005")
            let formattedNumber = incrementedNumber.toString().padStart(extractedNumber.length, '0');
            
            console.log('Incremented number:', formattedNumber);

            $('.filename5').val(formattedNumber); 
        
        },
        error: function(err) {
            console.error('An error occurred:', err);
        }
    });
});

$('.filename5').on('blur', function() {
    // Get the value of the selected option for either countries_states1 or stateold
    var filename3 = $('#countries_states1').val();
    var filename4 = $('#stateold').val();
    var filename1 = $('.filename1').val();
    var filename2 = $('#businesstype').val();
    var filename5 = $('.filename5').val();

    // Build the URL with the selected values as query parameters
    const url = '{!! URL::to('get-id-data') !!}?filename3=' + encodeURIComponent(filename3) +
                '&filename4=' + encodeURIComponent(filename4) + 
                '&filename1=' + encodeURIComponent(filename1) +
                '&filename2=' + encodeURIComponent(filename2) +
                '&filename5=' + encodeURIComponent(filename5);

    // Send an AJAX request to the backend
    $.ajax({
        url: url,
        method: 'GET',
        success: function(response) {
            
            console.log('Data received:', response);

                if(response == 1){
                    $('#clientid2-error').show();
                } else {
                    $('#clientid2-error').hide();
                }            
            
        },
        error: function(err) {
            console.error('An error occurred:', err);
        }
    });
});

</script>

@endsection()