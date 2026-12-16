@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@if(Auth::user()->flag >='3')
<style>
.table>tbody>tr>td, .table>tfoot>tr>td{
    line-height:15px !important;
    height:15px !important;
}
.Branch{
    height: 35px !important;
        /*width: 75% !important;
    margin-left: 12% !important;*/
}
    .fa-edit{
    color: #0f4cc5 !important;
    padding:5px;
}
.fa-trash{
    color: #ef1010 !important;
    padding:5px;
}
.buttons-copy{
    display:none;
}
.btn-action{
    background: transparent !important;
}
    .nav-tabs > li {
        width: 12.5%;
    }
    input[type=checkbox]{
        opacity:0;
        position: absolute;
    }
    input[type=checkbox] + label {
        position:relative;
    }
    input[type=checkbox] + label{
        background:url(https://financialservicecenter.net/public/adminlte/icon_checkbox.png) no-repeat left top;
        padding-left:30px;
        height:25px;
    }
    input[type=checkbox]:checked + label {
        background:url(https://financialservicecenter.net/public/adminlte/icon_checkbox.png) no-repeat left -24px;
        font-style: normal;
    }

    .card{
        pointer-events: none;
    }
    .questionbox {
        display: none;
    }
    .nav-tabs > li {
    width: 12.5% !important;
}
#7 .nav-tabs > li > a{
    font-size: 18px !important;
}
</style>
@endif
<script  type="text/javascript" src="https://financialservicecenter.net/public/dashboard/js/passwordst.js"></script>
<style>
#7 .nav-tabs > li > a{
    font-size: 18px !important;
}
.table>tbody>tr>td, .table>tfoot>tr>td {
    line-height: 15px !important;
    height: 15px !important;
    padding: 0 5px !important;
    vertical-align: baseline;
}
.Branch{
    height: 35px !important;
       /* width: 75% !important;
    margin-left: 12% !important;*/
}
   .fa-edit{
    color: #0f4cc5 !important;
    padding:5px;
}
.fa-trash{
    color: #ef1010 !important;
    padding:5px;
}
.buttons-copy{
    display:none;
}
.btn-action{
    background: transparent !important;
}
 .btn-primary {
    background-color: #52b6ef !important;
    border-color: #52b6ef !important;
}
.form-tab label{
    padding: 5px 0 !important;
}
/*.form-tab-title{
        width: 75% !important;
            margin-left: 12% !important;
}*/
.nav-tabs > li {
    width: 12.5% !important;
}
    .padzero{
        padding:0px!important;
    }
    .federal_effective {
        width: 16%;
    }
    .federal_due {
        width: 17%;
    }
    .help-block strong {
        color: #bd2626;
    }
    .share_persentage {
        width: 11%;
    }
    .help-block {
        color: #bd2626;
    }
    .alert-success {
        color: #0f0f0f;
        background-color: #79c879;
        border-color: #3c763d;
    }
    .insu_add {
        float: right;
        width: 11%;
        margin: 33px 1% 0 1%;
    }
    .professional_btn {
        float: right;
    }
    .form-control::placeholder {
        color: #777;
    }
    .share_date {
        width: 13%;
    }
    .share_position {
        width: 20%;
    }
    .federal_entity {
        width: 13%;
    }

    #renewRecord .form-control{
        margin-bottom:15px;
    }
    #renewRecord  label.text-right{
        text-align:right!important;
        width:100%;
    }
    .newcmpname{
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 77px;
    }
    .Branch .titleleft{
        width: 45%;
        float: left;
        text-align: left;
        padding-left: 15px;
        padding-top: 5px;
    }
    .togglebox{
        float:right;
        margin-right:10px;
    }
    .togglebox label{
        padding-right:10px;
    }
    .customfieldsbox{
        border:1px solid #ccc;
        padding:15px;
        margin-bottom:15px;
    }
    .customfieldsbox .col-md-3, .customfieldsbox .col-md-2, .customfieldsbox .col-md-1{
        padding:0px 10px!important;
    }
    .mt30{
        margin-top:30px;
    }
    .btn-toggle a{
        margin:0px 5px;
        border-radius:4px!important;
    }
    /*.nav-tabs > li{width:19.6%!important;}*/
    .btnyes.active{
        background-color: #00a65a!important;
        border-color: #008d4c!important;
        color:#fff!important;
    }
    .btnno.active{
        background-color: #ac2925!important;
        border-color: #ac2925!important;
        color:#fff!important;
    }

    /*.form-group{display:inline-block!important; width:100%!important; margin:5px 0px!important;}*/
    .progress{
        margin-top:5px;
        height:8px;
    }
    .customfieldsbox label{
        font-size:14px!important;
    }
    .modal-content.note{
        /* display: inline-block !important; */
        /*padding: 10px !important;*/
    }
    a.btn.btn-primary.note{
        /* display: inline-block !important; */
        float: right;
        margin-bottom: 10px !important;
    }
</style>
<section class="content-header">
    <h1>Admin Profile</h1>
</section>
<div class="content">
    <!-- MAIN CONTENT -->
    <div class="">

        <div class="panel">
            <div class="panel-body padzero">
                <div id="exTab2" class="tab-form">	
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#1" data-toggle="tab">Company</a></li>
                        <li><a href="#2" data-toggle="tab">Contact</a></li>
                        <li><a href="#3" data-toggle="tab">Security</a></li>
                        <li><a href="#4" data-toggle="tab">Formation</a></li>
                        <li><a href="#5" data-toggle="tab">Taxation</a></li>
                        <li><a href="#6" data-toggle="tab">License</a></li>
                        <li><a href="#7" data-toggle="tab">Banking</a></li>
                        <li><a href="#8" data-toggle="tab">Other</a></li>
                    </ul>

                    <div class="tab-content">
                        <form method="post" class="" autocomplete="off" id="adminform" action="{{route('profile.update',Auth::user()->id)}}">

                            {{csrf_field()}}{{method_field('PATCH')}}
                            <input type="hidden" class="form-control" id="text1" name="text1" value="">

                            <div class="tab-pane active" id="1">
                                <div class="form-tab-title">
                                    <h4>Company Information</h4>
                                </div>
                                <input type="hidden" name="admin_id" id="admin_id" class="form-control" value="{{Auth::user()->id}}">
                                <div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Company Name : <span class="sub_label">(Legal Name)</span></label>
                                    <div class="col-md-5">
                                        <input type="text" value="{{Auth::user()->company_name}}" class="form-control" name="company_name" placeholder="Company Name" >
                                        @if ($errors->has('company_name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('company_name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-tab {{ $errors->has('business_name') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Business Name : <span class="sub_label">(DBA)</span></label>
                                    <div class="col-md-5">
                                        <input type="text"  value="{{Auth::user()->business_name}}" class="form-control" name="business_name" placeholder="Business Name" >
                                        @if ($errors->has('business_name'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('business_name') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-tab {{ $errors->has('company_address1') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Register. Address 1 :</label>
                                    <div class="col-md-5">
                                        <textarea class="form-control" name="company_address1" rows="1" placeholder="Address 1"> {{Auth::user()->company_address1}} </textarea>
                                        @if ($errors->has('company_address1'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('company_address1') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Register. Address 2 :</label>
                                    <div class="col-md-5">
                                        <textarea class="form-control" name="company_address2" rows="1" placeholder="Address 2"> {{Auth::user()->company_address2}} </textarea>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">City / State / Zip :</label>
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <input type="text" value="{{Auth::user()->company_city}}" name="company_city" class="form-control" placeholder="City" >
                                                @if ($errors->has('company_city'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('company_city') }}</strong>
                                                </span>

                                                @endif
                                            </div>
                                            <div class="col-md-3">
                                                <div class="row">
                                                    <select id="company_state" name="company_state" class="form-control" placeholder="State">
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
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <input type="tel" value="{{Auth::user()->company_telphone}}" id="company_telphone" name="company_telphone" class="form-control" placeholder="(000)000-0000" >
                                                @if ($errors->has('company_telphone'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('company_telphone') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="col-md-3">
                                                <div class="row">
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
                                            </div>
                                            <div class="col-md-4">
                                                <input class="form-control fsc-input" @if(Auth::user()->company_tel_type=='Office') @else readonly="" @endif id="company_tel_ext" maxlength="5" name="company_tel_ext" value="{{ Auth::user()->company_tel_ext}}" placeholder="Ext" type="text">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Fax No. :</label>
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <input type="text" id="company_fax" value="{{Auth::user()->company_fax}}" name="company_fax" class="form-control" placeholder="(999) 999-9999" >
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Website :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="text" value="{{Auth::user()->company_website}}" name="company_website" class="form-control" placeholder="Website" >
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Email :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="text" value="{{Auth::user()->company_email}}" name="company_email" class="form-control" placeholder="Email" >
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
                                                <input type="checkbox" @if(!empty(Auth::user()->physical_1)) checked @endif class="" name="billingphical" onclick="FillPhical(this.form)">  <label>Same As Above Company Address</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Physical Address 1 :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="text" class="form-control" id="physical_1" name="physical_1" value="{{ Auth::user()->physical_1}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-tab">
                                    <label class="col-md-3">Physical Address 2 :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="text" class="form-control" id="physical_2" name="physical_2" value="{{ Auth::user()->physical_2}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">City / State / Zip :</label>
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <input name="physical_city" value="{{ Auth::user()->physical_city}}" type="text" id="physical_city" class="form-control">
                                            </div>

                                            <div class="col-md-3">
                                                <div class="row">
                                                    <select name="physical_state" id="physical_state" class="form-control fsc-input">
                                                        @if(empty(Auth::user()->physical_state))
                                                        <option value="">State</option>
                                                        @else
                                                        <option value="{{ Auth::user()->physical_state}}">{{ Auth::user()->physical_state}}</option>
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
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <input name="physical_zip" value="{{ Auth::user()->physical_zip}}" type="text" id="physical_zip" class="form-control">

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="control-label col-md-3">County :</label>

                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <select name="physical_county" id="physical_county" class="form-control fsc-input">
                                                    @foreach($taxstate as $v)
                                                    <option value="{{$v->county}}"  @if($v->county==Auth::user()->physical_county) selected @endif>{{$v->county}}</option>
                                                    @endforeach

                                                </select>

                                            </div>										
                                            <div class="col-md-3">	
                                                <div class="row">
                                                    <input name="physical_county_no" value="{{ Auth::user()->physical_county_no}}" type="text" id="physical_county_no" class="form-control" readonly="">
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

                                <div class="form-tab">
                                    <label class="col-md-3">Name :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-2">

                                                <select name="mr" id="mr" class="form-control" placeholder="Mr." style="width: 146%;">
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
                                                <div class="row">
                                                    <input type="text" value="{{Auth::user()->mid_name}}" name="mid_name" class="form-control" maxlength="1" placeholder="M" >
                                                </div>
                                            </div>
                                            <div class="col-md-4">

                                                <input type="text" value="{{Auth::user()->last_name}}" name="last_name" class="form-control" placeholder="Last Name" >

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Address 1 :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <textarea class="form-control" name="address" rows="1" placeholder="Address 1"> {{Auth::user()->address}} </textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Address 2 :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <textarea class="form-control" name="address2" rows="1" placeholder="Address 2"> {{Auth::user()->address2}} </textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">City / State / Zip :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <input type="text" value="{{Auth::user()->city}}" name="city" class="form-control"  placeholder="City">
                                            </div>
                                            <div class="col-md-3">
                                                <div class="row">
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
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" name="zip" id="zip" value="{{Auth::user()->zip}}" class="form-control"  placeholder="Zip" >
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Telephone No. 1 :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <input type="text" name="telephone" 
                                                       value="{{Auth::user()->telephone}}" id="telephone" class="form-control" placeholder="Telephone No" >
                                            </div>
                                            <div class="col-md-3">
                                                <div class="row">
                                                    <select id="telephone_type" name="telephone_type" class="form-control" placeholder="">
                                                        <option value="Office" @if(Auth::user()->telephone_type=='Office') selected @endif>Office</option>
                                                        <option value="Mobile" @if(Auth::user()->telephone_type=='Mobile') selected @endif>Mobile</option>
                                                        <option value="Resident" @if(Auth::user()->telephone_type=='Resident') selected @endif>Resident</option>
                                                        <option value="Other" @if(Auth::user()->telephone_type=='Other') selected @endif>Other</option>
                                                    </select>
                                                    @if ($errors->has('telephone_type'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone_type') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <input class="form-control fsc-input" @if(Auth::user()->telephone_type=='Office') @else readonly="" @endif id="telephone_ext" maxlength="5" name="telephone_ext" value="{{ Auth::user()->telephone_ext}}" placeholder="Ext" type="text">
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-tab">
                                    <label class="col-md-3">Telephone No. 2 :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-5">

                                                <input type="text" name="telephone2" 
                                                       value="{{Auth::user()->telephone2}}" id="telephone2" class="form-control" placeholder="Telephone No" >
                                            </div>

                                            <div class="col-md-3">
                                                <div class="row">
                                                    <select id="telephone2_type" name="telephone2_type" class="form-control" placeholder="">
                                                        <option value="Office" @if(Auth::user()->telephone2_type=='Office') selected @endif>Office</option>
                                                        <option value="Mobile" @if(Auth::user()->telephone2_type=='Mobile') selected @endif>Mobile</option>
                                                        <option value="Resident" @if(Auth::user()->telephone2_type=='Resident') selected @endif>Resident</option>
                                                        <option value="Other" @if(Auth::user()->telephone2_type=='Other') selected @endif>Other</option>
                                                    </select>
                                                    @if ($errors->has('telephone2_type'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone2_type') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <input class="form-control" @if(Auth::user()->telephone2_type=='Office') @else readonly="" @endif id="telephone2_ext" maxlength="5" name="telephone2_ext" value="{{ Auth::user()->telephone2_ext}}" placeholder="Ext" type="text">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <div class="col-md-3"></div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <input type="checkbox" @if(!empty(Auth::user()->fax)) checked @endif class="" name="billingfax" onclick="FillFax(this.form)">  <label>Same As Company Fax</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Fax No. :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <input type="text" name="fax" id="fax" value="{{Auth::user()->fax}}" class="form-control"  placeholder="Fax Number">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Email :</label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12">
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
                                    <div class="col-md-5">
                                        <input type="text" name="username" value="{{Auth::user()->email}}" class="form-control" placeholder="User Name" >
                                    </div>
                                </div>

                                <div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Old Password :</label>
                                    <div class="col-md-5">
                                        <input type="password" name="password" value="{{Auth::user()->newpassword}}" readonly class="form-control">
                                        <input type="hidden" class="form-control" id="flag" value="@if(empty(Auth::user()->flag)) 1 @else {{Auth::user()->flag+1}} @endif" name="flag">	
                                        @if ($errors->has('password'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">New Password :</label>
                                    <div class="col-md-5">
                                        <input type="password" name="newpassword" id="newpassword" value="" class="form-control" autocomplete="new-password">
                                        <div id="messages"></div>
                                        <div class="pwstrength_viewport_progress"></div>
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Confirm  Password :</label>
                                    <div class="col-md-5">
                                        <input type="password" name="cpassword" id="cpassword" class="form-control">
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Reset Days :</label>
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <select name="resetdays" onchange="addday(this)" id="resetdays" class="form-control" placeholder="State">
                                                    <option value="">Reset Days</option>
                                                    <option value="30" @if(Auth::user()->resetdays=='30') selected @endif>30</option>
                                                    <option value="90" @if(Auth::user()->resetdays=='90') selected @endif>90</option>
                                                    <option value="120" @if(Auth::user()->resetdays=='120') selected @endif>120</option>
                                                </select>
                                            </div>
                                            <label class="col-md-3">Reset Date :</label>
                                            <div class="col-md-5">
                                                <input type="text" name="reset_date" id="reset_date" value="{{Auth::user()->reset_date}}" class="form-control reset_date" readonly="">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab-title">
                                    <h4>Security Information</h4>
                                </div>
                                <div class="form-group  ">
                                    <div class="control-label col-md-3">&nbsp;</div>
                                    <div class="col-md-7">
                                        <input type="checkbox" id="myCheck" onclick="myFunction()" name="myCheck"> <label class="fsc-form-label" for="myCheck"> Security Question </label>
                                    </div>
                                </div>
                                <div class="questionbox" id="questionbox" style="display:none;">
                                    <div class="form-tab">
                                        <label class="col-md-3">Security Q-1 :</label>
                                        <div class="col-md-5">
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
                                        <div class="col-md-5">
                                            <input type="password" id="answer1" name="ans1" value="{{Auth::user()->ans1}}" class="form-control" placeholder="" >
                                        </div>
                                        <div class="col-md-2">
                                            <input type="checkbox" id="ans1" onclick="myFunctionone1()"> <label class="fsc-form-label" for="ans1">Show answer </label>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Security Q-2 :</label>
                                        <div class="col-md-5">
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
                                        <div class="col-md-5">
                                            <input  type="password" id="answer2" name="ans2" value="{{Auth::user()->ans2}}" class="form-control" placeholder="" >
                                        </div>
                                        <div class="col-md-2">
                                            <input type="checkbox" id="anstwo" onclick="myFunctionone2()"> <label class="fsc-form-label" for="anstwo">Show answer </label>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Security Q-3 :</label>
                                        <div class="col-md-5">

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
                                        <div class="col-md-5">
                                            <input  type="password" id="answer3" name="ans3" value="{{Auth::user()->ans3}}" class="form-control" placeholder="" >
                                        </div>
                                        <div class="col-md-2">
                                            <input type="checkbox" id="ansthree" onclick="myFunctionone3()"> <label class="fsc-form-label" for="ansthree">Show answer </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane" id="4">
                                <div class="form-tab-title">
                                    <h4>Formation Information</h4>
                                </div>
                                <div class="form-tab">
                                    <label class="col-md-3">Type of Entity :</label>
                                    <div class="col-md-6">
                                        <select type="text" class="form-control" name="typeofcorp" id="typeofcorp" placeholder="Enter Your Company Name" data-bv-field="typeofcorp">
                                            <option value="">---Select---</option>
                                            <option value="C Corporation" @if(Auth::user()->typeofcorp=='C Corporation') selected @endif>C Corporation</option>
                                            <option value="S Corporation" @if(Auth::user()->typeofcorp=='S Corporation') selected @endif>S Corporation</option>
                                            <option value="Double Member LLC" @if(Auth::user()->typeofcorp=='Double Member LLC') selected @endif>LLC Double Member</option>
                                            <option value="Single Member LLC" @if(Auth::user()->typeofcorp=='Single Member LLC') selected @endif>LLC Single Member</option>
                                        </select>				
                                    </div>
                                </div>



                                <div class="form-tab {{ $errors->has('state_of_formation') ? ' has-error' : '' }}">
                                    <label class="col-md-3">State of Formation :</label>
                                    <div class="col-md-2">
                                        <input name="state_of_formation" value="{{Auth::user()->state_of_formation}}" type="text" placeholder="" id="state_of_formation" class="form-control" readonly="" >


                                        @if ($errors->has('state_of_formation'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('state_of_formation') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <label class="col-md-2">Date of Formation :</label>
                                    <div class="col-md-2">
                                        <input name="state_of_formation" value="" type="text" placeholder="" id="formation" class="form-control" readonly="" >
                                    </div>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-3">Legal Name :</label>
                                    <div class="col-md-6">
                                        <input type="text" name="formation_legalname" value="{{Auth::user()->company_name}}" class="form-control" placeholder="Legal Name" readonly >
                                        <!--<input type="text" name="formation_legalname" value="{{Auth::user()->company_name}}" value="{{Auth::user()->formation_legalname}}" class="form-control" placeholder="Legal Name" >-->
                                    </div>
                                </div>

                                <div class="form-tab {{ $errors->has('contact_number') ? ' has-error' : '' }}">
                                    <label class="col-md-3">Control Number :</label>
                                    <div class="col-md-2">
                                        <input type="text" class="form-control" id="contact_number1" name="contact_number" maxlength="8" value="{{ Auth::user()->contact_number}}" style="text-transform: capitalize;" placeholder="Control Number">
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
                                    <label class="col-md-3" style="
    padding: 10px 0 !important;
">Secretary of State :</label>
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
                                            <div class="col-md-5">
                                                <input type="text" name="agent_fname" id="agent_fname" value="{{Auth::user()->agent_fname}}" class="form-control" placeholder="" >
                                            </div>
                                            <div class="col-md-2">
                                                <div class="row">
                                                    <input type="text" name="agent_mname" id="agent_mname" value="{{Auth::user()->agent_mname}}" maxlength="1" class="form-control" placeholder="" >
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <input type="text" name="agent_lname" id="agent_lname" value="{{Auth::user()->agent_lname}}" class="form-control" placeholder="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-tab">
                                    <label class="control-label col-md-3">Renewal Date :</label>
                                    <div class="col-md-2">
                                        <input name="agent_expiredate" value="{{date('M d-Y', strtotime($upload1->expired_date))}}" readonly type="text" id="agent_expiredate" placeholder="Renewal Date" class="textonly form-control">

                                    </div>
                                    <div class="">
                                        <div class="col-md-2">
                                            <a style="display:block;" href="{{$upload1->website_link}}" target="_blank" class="btn_new btn-renew">Renew Link</a>
                                        </div>
                                        <div class="col-md-2">

                                            <a style="display:block;" href="#" data-toggle="modal" data-target="#renewnow" class="btn_new btn-renew">Renew</a>
                                        </div>
                                        <div class="col-md-2">
                                            <a style="display:block;" href="#" data-toggle="modal" data-target="#renewnow1"  class="btn_new btn-renew">History</a>
                                        </div>
                                    </div>

                                </div>

                                <div class="form-tab-title">
                                    <h4>Shareholder Information</h4>
                                </div>

                                <div class="form-tab">
                                    <div class="col-md-12">
                                        <input type="checkbox" @if(empty($agent)) @else checked @endif class="" name="billingtoo" onclick="FillBilling(this.form)">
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

                                @foreach($admin_shareholder as $ak)
                                @if($ak->agent_fname1==NULL)
                                @else 
                                <style>.input_fields_wrap{
                                        display:none
                                    }</style>
                                <div class="share_tabs" id="input_fields_wrap_2">                                 
                                    <div class="share_tab share_firstn {{ $errors->has('agent_fname1') ? ' has-error' : '' }}">
                                        <input name="agent_fname1[]" value="{{ $ak->agent_fname1}}" type="text" id="agent_fname1" placeholder="First name" class="textonly form-control" />
                                        @if ($errors->has('agent_fname1'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('agent_fname1') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="share_tab share_m {{ $errors->has('agent_mname1') ? ' has-error' : '' }}">
                                        <input name="agent_mname1[]" maxlength="1" value="{{ $ak->agent_mname1}}" type="text" placeholder="M" id="agent_mname1" class="textonly form-control" />
                                        @if ($errors->has('agent_mname1'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('agent_mname1') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="share_tab share_lastn {{ $errors->has('agent_lname1') ? ' has-error' : '' }}">
                                        <input name="agent_lname1[]" value="{{ $ak->agent_lname1}}" type="text" placeholder="Last Name" id="agent_lname1" class="textonly form-control" />
                                        @if ($errors->has('agent_lname1'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('agent_lname1') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="share_tab share_position {{ $errors->has('agent_position') ? ' has-error' : '' }}">

                                        <select name="agent_position[]" id="agent_position11" class="form-control agent_position" >
                                            <option value="">Position</option>
                                            <option @if($ak->agent_position=='Agent')  Selected hidden  @else  @if(empty($agent->id)) @else  hidden @endif @endif value="Agent">Agent</option>
                                            <option @if($ak->agent_position=='Agent')  disabled  @else @if($ak->agent_position=='Sec') disabled @ednif @endif @endif @if($ak->agent_position=='CEO')  selected hidden  @else @if(empty($ceo->id))   @else  hidden @endif  @endif  value="CEO">CEO</option>
                                            <option @if($ak->agent_position=='Agent')  disabled  @else @if($ak->agent_position=='Sec') disabled @ednif @endif @endif @if($ak->agent_position=='CFO')  Selected hidden  @else @if(empty($cfo->id))  @else  hidden  @endif @endif value="CFO">CFO</option>
                                            <option  @if($ak->agent_position=='Agent')  disabled  @else @if($ak->agent_position=='Sec') disabled @ednif @endif @endif @if($ak->agent_position=='Secretary') Selected hidden @else  @if(empty($sece->id))  @else  hidden  @endif  @endif  value="Secretary" >Secretary</option>
                                            <option @if(($ak->agent_position=='Secretary' && $ak->agent_position=='CEO' && $ak->agent_position=='CFO')) hidden  @endif  @if($ak->agent_position=='Sec') Selected  hidden  @else @if(empty($sec->id))  @else  hidden  @endif @endif value="Sec">CEO / CFO / Sec.</option>
                                        </select>
                                        @if ($errors->has('agent_position'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('agent_position') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="share_tab share_persentage {{ $errors->has('agent_per') ? ' has-error' : '' }}">
                                        <input name="agent_per[]" value="{{$ak->agent_per}}" type="text" placeholder="" style="text-align:right;" maxlength="3" id="agent_per11" class="txtOnly  num form-control numeric1" /><div class="cc"></div>
                                        @if ($errors->has('agent_per'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('agent_per') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="share_tab share_date {{ $errors->has('effective_date') ? ' has-error' : '' }}">
                                        <input name="effective_date[]" value="{{$ak->effective_date}}" maxlength="10" type="text" placeholder="Effective Date" id="effective_date" class="form-control effective_date" />
                                        @if ($errors->has('effective_date'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('effective_date') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="share_add">
                                        <a href="#myModalk_{{$ak->id}}" role="button" class="btn btn-danger" title="Add field" data-toggle="modal"> Remove </a>
                                    </div><br><br>
                                    <div class="col-md-1 pull-right">


                                    </div>
                                </div>

                                <input name="conid[]" value="{{$ak->id}}" type="hidden" placeholder="Last Name" id="conid" class="textonly form-control" />

                                @endif
                                @endforeach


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
                                                    <option value="Agent" @if(empty($agent->agent_position)) @else disabled @endif>Agent</option>
                                                    <option value="CEO" @if(empty($sec->agent_position)) @else disabled @endif @if(empty($ceo->agent_position)) @else disabled @endif>CEO</option>
                                                    <option value="CFO" @if(empty($sec->agent_position)) @else disabled @endif @if(empty($cfo->agent_position)) @else disabled @endif>CFO</option>
                                                    <option value="Secretary" @if(empty($sec->agent_position))  @else disabled @endif @if(empty($sece->agent_position)) @else disabled @endif>Secretary</option>
                                                    <option  value="Sec" @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif @if(empty($sec->agent_position)) @else disabled @endif>CEO / CFO / Sec.</option>
                                                </select>
                                                @if ($errors->has('agent_position'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('agent_position') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                            <div class="share_tab share_persentage"  >
                                                <input class="form-control-insu txtOnly form-control numeric1 " name="agent_per[]" maxlength="3" style="text-align:center;" type="text" placeholder="" id="agent_per">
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
                                        <input type="text" name="total" id="total" class="form-control-insu total" style="text-align:right;" value="{{number_format($total,2)}}%" placeholder="" readonly>
                                    </div>

                                    <div class="share_add">
                                        <button class="btn btn-success addbtn" type="button" onclick="education_fields();"> Add </button>
                                    </div>
                                </div>



                            </div>

                            <div class="tab-pane" id="5">



                                <div class="form-tab-title">
                                    <h4>For Income-Tax Purpose &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; --- &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Select Type of Corporation :</h4>
                                </div>

                                <div class="form-tab">
                                    <label class="col-md-2" style="width: 109px;">Type of Entity: <!-- (IT Purpose) --> </label>
                                    <div class="col-md-2" style="width: 179px;margin-left: 10px;">
                                        <div class="row">
                                            <div class="">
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



                                    <label class="col-md-2">Type of Form :</label>
                                    <div class="col-md-2">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <select type="text" class="form-control" name="typeofcorp1" id="typeofcorp1" placeholder="Enter Your Company Name" onchange="showDiv(this)">
                                                    <option value="{{Auth::user()->typeofcorp1}}">{{Auth::user()->typeofcorp1}}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <label class="col-md-2">Effective Date :</label>
                                    <div class="col-md-2">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input name="typeofcorp_effect" value="{{Auth::user()->typeofcorp_effect}}" maxlength="10" type="text" placeholder="" id="typeofcorp_effect" class="form-control effective_date"  />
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
                                                    <input type="text" name="federal_id" id="federal_id" value="{{Auth::user()->federal_id}}" class="form-control" placeholder="99-9999999" >			
                                                </div></div>

                                            <!--	<div class="federal_tab federal_form">
                                                            <label class="control-label">Type of form :</label>
                                                                    <select type="text" class="form-control" name="typeofcorp1" id="typeofcorp1" placeholder="Enter Your Company Name" onchange="showDiv(this)">
                                                                            <option value="{{Auth::user()->typeofcorp1}}">{{Auth::user()->typeofcorp1}}</option>
                                                                    </select>
                                                    </div>
                                                                                                                                    
                                                    <div class="federal_tab federal_effective">
                                                            <label class="control-label">Effective Date :</label>
                                                            <input name="typeofcorp_effect" value="{{Auth::user()->typeofcorp_effect}}" maxlength="10" type="text" placeholder="" id="typeofcorp_effect" class="form-control effective_date"  />
                                                    </div> 
                                            -->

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
                                                    <input name="authority" value="{{ Auth::user()->authority}}" type="text" placeholder="State Taxpayer ID" id="authority" class="form-control col-md-12" />
                                                    @if ($errors->has('authority'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('authority') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <!-- <div class="col-md-3">
                                                                                                 <label class="">Type of Form To File:</label>
                                                                                                  <input name="type_form1" value="{{$taxfederal1->form1}}" type="text" placeholder="" id="type_form1" class="form-control" readonly="">
                                             </div>-->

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

                            <div class="tab-pane" id="6">

                                <div class="form-tab-title">
                                    <h4>Business License</h4>
                                </div>

                                <div class="federal_tabs_main">
                                    <div class="federal_tabs {{ $errors->has('business_license_jurisdiction') ? ' has-error' : '' }}">
                                        <div class="federal_tab federal_bl_juris">
                                            <label class="control-label" style="font-size:15px;">Business License Jurisdiction :</label>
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

                                        <div class="federal_tab federal_bl_city">
                                            <label id="city-change" class="control-label" style="display:none;">City :</label> 
                                            <label id="county-change" class="control-label">County :</label>
                                            @if(Auth::user()->business_license_jurisdiction=='County')

                                            <select type="text" class="form-control" id="business_license2" name="business_license2">
                                                <option value="">Select</option>
                                                <option value="{{ Auth::user()->business_license2}}" @if(Auth::user()->business_license2) selected @endif>{{ Auth::user()->business_license2}}</option>
                                                @foreach($taxstate as $v)
                                                <option value="{{$v->county}}"  @if($v->county==Auth::user()->physical_county) selected @endif>{{$v->county}}</option>
                                                @endforeach

                                            </select>
                                            @else

                                            <select type="text" class="form-control" id="business_license2" name="business_license2" @if(Auth::user()->business_license_jurisdiction=='City') style="display:none;" @endif>
                                                <option value="">Select</option>

                                                @foreach($taxstate as $v)
                                                <option value="{{$v->county}}"  @if($v->county==Auth::user()->physical_county) selected @endif>{{$v->county}}</option>
                                                @endforeach

                                            </select>
                                            @endif

                                            @if(Auth::user()->business_license_jurisdiction=='City')
                                            <input type="text" class="form-control" id="business_license3" name="business_license2" value="{{Auth::user()->business_license2}}">
                                            @else
                                            <input type="text" class="form-control" @if(Auth::user()->business_license_jurisdiction=='County') style="display:none;" @endif id="business_license3" name="business_license2" value="">
                                            @endif
                                        </div>

                                        <div class="federal_tab federal_bl_city">
                                            <label id="city-change1" class="control-label" style="display:none;">City # :</label> 
                                            <label id="county-change1" class="control-label">County # :</label>
                                            <input name="business_license1" placeholder="" value="{{ Auth::user()->business_license1}}" type="text" id="business_license1" class="form-control" />
                                            @if ($errors->has('business_license1'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('business_license1') }}</strong>
                                            </span>
                                            @endif
                                        </div>

                                        <div class="federal_tab federal_bl_lic">
                                            <label id="county-change1" class="control-label">License # :</label>
                                            <input name="business_license3" placeholder="" value="{{ Auth::user()->business_license3}}" type="text" id="business_license1" class="form-control" />
                                            @if ($errors->has('business_license3'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('business_license3') }}</strong>
                                            </span>
                                            @endif
                                        </div>

                                        <div class="federal_tab federal_bl_expire">
                                            <label class="control-label">Expire Date :</label>
                                            <input type="text" class="form-control" id="due_date2" name="due_date2" value="{{ Auth::user()->due_date2}}">
                                        </div>
                                    </div>

                                    <div class="federal_tabs">
                                        <div class="federal_tab federal_bl_juris"></div>


                                        <div class="federal_tab federal_bl_lic">
                                            <a style="display:block;" data-toggle="modal" num="{{ Auth::user()->id}}" class="btn btn-view-license openBtn Pro-btn btn-yellow">View License</a>
                                            <!--<a href="javascript:void(0);" class="btn btn-success Pro-btn">Renew Now</a>-->
                                        </div>
                                        <div class="federal_tab federal_bl_expire">
                                            @foreach($upload as $up)
                                            @if($up->upload_name==Auth::user()->id)
                                            <style>.hide2{
                                                    display:none
                                                }</style>
                                            <a style="display:block;" href="{{$up->website_link}}" Target="_Blank" class="btn btn-renew Pro-btn">Renew Link</a>
                                            @endif
                                            @endforeach
                                            <a  href="{{$up->website_link}}" Target="_Blank" class="btn hide2 btn-renew Pro-btn">Renew Link</a>
                                            <!--<a href="javascript:void(0);" class="btn btn-success Pro-btn">View License</a>-->
                                        </div>
                                        <div class="federal_tab federal_bl_lic">
                                            <a  href="{{$up->website_link}}" Target="_Blank" class="btn hide2 btn-renew Pro-btn">Renew</a>
                                            <!--<a href="javascript:void(0);" class="btn btn-success Pro-btn">Renew Now</a>-->
                                        </div>
                                        <div class="federal_tab federal_bl_expire">
                                            @foreach($upload as $up)
                                            @if($up->upload_name==Auth::user()->id)
                                            <style>.hide2{
                                                    display:none
                                                }</style>
                                            <a style="display:block;" href="{{$up->website_link}}" Target="_Blank" class="btn btn-renew Pro-btn">Renew</a>
                                            @endif
                                            @endforeach
                                            <a  href="{{$up->website_link}}" Target="_Blank" class="btn hide2 btn-renew Pro-btn">History</a>
                                            <!--<a href="javascript:void(0);" class="btn btn-success Pro-btn">View License</a>-->
                                        </div>

                                    </div>
                                </div>


                                <div class="form-tab-title">
                                    <h4>Insurance License Information </h4>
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

                                            <?php
                                            $arrs = array();
                                            foreach ($admin_professional as $per) {
                                                $arrs[] = $per->profession;
                                            }
                                            ?>

                                            <select type="text" class="form-control-insu" id="" name="profession[]">
                                                <option value="">Select</option>
                                                <option value="Life" <?php if (in_array('Life', $arrs)) { ?>disabled="disabled" <?php } ?>>Life</option>
                                                <option value="Health" <?php if (in_array('Health', $arrs)) { ?>disabled="disabled" <?php } ?>>Health</option>
                                                <option value="Life & Health" <?php if (in_array('Life & Health', $arrs)) { ?>disabled="disabled" <?php } ?>>Life & Health</option>
                                                <option value="Property & Casualty" <?php if (in_array('Property & Casualty', $arrs)) { ?>disabled="disabled" <?php } ?>>Property & Casualty</option>
                                            </select>
                                        </div>

                                        <div class="profess_tab profess_type_license">
                                            <label>Type of License :</label>
                                            <select type="text" name="profession_license_type[]" id="" class="form-control-insu">
                                                <option value="">Select</option>
                                                <option value="Agent">Agent</option>
                                                <option value="Broker">Broker</option>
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



                                        <div class="profess_view_license">
                                            <label> &nbsp;</label>
                                            <a style="" num="{{ Auth::user()->pro_id}}" class="btn btn-view-license">View License</a>
                                        </div>

                                        <div class="profess_renew">
                                            <label> &nbsp;</label>
                                            <a style="" href="javascript:void(0);" class="btn btn-renew Pro-btn">Renew Link</a>
                                        </div>
                                        <div class="profess_renew">
                                            <label> &nbsp;</label>
                                            <a style="" href="javascript:void(0);" class="btn btn-renew Pro-btn">Renew</a>
                                        </div>
                                        <div class="profess_renew">
                                            <label> &nbsp;</label>
                                            <a style="" href="javascript:void(0);" class="btn btn-renew Pro-btn">History</a>
                                        </div>
                                    </div>



                                    <?php
                                    $aa = count($admin_professional);
                                    ?>
                                    @foreach($admin_professional as $ak1)
                                    @if($ak1->profession==NULL)
                                    @else 

                                    <div class="profess_tabs">
                                        <div class="profess_tab profess_state">
                                            <label class="control-label">State : </label>
                                            <select name="profession_state[]" id="profession_state" class="form-control fsc-input" style="padding: 0px !important;">@if(empty($ak1->profession_state)) @else <option value="{{$ak1->profession_state}}">{{$ak1->profession_state}}</option> @endif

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
                                            <label class="control-label">Profession :</label>

                                            <?php
                                            $arrs = array();
                                            foreach ($admin_professional as $per) {
                                                $arrs[] = $per->profession;
                                            }
                                            ?>

                                            <select type="text" class="form-control" id="" name="profession[]">
                                                <option value="">Select</option>
                                                <option value="Life" @if($ak1->profession=='Life') selected @endif <?php if (in_array('Life', $arrs)) { ?>disabled="disabled" <?php } ?>>Life</option>
                                                <option value="Health" @if($ak1->profession=='Health') selected @endif <?php if (in_array('Health', $arrs)) { ?>disabled="disabled" <?php } ?>>Health</option>
                                                <option value="Life & Health" @if($ak1->profession=='Life & Health') selected @endif <?php if (in_array('Life & Health', $arrs)) { ?>disabled="disabled" <?php } ?>>Life & Health</option>
                                                <option value="Property & Casualty" @if($ak1->profession=='Property & Casualty') selected @endif <?php if (in_array('Property & Casualty', $arrs)) { ?>disabled="disabled" <?php } ?>>Property & Casualty</option>
                                            </select>
                                        </div>

                                        <div class="profess_tab profess_type_license">
                                            <label class="control-label">Type of License :</label>
                                            <select type="text" class="form-control" id="" name="profession_license_type[]">
                                                <option value="">Select</option>
                                                <option value="Agent" @if($ak1->profession_license_type=='Agent') selected @endif>Agent</option>
                                                <option value="Broker" @if($ak1->profession_license_type=='Broker') selected @endif>Broker</option>
                                                <!--<option value="Company Name" @if($ak1->profession_license_type=='Company Name') selected @endif>Company Name</option>-->
                                            </select>
                                        </div>

                                        <div class="profess_tab profess_license">
                                            <label class="control-label">License # :</label>
                                            <input name="profession_license[]" placeholder="License" value="{{$ak1->profession_license}}" type="text" id="profession_license" class="form-control">
                                        </div> 

                                        <div class="profess_tab profess_due_date">
                                            <label class="control-label">Due Date :</label>
                                            <input name="profession_epr_date[]" placeholder="Effective Date" value="{{$ak1->profession_epr_date}}" type="text" id="profession_epr_date" class="form-control effective_date1">
                                        </div>

                                        <div class="profess_remove">
                                            <a href="#myModalm99_{{$ak1->id}}" role="button" class="btn-danger btn_new btn-pop-delete" title="Add field" data-toggle="modal"><i class="fa fa-minus" aria-hidden="true"></i></a>
                                        </div>   

                                        <div class="profess_tab profess_notes">
                                            <label class="control-label">Note :</label>
                                            <input name="profession_note[]" placeholder="Note" value="{{$ak1->profession_note}}" type="text" id="profession_note" class="form-control">
                                            <input name="profession_id[]" placeholder="Expire Date" value="{{$ak1->id}}" type="hidden" id="" class="form-control" style=margin-top:0px;"">
                                        </div>


                                        <div class="profess_view_license"><label> &nbsp;</label>
                                            <a style="" data-toggle="modal" num="{{$ak1->profession.'-'.$ak1->profession_state.'-'.$ak1->profession_license}}" class="btn btn-view-license openBtn Pro-btn">View License</a>
                                        </div>
                                        <div class="profess_renew">   <label> &nbsp;</label>
                                            @foreach($upload as $up)
                                            @if($up->upload_name==$ak1->pro_id)
                                            <a style="" href="{{$up->website_link}}" Target="_Blank" class="btn btn-renew Pro-btn">Renew Link</a>
                                            <style>.hide1{ display:none}</style>
                                            @else

                                            @endif
                                            @endforeach
                                            <a style="" href="#" Target="_Blank" class="btn btn-renew hide1 Pro-btn">Renew Link</a>
                                        </div>  
                                        <div class="profess_renew">
                                            <label> &nbsp;</label>
                                            <a style="" href="javascript:void(0);" class="btn btn-renew Pro-btn">Renew</a>
                                        </div>
                                        <div class="profess_renew">
                                            <label> &nbsp;</label>
                                            <a style="" href="javascript:void(0);" class="btn btn-renew Pro-btn">History</a>
                                        </div>

                                    </div>

                                    @endif
                                    @endforeach
                                </div>

                            </div>


                            <div class="tab-pane" id="8">
                                <div class="responsibility-8">                    
                                    <div id="responsibility">
                                        <div class="tabbable-custom nav-justified">
                                            <!-- Start Tab -->
                                            <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                <li class="active"> <a href="#note" data-toggle="tab" class="tab_click" aria-expanded="true"> Note </a> </li>
                                                <li> <a href="#tech_company_information" data-toggle="tab" class="tab_click" aria-expanded="true"> Tech Company Information </a> </li>
                                                <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->
                                                <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>--> 
                                            </ul>
                                            <!-- End Tab -->
                                            <div class="tab-content">
                                                <!-- Start Company Info Tab -->
                                                <div class="tab-pane active" id="note">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="Branch" style="text-align:left; padding-left:15px;">
                                                            <h1 class="text-center">Note <a class="btn btn-primary note" style="padding: 0px 15px !important;" data-toggle="modal" data-target="#adminNote">Add </a></h1>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <?php
                                                        $l = 1;
                                                        $notecon = count($admin_notes);
                                                        ?>
                                                       
                                                        <span class="recordNoteUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>

                                                    </div>
                                                    <div id="addNoteTable">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th style="padding:5px !important;" width="4%">No</th>
                                                                    <th width="5%">Date</th>
                                                                    <th width="17%">Subject</th>
                                                                    <th width="27%">Notes</th>
                                                                    <th style="width:5%;" class="noExport">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($admin_notes as $notes)
                                                                <tr>
                                                                    <td style="padding:5px !important;text-align:center;">{{$loop->index+1}}</td>
                                                                    <td style="text-align:center;">{{date('m/d/Y',strtotime($notes->created_at))}}</td>
                                                                    <td>{{$notes->subject}}</td>
                                                                    <td>{{$notes->notes}}</td>
                                                                    <td style="text-align:center;">
                                                                        <a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getAdminNotesheet({{$notes->id}})" data-id="{{$notes->id}}"><i class="fa fa-edit"></i></a>
                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                            {event.preventDefault(); document.getElementById('delete-id-{{$notes->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deleteAdminNotesheet',$notes->id)}}"><i class="fa fa-trash"></i></a>
                                                                        <form action="{{ route('deleteAdminNotesheet',$notes->id) }}" method="post" style="display:none" id="delete-id-{{$notes->id}}">
                                                                            {{csrf_field()}} {{method_field('POST')}}
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="tab-pane" id="tech_company_information">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="Branch" style="text-align:left; padding-left:15px;">
                                                            <h1 class="text-center">Tech Company Information</h1>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Company Name :</label>
                                                            <div class="col-md-7">
                                                                <input class="form-control" name="tech_company_name" placeholder="Company Name" value="VARR Tech LLC" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Business Name : </label>
                                                            <div class="col-md-5">
                                                                <input type="text"   value="Vimbo" readonly class="form-control" name="tech_business_name" placeholder="Business Name" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Reg.Address1 : </label>
                                                            <div class="col-md-7">
                                                                <textarea class="form-control" rows="1" id="address1" name="tech_address1" placeholder="Address 1" readonly>4550 Jimmy Carter Blvd.</textarea>                                                            </div>
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Reg.Address 2 : </label>
                                                            <div class="col-md-7">
                                                                <textarea class="form-control" rows="1" id="address2" name="tech_address2" placeholder="Address 2" readonly> </textarea>
                                                            </div> 
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">City / State / Zip : </label>
                                                            <div class="col-md-7">
                                                                <div class="row"> 
                                                                    <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                                        <input type="text" name="tech_city" id="city" class="form-control" value="Norcross" readonly placeholder="City" readonly>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select id="state" name="tech_state" class="form-control" disabled>
                                                                            <option value="GA" selected="">GA</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-md-4 {{ $errors->has('zip') ? ' has-error' : '' }}">
                                                                        <input type="text" id="zip" name='tech_zip' class="form-control" placeholder="Zip"  value="30093" readonly >
                                                                    </div>
                                                                </div>
                                                            </div> 
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Telephone 1 : </label>
                                                            <div class="col-md-7">
                                                                <div class="row">
                                                                    <div class="col-md-4">

                                                                        <input type="tel" class="form-control fsc-input"  id="telephone1"  name="telephone1" value="(770) 869-2531" readonly>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select name="tech_telephone_type1" id="telephone_type1" class="form-control" placeholder="" disabled>
                                                                            <option value='Mobile'>Mobile</option>
                                                                            <option value='Home'>Home</option>
                                                                            <option value='Work'>Work</option>
                                                                            <option value='Office' selected>Office</option>
                                                                            <option value='Other'>Other</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control" id="ext1" readOnly value=""  name='tech_ext1' placeholder="Extension" readonly>
                                                                    </div>
                                                                </div>
                                                            </div> 
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Fax :</label>
                                                            <div class="col-md-7">
                                                                <div class="row">
                                                                    <div class="col-md-4">

                                                                        <input type="tel" class="form-control fsc-input"  id="tech_fax"  name="tech_fax" value="(770) 414-5351" readonly>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Website :</label>
                                                            <div class="col-md-7">
                                                                <div class="row">
                                                                    <div class="col-md-8">
                                                                        <input type="text" class="form-control" id="website" name="tech_website"  placeholder="Website"  value="www.vimbo.com" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Email :</label>
                                                            <div class="col-md-7">
                                                                <div class="row">
                                                                    <div class="col-md-8">
                                                                        <input type="text" class="form-control" id="tech_email" value="info@vimbo.com" name="tech_email" placeholder="Email" readonly>
                                                                        <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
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

                            </div>

                            <div class="tab-pane" id="7">
                                
                                <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                    <li class="active"> <a href="#banking_information" data-toggle="tab" style="font-size:18px;" class="tab_click" aria-expanded="true"> Banking Information </a> </li>
                                    <li> <a href="#credit_card_information" data-toggle="tab" class="tab_click" style="font-size:18px;" aria-expanded="true"> Credit Card Information </a> </li>
                                    <li> <a href="#loan_information" data-toggle="tab" class="tab_click" style="font-size:18px;" aria-expanded="true"> Loan Information </a> </li>
                                </ul>
                                
                                <div class="tab-content">
                                                <!-- Start Company Info Tab -->
                                                <div class="tab-pane active" id="banking_information">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="Branch" style="text-align:left; padding-left:15px;">
                                                            <h1 class="text-center">Banking Information <a class="btn btn-primary note" style="padding: 0px 15px !important;" data-toggle="modal" data-target="#adminBanking">Add </a></h1>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        
                                                        <span class="recordBankingUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                    </div>
                                                    <div id="addBankingTable">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Bank Name</th>
                                                                    <th>Account Nick Name</th>
                                                                    <th>Last4 Digit of  A/c #</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($bankdata as $bankdetail)
                                                                <tr>
                                                                    <td>{{$loop->index+1}}</td>
                                                                    <td>{{$bankdetail->bank_name}}</td>
                                                                    <td>{{$bankdetail->nick_name}}</td>
                                                                    <td>{{$bankdetail->fourdigit}}</td>
                                                                    <td>{{$bankdetail->bankstatus}}</td>
                                                                    <td>
                                                                        <a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getAdminBanking({{$bankdetail->id}})" data-id="{{$bankdetail->id}}"><i class="fa fa-edit"></i></a>
                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                            {event.preventDefault(); document.getElementById('delete-id-{{$bankdetail->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deleteAdminBanking',$bankdetail->id)}}"><i class="fa fa-trash"></i></a>
                                                                        <form action="{{ route('deleteAdminBanking',$bankdetail->id) }}" method="post" style="display:none" id="delete-id-{{$bankdetail->id}}">
                                                                            {{csrf_field()}} {{method_field('POST')}}
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="tab-pane" id="credit_card_information">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="Branch" style="text-align:left; padding-left:15px;">
                                                            <h1 class="text-center">Credit Card Information <a class="btn btn-primary note" style="padding: 0px 15px !important;" data-toggle="modal" data-target="#adminCreditCard">Add </a></h1>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        
                                                        <span class="recordCardUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                    </div>
                                                    <div id="addCreditCardTable">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Type of CC</th>
                                                                    <th>CC Issuer Name</th>
                                                                    <th>Last 4 Digit of  A/c #</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($carddata as $cardetail)
                                                                <tr>
                                                                    <td>{{$loop->index+1}}</td>
                                                                    <td>{{$cardetail->card_bank_name}}</td>
                                                                    <td>{{$cardetail->card_nick_name}}</td>
                                                                    <td>{{$cardetail->card_fourdigit}}</td>
                                                                    <td>{{$cardetail->card_bankstatus}}</td>
                                                                    <td>
                                                                        <a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getAdminCreditCard({{$cardetail->id}})" data-id="{{$cardetail->id}}"><i class="fa fa-edit"></i></a>
                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                            {event.preventDefault(); document.getElementById('delete-id-{{$cardetail->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deleteAdminCreditCard',$cardetail->id)}}"><i class="fa fa-trash"></i></a>
                                                                        <form action="{{ route('deleteAdminCreditCard',$cardetail->id) }}" method="post" style="display:none" id="delete-id-{{$cardetail->id}}">
                                                                            {{csrf_field()}} {{method_field('POST')}}
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                
                                                <div class="tab-pane" id="loan_information">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="Branch" style="text-align:left; padding-left:15px;">
                                                            <h1 class="text-center">Loan Information<a class="btn btn-primary note" style="padding: 0px 15px !important;" data-toggle="modal" data-target="#adminLoan">Add </a></h1>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        
                                                        <span class="recordLoanUpdate" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                    </div>
                                                    <div id="addLoanTable">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Type of Loan/Note</th>
                                                                    <th>Issuer By</th>
                                                                    <th>Last4 Digit of  A/c #</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($loandata as $loandetail)
                                                                <tr>
                                                                    <td>{{$loop->index+1}}</td>
                                                                    <td>{{$loandetail->types_of_loan}}</td>
                                                                    <td>{{$loandetail->loan_nick_name}}</td>
                                                                    <td>{{$loandetail->loan_fourdigit}}</td>
                                                                    <td>{{$loandetail->loan_status}}</td>
                                                                    <td>
                                                                        <a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getAdminLoan({{$loandetail->id}})" data-id="{{$loandetail->id}}"><i class="fa fa-edit"></i></a>
                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                            {event.preventDefault(); document.getElementById('delete-id-{{$loandetail->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deleteAdminLoan',$loandetail->id)}}"><i class="fa fa-trash"></i></a>
                                                                        <form action="{{ route('deleteAdminLoan',$loandetail->id) }}" method="post" style="display:none" id="delete-id-{{$loandetail->id}}">
                                                                            {{csrf_field()}} {{method_field('POST')}}
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                

                            </div>
                            
                            <div class="form-tab-button">
                                        <div class="col-md-7 col-md-offset-3">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <input type="button" class=" primary1 btn-primary1 btn_new_save" id="primary1" name="submit" value="Save">
                                                </div>
                                                <div class="col-md-3">
                                                    <a href="{{url('/Ganesh-Admin/profile')}}" class="btn btn-danger btn_new_cancel"> Cancel </a>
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
    <!-- END MAIN -->

</div>
    

    <!-- Note Modal Start-->
    <div id="adminNote" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Notes</h4>
                </div>
                <form action="" method="post">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:800px;">
                        <input name="noteid[]" value="0" type="hidden" placeholder="" id="noteid" class="form-control">
                        <div class="form-group">
                            <label>Subject :</label>
                            <div>
                                <input name="subject" value=""  type="text" placeholder="Subject" id="subject" class="form-control">
                            </div> 
                        </div>
                        <div class="form-group">
                            <label>Note :</label>
                            <div>
                                <input name="adminnotes" value=""  type="text" placeholder="Create Note" id="adminnotes" class="form-control">
                            </div> 
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-7 col-md-offset-3">
                                <div class="row" style="margin-left:-4px;">
                                    <div class="col-md-3">
                                        <input type="button" class="btn_new_save" id="primaryAdd" name="submit" value="Save">
                                    </div>
                                    <div class="col-md-3">
                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>		
    </div>
    
    <div id="editAdminNote" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Notes</h4>
                </div>
                <form action="" method="post">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:800px;">
                        <input name="editnoteid" value="" type="hidden" placeholder="" id="editnoteid" class="form-control">
                        <div class="form-group">
                            <label>Subject :</label>
                            <div>
                                <input name="editsubject" id="editsubject" value=""  type="text" placeholder="Subject" class="form-control">
                            </div> 
                        </div>
                        <div class="form-group">
                            <label>Note :</label>
                            <div>
                                <input name="editadminnotes" id="editadminnotes" value=""  type="text" placeholder="Create Note" class="form-control">
                            </div> 
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-7 col-md-offset-3">
                                <div class="row" style="margin-left:-4px;">
                                    <div class="col-md-3">
                                        <input type="button" class="btn_new_save" id="primaryEdit" name="submit" value="Save">
                                    </div>
                                    <div class="col-md-3">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Task Modal End-->

        </div>		
    </div>
    
    <!-- end Note Modal Start-->
    
    <!-- Banking Information -->
    <div id="adminBanking" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Add Banking Information</h4>
                </div>
                <form action="" method="post">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:800px;">
                        <input name="bankingid[]" value="0" type="hidden" placeholder="" id="bankingid" class="form-control">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Bank Name : </label>
                                <div>
                                    <select class="form-control" id="bank_name" name="bank_name">
                                        <option value="">Select</option>
                                        @foreach($bankmaster as $bkmaster)
                                            <option value="{{$bkmaster->bankname}}">{{$bkmaster->bankname}}</option>
                                        @endforeach
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Account Nick Name : </label>
                                <div>
                                    <input name="nick_name" value=""  type="text" id="nick_name" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Four digit of A/C # : </label>
                                <div>
                                    <input type="text" class="form-control fourdigit" id="fourdigit" maxlength="4" name="fourdigit" value="" onkeypress="return isNumberKey(event)">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Statement : </label>
                                <div>
                                    <select class="form-control" id="statement" name="statement">
                                        <option value="">Select</option>
                                        <option value="E-Statement">E-Statement</option>
                                        <option value="Paper-Statement">Paper-Statement</option>
                                        <option value="FSC get Online">FSC get Online</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Check Stubs : </label>
                                <div>
                                    <select class="form-control" id="stubs" name="stubs">
                                        <option value="">Select</option>
                                        <option value="St. With Check Image">St. With Check Image</option>
                                        <option value="Counter Check">Counter Check</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status : </label>
                                <div>
                                    <select class="form-control" id="bankstatus" name="bankstatus">
                                        <option value="">Select</option>
                                        <option value="Active">Active</option>
                                        <option value="Close">Close</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Open Date : </label>
                                <div>
                                    <input type="text" class="form-control opendate date_Picker" id="opendate" name="opendate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="closeDate" style="display: none;">
                            <div class="form-group">
                                <label>Close Date : </label>
                                <div>
                                    <input type="text" class="form-control closedate date_Picker" id="closedate" name="closedate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="openNote">
                            <div class="form-group">
                                <label>Note : </label>
                                <div>
                                    <input name="banking_note" value=""  type="text" id="banking_note" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-12" id="closeNote" style="display: none;">
                            <div class="form-group">
                                <label>Note : </label>
                                <div>
                                    <input name="banking_note1" value=""  type="text" id="banking_note1" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-7 col-md-offset-3">
                                <div class="row" style="margin-left:-4px;">
                                    <div class="col-md-3">
                                        <input type="button" class="btn_new_save" id="primaryAddBanking" name="submit" value="Save">
                                    </div>
                                    <div class="col-md-3">
                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>		
    </div>

    <div id="editAdminBanking" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Edit Banking Information</h4>
                </div>
                <form action="" method="post">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:800px;">
                        <input name="editbankingid" value="" type="hidden" placeholder="" id="editbankingid" class="form-control">
                        <input name="edit_admin_id" value="" type="hidden" placeholder="" id="edit_admin_id" class="form-control">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Bank Name : </label>
                                <div>
                                    <select class="form-control" id="edit_bank_name" name="edit_bank_name">
                                        <option value="">Select</option>
                                        @foreach($bankmaster as $bkmaster)
                                            <option value="{{$bkmaster->bankname}}">{{$bkmaster->bankname}}</option>
                                        @endforeach
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Account Nick Name : </label>
                                <div>
                                    <input name="edit_nick_name" value=""  type="text" id="edit_nick_name" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Four digit of A/C # : </label>
                                <div>
                                    <input type="text" class="form-control fourdigit" id="edit_fourdigit" maxlength="4" name="edit_fourdigit" value="" onkeypress="return isNumberKey(event)">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Statement : </label>
                                <div>
                                    <select class="form-control" id="edit_statement" name="edit_statement">
                                        <option value="">Select</option>
                                        <option value="E-Statement">E-Statement</option>
                                        <option value="Paper-Statement">Paper-Statement</option>
                                        <option value="FSC get Online">FSC get Online</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Check Stubs : </label>
                                <div>
                                    <select class="form-control" id="edit_stubs" name="edit_stubs">
                                        <option value="">Select</option>
                                        <option value="St. With Check Image">St. With Check Image</option>
                                        <option value="Counter Check">Counter Check</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status : </label>
                                <div>
                                    <select class="form-control" id="edit_bankstatus" name="edit_bankstatus">
                                        <option value="">Select</option>
                                        <option value="Active">Active</option>
                                        <option value="Close">Close</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Open Date : </label>
                                <div>
                                    <input type="text" class="form-control opendate date_Picker" id="edit_opendate" name="edit_opendate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="edit_closeDate" style="display: none;">
                            <div class="form-group">
                                <label>Close Date : </label>
                                <div>
                                    <input type="text" class="form-control closedate date_Picker" id="edit_closedate" name="edit_closedate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="edit_openNote">
                            <div class="form-group">
                                <label>Note : </label>
                                <div>
                                    <input name="edit_banking_notes" value=""  type="text" id="edit_banking_notes" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-12" id="edit_closeNote" style="display: none;">
                            <div class="form-group">
                                <label>Note : </label>
                                <div>
                                    <input name="edit_banking_notes1" value=""  type="text" id="edit_banking_notes1" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-7 col-md-offset-3">
                                <div class="row" style="margin-left:-4px;">
                                    <div class="col-md-3">
                                        <input type="button" class="btn_new_save" id="primaryEditBanking" name="submit" value="Save">
                                    </div>
                                    <div class="col-md-3">
                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>		
    </div>
    <!-- end banking information -->
    
    <!-- credit-card Information -->
    <div id="adminCreditCard" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Add Credit Card Information</h4>
                </div>
                <form action="" method="post">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:800px;">
                        <input name="creditid[]" value="0" type="hidden" placeholder="" id="bankingid" class="form-control">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Types of CC : </label>
                                <div>
                                    <select class="form-control" id="card_bank_name" name="card_bank_name">
                                        <option value="">Select</option>
                                        <option value="American Express">American Express</option>    
                                        <option value="Discover">Discover</option>    
                                        <option value="Mastercard">Mastercard</option>    
                                        <option value="Visa">Visa</option>    
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>CC Issuer Name : </label>
                                <div>
                                    <input name="card_nick_name" value=""  type="text" id="card_nick_name" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Four digit of A/C # : </label>
                                <div>
                                    <input type="text" class="form-control card_fourdigit" id="card_fourdigit" maxlength="4" name="card_fourdigit" value="" onkeypress="return isNumberKey(event)">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Statement : </label>
                                <div>
                                    <select class="form-control" id="card_statement" name="card_statement">
                                        <option value="">Select</option>
                                        <option value="E-Statement">E-Statement</option>
                                        <option value="Paper-Statement">Paper-Statement</option>
                                        <option value="FSC get Online">FSC get Online</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status : </label>
                                <div>
                                    <select class="form-control" id="card_bankstatus" name="card_bankstatus">
                                        <option value="">Select</option>
                                        <option value="Active">Active</option>
                                        <option value="Close">Close</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="cardOpenNote">
                            <div class="form-group">
                                <label>Note : </label>
                                <div>
                                    <input name="card_notes" value=""  type="text" id="card_notes" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Open Date : </label>
                                <div>
                                    <input type="text" class="form-control card_opendate date_Picker" id="card_opendate" name="card_opendate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="cardCloseDate" style="display: none;">
                            <div class="form-group">
                                <label>Close Date : </label>
                                <div>
                                    <input type="text" class="form-control card_closedate date_Picker" id="card_closedate" name="card_closedate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-7 col-md-offset-3">
                                <div class="row" style="margin-left:-4px;">
                                    <div class="col-md-3">
                                        <input type="button" class="btn_new_save" id="primaryAddCreditCard" name="submit" value="Save">
                                    </div>
                                    <div class="col-md-3">
                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>		
    </div>

    <div id="editAdminCreditCard" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Edit Credit Card Information</h4>
                </div>
                <form method="post">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:800px;">
                        <input name="editcreditcardid" value="" type="hidden" placeholder="" id="editcreditcardid" class="form-control">
                        <input name="edit_card_admin_id" value="" type="hidden" placeholder="" id="edit_card_admin_id" class="form-control">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Types of CC : </label>
                                <div>
                                    <select class="form-control" id="edit_card_bank_name" name="edit_card_bank_name">
                                        <option value="">Select</option>
                                        <option value="American Express">American Express</option>    
                                        <option value="Discover">Discover</option>    
                                        <option value="Mastercard">Mastercard</option>    
                                        <option value="Visa">Visa</option>    
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>CC Issuer Name : </label>
                                <div>
                                    <input name="edit_card_nick_name" value=""  type="text" id="edit_card_nick_name" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Four digit of A/C # : </label>
                                <div>
                                    <input type="text" class="form-control card_fourdigit" id="edit_card_fourdigit" maxlength="4" name="edit_card_fourdigit" value="" onkeypress="return isNumberKey(event)">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Statement : </label>
                                <div>
                                    <select class="form-control" id="edit_card_statement" name="edit_card_statement">
                                        <option value="">Select</option>
                                        <option value="E-Statement">E-Statement</option>
                                        <option value="Paper-Statement">Paper-Statement</option>
                                        <option value="FSC get Online">FSC get Online</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status : </label>
                                <div>
                                    <select class="form-control" id="edit_card_bankstatus" name="edit_card_bankstatus">
                                        <option value="">Select</option>
                                        <option value="Active">Active</option>
                                        <option value="Close">Close</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="editCardOpenNote">
                            <div class="form-group">
                                <label>Note : </label>
                                <div>
                                    <input name="edit_card_notes" value=""  type="text" id="edit_card_notes" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Open Date : </label>
                                <div>
                                    <input type="text" class="form-control card_opendate date_Picker" id="edit_card_opendate" name="edit_card_opendate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="editCardCloseDate" style="display: none;">
                            <div class="form-group">
                                <label>Close Date : </label>
                                <div>
                                    <input type="text" class="form-control card_closedate date_Picker" id="edit_card_closedate" name="edit_card_closedate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-7 col-md-offset-3">
                                <div class="row" style="margin-left:-4px;">
                                    <div class="col-md-3">
                                        <input type="button" class="btn_new_save" id="primaryEditCreditCard" name="submit" value="Save">
                                    </div>
                                    <div class="col-md-3">
                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>		
    </div>
    <!-- end credit-card information -->
    
    <!-- loan Information -->
    <div id="adminLoan" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Add Loan Information</h4>
                </div>
                <form action="" method="post">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:800px;">
                        <input name="loanid[]" value="0" type="hidden" placeholder="" id="loanid" class="form-control">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Types of Loan/Note : </label>
                                <div>
                                    <select class="form-control" id="types_of_loan" name="types_of_loan">
                                        <option value="">Select</option>
                                        <option value="Personal Loan">Personal Loan</option> 
                                        <option value="Business Loan">Business Loan</option>    
                                        <option value="Home Loan">Home Loan</option>    
                                        <option value="Gold Loan">Gold Loan</option>    
                                        <option value="Personal Loan for Self-Employed">Personal Loan for Self-Employed</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Issuer By : </label>
                                <div>
                                    <input name="loan_nick_name" value=""  type="text" id="loan_nick_name" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Four digit of A/C # : </label>
                                <div>
                                    <input type="text" class="form-control loan_fourdigit" id="loan_fourdigit" maxlength="4" name="loan_fourdigit" value="" onkeypress="return isNumberKey(event)">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Statement : </label>
                                <div>
                                    <select class="form-control" id="loan_statement" name="loan_statement">
                                        <option value="">Select</option>
                                        <option value="E-Statement">E-Statement</option>
                                        <option value="Paper-Statement">Paper-Statement</option>
                                        <option value="FSC get Online">FSC get Online</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status : </label>
                                <div>
                                    <select class="form-control" id="loan_status" name="loan_status">
                                        <option value="">Select</option>
                                        <option value="Active">Active</option>
                                        <option value="Close">Close</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="loanOpenNote">
                            <div class="form-group">
                                <label>Note : </label>
                                <div>
                                    <input name="loan_notes" value=""  type="text" id="loan_notes" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Open Date : </label>
                                <div>
                                    <input type="text" class="form-control loan_opendate date_Picker" id="loan_opendate" name="loan_opendate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="loanCloseDate" style="display: none;">
                            <div class="form-group">
                                <label>Close Date : </label>
                                <div>
                                    <input type="text" class="form-control loan_closedate date_Picker" id="loan_closedate" name="loan_closedate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-7 col-md-offset-3">
                                <div class="row" style="margin-left:-4px;">
                                    <div class="col-md-3">
                                        <input type="button" class="btn_new_save" id="primaryAddLoan" name="submit" value="Save">
                                    </div>
                                    <div class="col-md-3">
                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>		
    </div>

    <div id="editAdminLoan" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> Add Loan Information</h4>
                </div>
                <form action="" method="post">
                    {{csrf_field()}}
                    <div class="modal-body" style="width:800px;">
                        <input name="editloanid" value="" type="hidden" placeholder="" id="editloanid" class="form-control">
                        <input name="edit_loan_admin_id" value="" type="hidden" placeholder="" id="edit_loan_admin_id" class="form-control">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Types of Loan/Note : </label>
                                <div>
                                    <select class="form-control" id="edit_types_of_loan" name="edit_types_of_loan">
                                        <option value="">Select</option>
                                        <option value="Personal Loan">Personal Loan</option> 
                                        <option value="Business Loan">Business Loan</option>    
                                        <option value="Home Loan">Home Loan</option>    
                                        <option value="Gold Loan">Gold Loan</option>    
                                        <option value="Personal Loan for Self-Employed">Personal Loan for Self-Employed</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Issuer By : </label>
                                <div>
                                    <input name="edit_loan_nick_name" value=""  type="text" id="edit_loan_nick_name" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Four digit of A/C # : </label>
                                <div>
                                    <input type="text" class="form-control edit_loan_fourdigit" id="edit_loan_fourdigit" maxlength="4" name="edit_loan_fourdigit" value="" onkeypress="return isNumberKey(event)">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Statement : </label>
                                <div>
                                    <select class="form-control" id="edit_loan_statement" name="edit_loan_statement">
                                        <option value="">Select</option>
                                        <option value="E-Statement">E-Statement</option>
                                        <option value="Paper-Statement">Paper-Statement</option>
                                        <option value="FSC get Online">FSC get Online</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status : </label>
                                <div>
                                    <select class="form-control" id="edit_loan_status" name="edit_loan_status">
                                        <option value="">Select</option>
                                        <option value="Active">Active</option>
                                        <option value="Close">Close</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="editLoanOpenNote">
                            <div class="form-group">
                                <label>Note : </label>
                                <div>
                                    <input name="edit_loan_notes" value=""  type="text" id="edit_loan_notes" class="form-control">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Open Date : </label>
                                <div>
                                    <input type="text" class="form-control edit_loan_opendate date_Picker" id="edit_loan_opendate" name="loan_opendate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="col-md-6" id="loanCloseDate" style="display: none;">
                            <div class="form-group">
                                <label>Close Date : </label>
                                <div>
                                    <input type="text" class="form-control edit_loan_closedate date_Picker" id="edit_loan_closedate" name="loan_closedate" value="">
                                </div> 
                            </div>
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-7 col-md-offset-3">
                                <div class="row" style="margin-left:-4px;">
                                    <div class="col-md-3">
                                        <input type="button" class="btn_new_save" id="primaryEditLoan" name="submit" value="Save">
                                    </div>
                                    <div class="col-md-3">
                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>		
    </div>
    <!-- end loan information -->
<script>
var url = document.location.toString();
if (url.match('#')) {
   $('.nav-tabs a[href="#' + url.split('#')[1] + '"]').tab('show');
}
//$(document).ready(function(){
//   var url = document.location.toString(); 
//  activaTab(url.split('#')[1]);
//});
//
//function activaTab(tab){
//  $('.nav-tabs a[href="#' + tab + '"]').tab('show').attr("aria-expanded","true");;
//  $('#3').addClass("active");
//};
</script>    
    <script>
        var room1 = 0;
        var coun = <?php echo $notecon; ?>;
        var z = room1 + coun;
        function education_field_note() {
        room1++;
        z++;
        var objTo = document.getElementById('input_fields_wrap_notes')
                var divtest = document.createElement("div");
        divtest.setAttribute("class", "form-group removeclass" + z);
        divtest.innerHTML = '<label class="control-label col-md-3 mt-10">Note ' + z + ' :</label><div class="col-md-6 mt-10"><input name="noteid[]" value="" type="hidden" placeholder="" id="noteid" class=""><input name="adminnotes[]" value="" type="text" id="adminnotes" placeholder="Create Note" class="textonly form-control" /></div></div><div class="col-md-1"> <button class="btn btn-danger" type="button" onclick="remove_education_fields(' + z + ');"><span class="glyphicon glyphicon-minus " aria-hidden="true"></span> </button></div></div></div>';
        var rdiv = 'removeclass' + z;
        var rdiv1 = 'Schoolname' + z;
        objTo.appendChild(divtest)


                $('select').on('change', function () {
        $('#text1').val(this.value);
        });
        jQuery(function ($) {
        var input = $('input,textarea,select');
        input.on('keydown', function () {
        var key = event.keyCode || event.charCode || event.which;
        if (key == 8 || key == 46) {
        $('#text1').val(key);
        } else {
        $('#text1').val(key);
        }
        });
        });
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var currentTab = $(e.target).text(); // get current tab
        var vf = $('#text1').val(); //alert(vf);
        var current_tab = e.target;
        var previousTab = $(e.relatedTarget).text();
        var target = $(e.relatedTarget).attr("href");
        $('.no-button').eq(0).attr('href', target);
        var href = $('.no-button').attr('href');
        if (target == href) {
        if (vf)
        {// alert('2');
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
        $(function () {

        $('#login-form-link').click(function (e) {
        $("#login-form").delay(100).fadeIn(100);
        $("#register-form").fadeOut(100);
        $('#register-form-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
        });
        $('#register-form-link').click(function (e) {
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
        }
        function remove_education_fields(rid) {
        $('.removeclass' + rid).remove();
        //z--;
        room1--;
        }
    </script>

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
        $("#federal_id").mask("xx-xxx9999");
        //	$("#authority").mask("xx-xxx9999");
        $("#physical_zip").mask("99999");
        //$("#federal_id").mask("999-9999");
    </script>

    <script>
        function addday(n) {

        if (n.value == '30') {
        var tt = 30;
        } else if (n.value == '90') {
        var tt = 90;
        } else if (n.value == '120') {
        var tt = 120;
        }

        var t = new Date();
        //var n = $("#resetdays").val(); 
        //alert(offset);
        t.setDate(t.getDate() + tt);
        var month = "0" + (t.getMonth() + 1);
        var date = "0" + t.getDate();
        const monthNames = ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12"];
        const d = new Date();
        month = month.slice( - 2);
        date = date.slice( - 2);
        //var date = date +"/"+month+"/"+t.getFullYear();
        var date = monthNames[t.getMonth()] + "-" + date + "-" + t.getFullYear();
        //alert(date);
        //show value to input box
        $("#reset_date").val(date);
        }
        ;
    </script>

    <script>
        $(function () {
        $("#due_date2").datepicker();
        });
    </script>
    <script>
        //var date = $('#company_tel_ext').val();
        $('#company_tel_type').on('change', function () {

        if (this.value == 'Office')
        {
        //alert('gg');
        document.getElementById('company_tel_ext').removeAttribute('readonly');
        $('#company_tel_ext').val();
        } else
        {
        document.getElementById('company_tel_ext').readOnly = true;
        $('#company_tel_ext').val('');
        }
        })
    </script>

    <script>
                $('#telephone_type').on('change', function () {
        if (this.value == 'Office')
        {
        //alert('gg');
        document.getElementById('telephone_ext').removeAttribute('readonly');
        $('#telephone_ext').val();
        } else
        {
        document.getElementById('telephone_ext').readOnly = true;
        $('#telephone_ext').val('');
        }
        })
    </script>
    <script>
                $('#telephone2_type').on('change', function () {
        if (this.value == 'Office')
        {
        //alert('gg');
        document.getElementById('telephone2_ext').removeAttribute('readonly');
        $('#telephone2_ext').val();
        } else
        {
        document.getElementById('telephone2_ext').readOnly = true;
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
        $(document).ready(function () {

        $('#adminform').bootstrapValidator({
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
                                 type: 'GET',
                                 url: '{{ URL::to('changepassword') }}',
                                 message: 'The username is not available',
                                 //  delay: 1000
                                 },*/

                                /*remote: {
                                 message: 'The Password is not available',
                                 url: '{{ URL::to('/changepassword') }}',
                                 data: {
                                 type: 'password'
                                 },
                                 type: 'POST'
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
        }).on('success.form.bv', function (e) {
        $('#adminform').slideDown({opacity: "show"}, "slow") // Do something ...
                $('#adminform').data('bootstrapValidator').resetForm();
        // Prevent form submission
        e.preventDefault();
        // Get the form instance
        var $form = $(e.target);
        // Get the BootstrapValidator instance
        var bv = $form.data('bootstrapValidator');
        // Use Ajax to submit form data
        $.post($form.attr('action'), $form.serialize(), function (result) {
        // console.log(result);
        }, 'json');
        });
        });
    </script>








    <script>
        /*$('#state_of_formation').on('change', function() {
         //  alert( this.value ); // or $(this).val()
         if(this.value == "") {
         $('#legal_name1').show();
         $('#legal_name').hide();
         } else {
         $('#legal_name1').hide();
         $('#legal_name').show();
         }
         });*/
    </script>
    <script>
        /* $(document).ready(function(){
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
         });*/


    </script>

    <script>
        $(document).on("change", ".numeric1", function () {

        var sum = 0;
        $(".numeric1").each(function () {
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
        } else if (sum < 100)
        {
        $(".total").val(sum.toFixed(2) + "%");
        $('.btn-primary1').addClass("disabled");
        } else if (sum = 100)
        {
        $(".total").val(sum.toFixed(2) + "%");
        $('.btn-primary1').removeClass("disabled");
        } else
        {
        $(".total").val(sum.toFixed(2) + "%");
        $('.btn-primary1').removeClass("disabled");
        }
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
        } else {
        $("#agent_position").empty();
        $("#agent_position").append("<option value='Position'>Position</option><option  @if(empty($agent->agent_position)) Selected @else disabled  @endif value='Agent'>Agent</option><option value='CEO' @if(empty($ceo->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CEO</option><option value='CFO' @if(empty($cfo->agent_position)) @else   disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CFO</option><option value='Secretary' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Secretary</option><option value='Sec' @if(empty($sec->agent_position)) @else  disabled @endif @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
        $('.input_fields_wrap_1').css('background', '#438bd6').css('padding', '10px 0 1px 0').css('height', '75px');
        }
        } else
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
        $("#agent_fname1").val('');
        $("#agent_per11").val('');
        $("#agent_mname1").val('');
        $("#agent_lname1").val('');
        $("#effective_date").val('');
        $('#input_fields_wrap_2').css('background', 'transparent').css('padding', '0');
        }
        $("#agent_position").empty();
        $("#agent_position").append("<option value='Position'>Position</option><option value='Agent'  @if(empty($agent->agent_position))  @else disabled   @endif>Agent</option><option value='CEO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($ceo->agent_position))  @else disabled   @endif >CEO</option><option value='CFO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($cfo->agent_position))  @else disabled   @endif>CFO</option><option value='Secretary' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Secretary</option><option @if(empty($sec->agent_position))  @else disabled @endif value='Sec'   @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
        $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '0');
        }
        }
    </script>
<script>
        function FillFax(f)
        {
        if (f.billingfax.checked == true) {
            f.fax.value = f.company_fax.value;
            f.email.value = f.company_email.value;
        } else
        {
            f.fax.value = '';
            f.email.value = '';
        }
        }
    </script>
    <script>
        function FillPhical(f)
        {
        if (f.billingphical.checked == true) {
        f.physical_1.value = f.company_address1.value;
        f.physical_2.value = f.company_address2.value;
        f.physical_city.value = f.company_city.value;
        f.physical_zip.value = f.company_zip.value;
        f.physical_state.value = f.company_state.value;
        } else
        {
        f.physical_1.value = '';
        f.physical_2.value = '';
        f.physical_city.value = '';
        f.physical_zip.value = '';
        f.physical_state.value = '';
        }
        }
    </script>

    


    <script>
        $(function () {
        $(".effective_date").datepicker();
        });
    </script>

    <script>
        $(document).ready(function () {

        //remove fields group
        $("body").on("click", ".remove", function () {
        $(this).parents(".input_fields_wrap").remove();
        });
        });
    </script>

<script>
        
         $(".effective_date").datepicker();
        var room = 1;
function education_fields() {
 
    room++;
    var objTo = document.getElementById('education_fields')
    console.log(objTo);
    var divtest = document.createElement("div");
        divtest.setAttribute('class', 'form-group removeclass'+room);
    divtest.innerHTML = "<div class='share_tabs'><div class='share_tab share_firstn'><input type='text' class='form-control-insu' name='agent_fname1[]' placeholder='First Name'></div><div class='share_tab share_m'><input type='text' class='form-control-insu' name='agent_mname1[]' placeholder='M'></div><div class='share_tab share_lastn'><input type='text' class='form-control-insu' name='agent_lname1[]' placeholder='Last Name'></div><div class='share_tab share_position'><select name='agent_position[]' id='' class='form-control-insu'><option value='Position'>Position</option><option value='CEO'>CEO</option><option value='CFO'>CFO</option><option value='Secretary'>Secretary</option><option value='Sec'>CEO / CFO / Sec.</option></select></div><div class='share_tab share_persentage'><input class='form-control-insu numeric1' name='agent_per[]' placeholder='' type='text'></div><div class='share_tab share_date'><input type='text' class='effective_date form-control-insu' name='effective_date[]' placeholder='Effective Date'></div><div class='share_remove'><input name='conid[] value='' type='hidden' placeholder='' id='conid' class='textonly form-control' /><button class='btn btn-danger' type='button' onclick='remove_education_fields("+ room +");'>Remove </button></div></div>";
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
        function showDiv(elem) {
        if (elem.value == 'S Corporation ( Form-1120S)') {

        $('#due_date').val('March 15th <?php echo date('Y'); ?>');
        } else if (elem.value == 'C Corporation ( Form-1120)') { //alert();
        $('#due_date').val('March 15th <?php echo date('Y'); ?>');
        } else
        {
        document.getElementById('hidden_div').style.display = "block";
        }
        }
    </script>


    <script>
        $(document).ready(function () {
        $(document).on('change', '#typeofservice', function ()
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
        }
        );
        });
        });
    </script>

    <script>
        $(document).on("change", "#company_state", function () {
        $var = $(this).val();
        $('#state_of_formation').val($var);
        $('#fedral_state').val($var);
        //$('#contact_number1').val($var); 

        });
    </script>

    <div id="myModal1" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">PDF File</h4>
                </div>
                <div class="modal-body">
                    @foreach($upload as $bus)
                    @if($bus->upload_name =='SOS Certificate')
                    <embed src="{{url('public/adminupload')}}/{{$bus->upload}}" frameborder="0" width="100%" height="400px">
                    @else
                    <h2>No File Uploaded</h2>
                    @endif                         
                    @endforeach
                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>

    <div  id="myModal" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel"><span class="col1"></span></h4>
                </div>
                <div class="modal-body">
                    <div id="viewmodel"></div>
                </div>
                <div class="modal-footer">       
                </div>
            </div>
        </div>
    </div>  


    <div  id="myModal2" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel"><span class="col2"></span></h4>
                </div>
                <div class="modal-body">
                    <h2>No File Uploaded</h2>

                </div>
                <div class="modal-footer">


                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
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
        else if (num === 'ARTICLES OF ORGANIZATION')
        {
        $('.col2').html('Articles of Organization');
        }
        else if (num === 'CERTIFICATE OF ORGANIZATION')
        {
        $('.col2').html('Certificate of Organization');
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
        else if (subcatobj.upload_name === 'CERTIFICATE OF ORGANIZATION')
        {
        $('.col1').html('Certificate of Organization');
        }
        else if (subcatobj.upload_name === 'ARTICLES OF ORGANIZATION')
        {
        $('.col1').html('Articles of Organization');
       }

        else
        {
        $('.col1').html('License');
        }
        $('#myModal').modal({show:true});
        $('#viewmodel').html('<embed src="https://www.domyinsurance.com/public/adminupload/' + subcatobj.upload + '" width="100%" height="300px">');
        }
        else
        {
        //alert();
        }
        });
        }
        });
        }
        );
        }
        );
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
        } else if (selectedValue == 'City')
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
        } else
        {
        $("#county-change").show();
        //$("#county-change1").show();
        }
        });
        });
    </script>
    <script>
        $(document).ready(function () {
        $(document).on('change', '#type_form3', function ()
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

        $.each(data, function (index, subcatobj)
        {

        if (subcatobj.county == physical_county)
        {
        $('#business_license3').hide();
        $('#business_license2').show();
        $('#business_license2').append('<option value="' + physical_county + '" selected>' + physical_county + '</option>');
        } else
        {
        $('#business_license2').append('<option value="' + subcatobj.county + '">' + subcatobj.county + '</option>');
        }


        })

        }
        );
        });
        });
    </script>

    <script>
        $(document).ready(function () {
        $(document).on('change', '#physical_county', function ()
        {
        var selectedCountry = $("#fedral_state option:selected").val(); //alert(selectedCountry);
        var id = $(this).val(); // alert(id);
        $.get('{!!URL::to('getcountycod')!!}?id=' + id, function(data)
        {
        $('#physical_county_no').empty();
        $.each(data, function (index, subcatobj)
        {
        $('#physical_county_no').val(subcatobj.countycode);
        })

        }
        );
        });
        });
    </script>

    <script>
        $(document).ready(function () {
        $(document).on('change', '#business_license', function ()
        {
        //console.log('htm');
        var id = $(this).val();
        $.get('{!!URL::to('getcountycod')!!}?id=' + id, function(data)
        {
        $('#business_license1').empty();
        $.each(data, function (index, subcatobj)
        {
        $('#business_license1').val(subcatobj.countycode);
        })

        }
        );
        });
        });
    </script>

    <script type="text/javascript">

        $(document).ready(function () {
        $(".effective_date1").datepicker({
        autoclose: true,
                orientation: "top"
        });
        var maxField = 10; //Input fields increment limitation
        var addButton = $('.add_button'); //Add button selector
        var wrapper = $('.profess_tabs_main'); //Input field wrapper
        var fieldHTML = '<div class="profess_tabs"><div class="profess_tab profess_state"><label>State :</label> <?php
$arrs = array();
foreach ($admin_professional as $per) {
    $arrs[] = $per->profession;
}
?> <select name="profession_state[]" id="profession_state" class="form-control-insu" placeholder="State"><option value="GA">GA</option><option value="AK">AK</option><option value="AS">AS</option><option value="AZ">AZ</option><option value="AR">AR</option><option value="CA">CA</option><option value="CO">CO</option><option value="CT">CT</option><option value="DE">DE</option><option value="DC">DC</option><option value="FM">FM</option><option value="FL">FL</option><option value="GA">GA</option><option value="GU">GU</option><option value="HI">HI</option><option value="ID">ID</option><option value="IL">IL</option><option value="IN">IN</option><option value="IA">IA</option><option value="KS">KS</option><option value="KY">KY</option><option value="LA">LA</option><option value="ME">ME</option><option value="MH">MH</option><option value="MD">MD</option><option value="MA">MA</option><option value="MI">MI</option><option value="MN">MN</option><option value="MS">MS</option><option value="MO">MO</option><option value="MT">MT</option><option value="NE">NE</option><option value="NV">NV</option><option value="NH">NH</option><option value="NJ">NJ</option><option value="NM">NM</option><option value="NY">NY</option><option value="NC">NC</option><option value="ND">ND</option><option value="MP">MP</option><option value="OH">OH</option><option value="OK">OK</option><option value="OR">OR</option><option value="PW">PW</option><option value="PA">PA</option><option value="PR">PR</option><option value="RI">RI</option><option value="SC">SC</option><option value="SD">SD</option><option value="TN">TN</option><option value="TX">TX</option><option value="UT">UT</option><option value="VT">VT</option><option value="VI">VI</option><option value="VA">VA</option><option value="WA">WA</option><option value="WV">WV</option><option value="WI">WI</option><option value="WY">WY</option></select></div><div class="profess_tab profess_profession"><label> Profession :</label><select type="text" class="form-control-insu" id="" name="profession[]"><option value="">Select</option><option value="Life" <?php if (in_array('Life', $arrs)) { ?>disabled="disabled" <?php } ?>>Life</option><option value="Health" <?php if (in_array('Health', $arrs)) { ?>disabled="disabled" <?php } ?>>Health</option><option value="Life & Health" <?php if (in_array('Life & Health', $arrs)) { ?>disabled="disabled" <?php } ?>>Life & Health</option><option value="Property & Casualty" <?php if (in_array('Property & Casualty', $arrs)) { ?>disabled="disabled" <?php } ?>>Property & Casualty</option></select></div><div class="profess_tab profess_type_license"><label>Type of License :</label><select type="text" name="profession_license_type[]" id="" class="form-control-insu"><option value="">Select</option><option value="Agent">Agent</option><option value="Broker">Broker</option></select></div><div class="profess_tab profess_license"><label>License # :</label><input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" ></div><div class="profess_tab profess_due_date"><label>Due Date :</label><input name="profession_epr_date[]" placeholder="Effective Date" value="" type="text" id="profession_epr_date" class="form-control-insu effective_date1"></div><div class="profess_remove"><a href="javascript:void(0);" id="remove_button_pro" class="btn_new btn-remove btn_professional btn_professional_remove"><i class="fa fa-minus" aria-hidden="true"></i></a></div><div class="profess_tab profess_notes"><label>Notes :</label><input name="profession_note[]" placeholder="Note" value="" type="text" id="profession_note" class="form-control-insu"><input name="profession_id[]" placeholder="Expire Date" value="" type="hidden" id="" class="form-control-insu"></div><div class="profess_tab profess_type_license"></div><div class="profess_view_license"><a style="display:block; width:100%;" num="{{ Auth::user()->pro_id}}" class="btn_new btn-view-license">View License</a></div><div class="profess_renew"><a style="display:block; width:100%;" href="javascript:void(0);" class="btn_new btn-renew">Renew Now</a></div></div>'; //New input field html 
        var x = 1; //Initial field counter is 1
        $(addButton).click(function () { //Once add button is clicked
        if (x < maxField) { //Check maximum number of input fields
        x++; //Increment field counter
        $(wrapper).append(fieldHTML); // Add field html
        }
        });
        $(wrapper).on('click', '#add_button_pro', function (e) { //Once remove button is clicked
        e.preventDefault();
        $(wrapper).append(fieldHTML); //Remove field html
        x++;
        $(".effective_date1").datepicker({
        autoclose: true,
                orientation: "top"
        });
        });
        $(wrapper).on('click', '#remove_button_pro', function (e) { //Once remove button is clicked
        e.preventDefault();
        $(this).parent().parent('.profess_tabs').remove(); //Remove field html
        x--; //Decrement field counter
        });
        });
    </script>


<?php
if ($admin_professional != '') {
    ?>
        @foreach($admin_professional as $ak1)
        @if($ak1->profession==NULL)
        @else 
        <div id="myModalm99_{{$ak1->id}}" class="modal fade">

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
                        <a href="{{ route('admind1.admindelete1',$ak1->id) }}" class="btn btn-danger">Delete</a>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>

                </div>

            </div>

        </div>

        @endif
        @endforeach
    <?php
}
?>


    <?php
    if ($admin_shareholder != '') {
        ?>
        @foreach($admin_shareholder as $ak)
        @if($ak->agent_fname1==NULL)
        @else 
        <div id="myModalk_{{$ak->id}}" class="modal fade">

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
                        <a href="{{ route('admind.admindelete',$ak->id) }}" class="btn btn-danger">Delete</a>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>



                    </div>

                </div>

            </div>

        </div>

        @endif
        @endforeach
        <?php
    }
    ?>

    <script type="text/javascript">
        $(document).ready(function () {
        var maxField = 5;
        //Input fields increment limitation
        var addButton = $('#add_row');
        //Add button selector
        var wrapper = $('.insu_tabs');
        //Input field wrapper
        var fieldHTML = "<div class='insu_tabs'><div class='insu_tab insu_state'><label>State :</label><select name='' id='' class='form-control-insu' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='insu_tab insu_type_l'><label>Type of License :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Life</option><option value=''>Health</option><option value=''>Life & Health</option><option value=''>Property & Casualty</option></select></div><div class='insu_tab insu_licen_id'><label>License # :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_license'><label>License ?? :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Agent</option><option value=''>Broker</option></select></div><div class='insu_tab insu_expire'><label>Expire Date :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_notes'><label>Notes :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_remove'><button id='delete_row' type='button' class='removebtn btn-danger'>Remove</button></div>";
        //New input field html 
        var x = 1;
        //Initial field counter is 1
        $(addButton).click(function () {
        //Once add button is clicked
        if (x < maxField) {
        //Check maximum number of input fields
        x++;
        //Increment field counter
        $(wrapper).append(fieldHTML);
        // Add field html
        }
        }
        );
        $(wrapper).on('click', '#delete_row', function (e) {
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
                    <button type="submit" class="btn btn-default primary1 primary" style="border-color:DEEPSKYBLUE">Yes</button>
                    <button type="button" id="button" style="border-color:DEEPSKYBLUE" class="btn btn-default primary">No</button>
                    <a class="btn btn-default primary no-button" style="border-color:DEEPSKYBLUE">Cancel</a>
                </div>
            </div> 

        </div>
    </div>

    <script>
        $('select').on('change', function () {
        $('#text1').val(this.value);
        });
        jQuery(function ($) {
        var input = $('input,textarea,select');
        input.on('keydown', function () {
        var key = event.keyCode || event.charCode || event.which;
        if (key == 8 || key == 46) {
        $('#text1').val(key);
        } else {
        $('#text1').val(key);
        }
        });
        });
        $(document).ready(function () {
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var currentTab = $(e.target).text(); // get current tab
        var vf = $('#text1').val(); //alert(vf);
        var current_tab = e.target;
        var previousTab = $(e.relatedTarget).text();
        var target = $(e.relatedTarget).attr("href");
        $('.no-button').eq(0).attr('href', target);
        var href = $('.no-button').attr('href');
        if (target == href) {
        if (vf)
        {// alert('2');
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
        $(function () {
        $('#login-form-link').click(function (e) {
        $("#login-form").delay(100).fadeIn(100);
        $("#register-form").fadeOut(100);
        $('#register-form-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
        });
        $('#register-form-link').click(function (e) {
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
        $('#exTab2 a[href="' + href + '"]').tab('show');
        });
    </script>

    <script>
        $(function () {
        $('.primary1').click(function () {  //alert(newopt);
        $.ajax({
        type: "post",
                url: "{{ route('profile.update',Auth::user()->id)}}",
                dataType: "json",
                data: $('#adminform').serialize(),
                success: function (data) {
                $('#alerts').modal('hide');
                $('#alertss').modal('show');
                var vf = $('#text1').val('');
                // $("#adminform").load(" #adminform > *");
                },
                error: function (data) {
                $('#alerts').modal('hide');
                $('#alertss1').modal('show');
                }
        });
        //$('#myModal2').modal('hide');
        });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function () {
        $("#button").click(function () {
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
    </script>


    <div id="renewnow" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Renew</h4>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="dateofrenew">Date of Renew</label>
                            <input type="text" class="form-control" id="dateofrenew" placeholder="Date of Renew">
                        </div>
                        <div class="form-group">
                            <label for="amountpaid">Amount Paid</label>
                            <input type="text" class="form-control" id="amountpaid" placeholder="Amount Paid">
                        </div>
                        <div class="form-group">
                            <label for="paymentmode">Payment Mode</label>
                            <select type="text" class="form-control" id="paymentmode" placeholder="Payment Mode">
                                <option value="">---Select---</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="M.O."> M.O.</option>
                                <option value="ACH">ACH </option>
                                <option value="Check">Check </option>
                                <option value="Cash">Cash </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="doneby">Done By</label>
                            <input type="text" class="form-control" id="doneby" placeholder="Done By">
                        </div>
                        <div class="form-group">
                            <label for="download">Download</label>
                            <input type="text" class="form-control" id="download" placeholder="Download">
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>


    <div id="renewnow1" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">History</h4>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead class="table-thead">
                            <tr>
                                <th scope="col">Period / Year</th>
                                <th scope="col">Paid Date</th>
                                <th scope="col">Paid Amount</th>
                                <th scope="col">Link</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>Mark</td>
                                <td>Otto</td>
                                <td>@mdo</td>
                            </tr>
                            <tr>
                                <th scope="row">2</th>
                                <td>Jacob</td>
                                <td>Thornton</td>
                                <td>@fat</td>
                            </tr>
                            <tr>
                                <th scope="row">3</th>
                                <td>Larry</td>
                                <td>the Bird</td>
                                <td>@twitter</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>
    <script>
        function myFunction() {
        // Get the checkbox
        var checkBox = document.getElementById("myCheck");
        // Get the output text
        var text = document.getElementById("questionbox");
        // If the checkbox is checked, display the output text
        if (checkBox.checked == true) {
        text.style.display = "block";
        } else {
        text.style.display = "none";
        }
        }
    </script>
    <script>
        function myFunctionone1() {
        var x = document.getElementById("answer1");
        if (x.type === "password") {
        x.type = "text";
        } else {
        x.type = "password";
        }
        }

        function myFunctionone2() {
        var x = document.getElementById("answer2");
        if (x.type === "password") {
        x.type = "text";
        } else {
        x.type = "password";
        }
        }

        function myFunctionone3() {
        var x = document.getElementById("answer3");
        if (x.type === "password") {
        x.type = "text";
        } else {
        x.type = "password";
        }
        }

    </script>






    <script>

        $(document).ready(function ()
        {
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var currentTab = $(e.target).text(); // get current tab
        var vf = $('#text1').val(); //alert(vf);
        var current_tab = e.target;
        var previousTab = $(e.relatedTarget).text();
        var target = $(e.relatedTarget).attr("href");
        $('.no-button').eq(0).attr('href', target);
        var href = $('.no-button').attr('href');
        if (target == href) {
        if (vf)
        {// alert('2');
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
        $(function ()
        {

        $('#login-form-link').click(function (e)
        {
        $("#login-form").delay(100).fadeIn(100);
        $("#register-form").fadeOut(100);
        $('#register-form-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
        });
        $('#register-form-link').click(function (e)
        {
        $("#register-form").delay(100).fadeIn(100);
        $("#login-form").fadeOut(100);
        $('#login-form-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
        });
        });
        $(document).on('click', '.no-button', function ()
        {
        var href = $(this).attr('href');
        var $link = $('li.active a[data-toggle="tab"]');
        $link.parent().removeClass('active');
        var tabLink = $link.attr('href'); //alert(tabLink);
        $('#alerts').modal('hide');
        $('#myTab a[href="' + href + '"]').tab('show');
        });
    </script>


    <script>

        $('#primaryAdd').click(function(){
        var admin_id = $('#admin_id').val();
        var subject = $('#subject').val();
        var adminnotes = $('#adminnotes').val();
        $.ajax({
        url:  "{{ route('addNotes') }}",
                type: 'post',
                data: {
                subject: subject,
                        notes: adminnotes,
                        id: admin_id,
                        type: 'admin',
                },
                dataType: "json",
                success: function(response){
                $('#adminNote').modal('hide');
//                    console.log(response);return;
                if (response['data'] === true){
                    $('.recordNoteUpdate').text(response['message']).show().fadeOut(5000);
                    $("#addNoteTable").load(" #addNoteTable");
                }

                }
        });
        });
        $('#primaryEdit').click(function(){
        var editnoteid = $('#editnoteid').val();
        var editsubject = $('#editsubject').val();
        var editadminnotes = $('#editadminnotes').val();
        $.ajax({
        url:  "{{ route('updateAdminNotesheet') }}",
                type: 'post',
                data: {
                        editsubject: editsubject,
                        editadminnotes: editadminnotes,
                        editnoteid: editnoteid,
                },
                dataType: "json",
                success: function(response){
                $('#editAdminNote').modal('hide');
//                    console.log(response);return;
                if (response['data'] == '1'){
                    $('.recordNoteUpdate').text(response['message']).show().fadeOut(5000);
                    $("#addNoteTable").load(" #addNoteTable");
                }

                }
        });
        });
        
        $('#primaryAddBanking').click(function(){
        var admin_id = $('#admin_id').val();
        var bank_name = $('#bank_name').val();
        var nick_name = $('#nick_name').val();
        var fourdigit = $('#fourdigit').val();
        var statement = $('#statement').val();
        var stubs = $('#stubs').val();
        var opendate = $('#opendate').val();
        var bankstatus = $('#bankstatus').val();
        var closedate = $('#closedate').val();
        var banking_note = $('#banking_note').val();
        var banking_note1 = $('#banking_note1').val();
            if (bank_name==null || bank_name=="",nick_name==null || nick_name=="",fourdigit==null || fourdigit=="",statement==null || statement=="",
                stubs==null || stubs=="",opendate==null || opendate=="",bankstatus==null || bankstatus=="")
            {
                alert("Please Fill All Required Field");
                return false;
            }
            else{
                $.ajax({
                    url:  "{{ route('addBanking') }}",
                    type: "post",
                    data: {
                            bank_name: bank_name,
                            nick_name: nick_name,
                            fourdigit: fourdigit,
                            statement: statement,
                            stubs: stubs,
                            opendate: opendate,
                            bankstatus: bankstatus,
                            closedate: closedate,
                            banking_note: banking_note,
                            banking_note1: banking_note1,
                            id: admin_id,
                    },
                    dataType: "json",
                    success: function(response){
                        $('#adminBanking').modal('hide');
        //                    console.log(response);return;
                        if (response['data'] === true){
                        $('.recordBankingUpdate').text(response['message']).show().fadeOut(5000);
                        $("#addBankingTable").load(" #addBankingTable");
                        }

                    }
                });
            }
        });
        
        $('#primaryEditBanking').click(function(){
        var editbankingid = $('#editbankingid').val();
        var edit_admin_id = $('#edit_admin_id').val();
        var edit_bank_name = $('#edit_bank_name').val();
        var edit_nick_name = $('#edit_nick_name').val();
        var edit_fourdigit = $('#edit_fourdigit').val();
        var edit_statement = $('#edit_statement').val();
        var edit_stubs = $('#edit_stubs').val();
        var edit_opendate = $('#edit_opendate').val();
        var edit_bankstatus = $('#edit_bankstatus').val();
        var edit_closedate = $('#edit_closedate').val();
        var edit_banking_notes = $('#edit_banking_notes').val();
        var edit_banking_notes1 = $('#edit_banking_notes1').val();
            if (edit_bank_name==null || edit_bank_name=="",edit_nick_name==null || edit_nick_name=="",edit_fourdigit==null || edit_fourdigit=="",edit_statement==null || edit_statement=="",
                edit_stubs==null || edit_stubs=="",edit_opendate==null || edit_opendate=="",edit_bankstatus==null || edit_bankstatus=="")
            {
                alert("Please Fill All Required Field");
                return false;
            }
            else{
                $.ajax({
                    url:  "{{ route('updateAdminBanking') }}",
                    type: "post",
                    data: {
                            edit_bank_name: edit_bank_name,
                            edit_nick_name: edit_nick_name,
                            edit_fourdigit: edit_fourdigit,
                            edit_statement: edit_statement,
                            edit_stubs: edit_stubs,
                            edit_opendate: edit_opendate,
                            edit_bankstatus: edit_bankstatus,
                            edit_closedate: edit_closedate,
                            edit_banking_notes: edit_banking_notes,
                            edit_banking_notes1: edit_banking_notes1,
                            edit_admin_id: edit_admin_id,
                            editbankingid: editbankingid,
                    },
                    dataType: "json",
                    success: function(response){
                        $('#editAdminBanking').modal('hide');
//                            console.log(response);return;
                        if (response['data'] == '1'){
                            $('.recordBankingUpdate').text(response['message']).show().fadeOut(5000);
                            $("#addBankingTable").load(" #addBankingTable");
                        }

                    }
                });
            }
        });
        
        $('#primaryAddCreditCard').click(function(){
        var admin_id = $('#admin_id').val();
        var card_bank_name = $('#card_bank_name').val();
        var card_nick_name = $('#card_nick_name').val();
        var card_fourdigit = $('#card_fourdigit').val();
        var card_statement = $('#card_statement').val();
        var card_opendate = $('#card_opendate').val();
        var card_bankstatus = $('#card_bankstatus').val();
        var card_closedate = $('#card_closedate').val();
        var card_notes = $('#card_notes').val();
            if (card_bank_name==null || card_bank_name=="",card_nick_name==null || card_nick_name=="",card_fourdigit==null || card_fourdigit=="",card_statement==null || card_statement=="",
                card_opendate==null || card_opendate=="",card_bankstatus==null || card_bankstatus=="")
            {
                alert("Please Fill All Required Field");
                return false;
            }
            else{
                $.ajax({
                    url:  "{{ route('addCreditCard') }}",
                    type: "post",
                    data: {
                            card_bank_name: card_bank_name,
                            card_nick_name: card_nick_name,
                            card_fourdigit: card_fourdigit,
                            card_statement: card_statement,
                            card_opendate: card_opendate,
                            card_bankstatus: card_bankstatus,
                            card_closedate: card_closedate,
                            card_notes: card_notes,
                            id: admin_id,
                    },
                    dataType: "json",
                    success: function(response){
                        $('#adminCreditCard').modal('hide');
        //                    console.log(response);return;
                        if (response['data'] === true){
                        $('.recordCardUpdate').text(response['message']).show().fadeOut(5000);
                        $("#addCreditCardTable").load(" #addCreditCardTable");
                        }
                        
                    }
                });
            }
        });
        
        $('#primaryEditCreditCard').click(function(){
        var editcreditcardid = $('#editcreditcardid').val();
        var edit_card_admin_id = $('#edit_card_admin_id').val();
        var edit_card_bank_name = $('#edit_card_bank_name').val();
        var edit_card_nick_name = $('#edit_card_nick_name').val();
        var edit_card_fourdigit = $('#edit_card_fourdigit').val();
        var edit_card_statement = $('#edit_card_statement').val();
        var edit_card_opendate = $('#edit_card_opendate').val();
        var edit_card_bankstatus = $('#edit_card_bankstatus').val();
        var edit_card_closedate = $('#edit_card_closedate').val();
        var edit_card_notes = $('#edit_card_notes').val();
            if (edit_card_bank_name==null || edit_card_bank_name=="",edit_card_nick_name==null || edit_card_nick_name=="",edit_card_fourdigit==null || edit_card_fourdigit=="",edit_card_statement==null || edit_card_statement=="",
                edit_card_opendate==null || edit_card_opendate=="",edit_card_bankstatus==null || edit_card_bankstatus=="")
            {
                alert("Please Fill All Required Field");
                return false;
            }
            else{
                $.ajax({
                    url:  "{{ route('updateAdminCreditCard') }}",
                    type: "post",
                    data: {
                            edit_card_bank_name: edit_card_bank_name,
                            edit_card_nick_name: edit_card_nick_name,
                            edit_card_fourdigit: edit_card_fourdigit,
                            edit_card_statement: edit_card_statement,
                            edit_card_opendate: edit_card_opendate,
                            edit_card_bankstatus: edit_card_bankstatus,
                            edit_card_closedate: edit_card_closedate,
                            edit_card_notes: edit_card_notes,
                            edit_card_admin_id: edit_card_admin_id,
                            editcreditcardid: editcreditcardid,
                    },
                    dataType: "json",
                    success: function(response){
                        $('#editAdminCreditCard').modal('hide');
//                            console.log(response);return;
                        if (response['data'] == '1'){
                            $('.recordCardUpdate').text(response['message']).show().fadeOut(5000);
                            $("#addCreditCardTable").load(" #addCreditCardTable");
                        }

                    }
                });
            }
        });
        
        $('#primaryAddLoan').click(function(){
        var admin_id = $('#admin_id').val();
        var types_of_loan = $('#types_of_loan').val();
        var loan_nick_name = $('#loan_nick_name').val();
        var loan_fourdigit = $('#loan_fourdigit').val();
        var loan_statement = $('#loan_statement').val();
        var loan_opendate = $('#loan_opendate').val();
        var loan_status = $('#loan_status').val();
        var loan_closedate = $('#loan_closedate').val();
        var loan_notes = $('#loan_notes').val();
            if (types_of_loan==null || types_of_loan=="",loan_nick_name==null || loan_nick_name=="",loan_fourdigit==null || loan_fourdigit=="",loan_statement==null || loan_statement=="",
                loan_opendate==null || loan_opendate=="",loan_status==null || loan_status=="")
            {
                alert("Please Fill All Required Field");
                return false;
            }
            else{
                $.ajax({
                    url:  "{{ route('addLoan') }}",
                    type: "post",
                    data: {
                            types_of_loan: types_of_loan,
                            loan_nick_name: loan_nick_name,
                            loan_fourdigit: loan_fourdigit,
                            loan_statement: loan_statement,
                            loan_opendate: loan_opendate,
                            loan_status: loan_status,
                            loan_closedate: loan_closedate,
                            loan_notes: loan_notes,
                            id: admin_id,
                    },
                    dataType: "json",
                    success: function(response){
                        $('#adminLoan').modal('hide');
        //                    console.log(response);return;
                        if (response['data'] === true){
                        $('.recordLoanUpdate').text(response['message']).show().fadeOut(5000);
                        $("#addLoanTable").load(" #addLoanTable");
                        }
                        
                    }
                });
            }
        });
        
        $('#primaryEditLoan').click(function(){
        var editloanid = $('#editloanid').val();
        var edit_loan_admin_id = $('#edit_loan_admin_id').val();
        var edit_types_of_loan = $('#edit_types_of_loan').val();
        var edit_loan_nick_name = $('#edit_loan_nick_name').val();
        var edit_loan_fourdigit = $('#edit_loan_fourdigit').val();
        var edit_loan_statement = $('#edit_loan_statement').val();
        var edit_loan_opendate = $('#edit_loan_opendate').val();
        var edit_loan_status = $('#edit_loan_status').val();
        var edit_loan_closedate = $('#edit_loan_closedate').val();
        var edit_loan_notes = $('#edit_loan_notes').val();
            if (edit_types_of_loan==null || edit_types_of_loan=="",edit_loan_nick_name==null || edit_loan_nick_name=="",edit_loan_fourdigit==null || edit_loan_fourdigit=="",edit_loan_statement==null || edit_loan_statement=="",
                edit_loan_opendate==null || edit_loan_opendate=="",edit_loan_status==null || edit_loan_status=="")
            {
                alert("Please Fill All Required Field");
                return false;
            }
            else{
                $.ajax({
                    url:  "{{ route('updateAdminLoan') }}",
                    type: "post",
                    data: {
                            edit_types_of_loan: edit_types_of_loan,
                            edit_loan_nick_name: edit_loan_nick_name,
                            edit_loan_fourdigit: edit_loan_fourdigit,
                            edit_loan_statement: edit_loan_statement,
                            edit_loan_opendate: edit_loan_opendate,
                            edit_loan_status: edit_loan_status,
                            edit_loan_closedate: edit_loan_closedate,
                            edit_loan_notes: edit_loan_notes,
                            edit_loan_admin_id: edit_loan_admin_id,
                            editloanid: editloanid,
                    },
                    dataType: "json",
                    success: function(response){
                        $('#editAdminLoan').modal('hide');
//                            console.log(response);return;
                        if (response['data'] == '1'){
                            $('.recordLoanUpdate').text(response['message']).show().fadeOut(5000);
                            $("#addLoanTable").load(" #addLoanTable");
                        }

                    }
                });
            }
        });
        
    function isNumberKey(evt){
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }
    </script>
    <script>
        
        function getAdminBanking(id){
        $.ajaxSetup({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
        });
        $.ajax({
        type: "post",
                url: "{{ route('editAdminBanking') }}",
                data: {id:id},
                success: function(data)
                {
                    $('#edit_admin_id').val(data['admin_id']);
                    $("#edit_bank_name option[value='"+data['bank_name']+"']").prop("selected", true);
                    $('#edit_nick_name').val(data['nick_name']);
                    $('#edit_fourdigit').val(data['fourdigit']);
                    $("#edit_statement option[value='"+data['statement']+"']").prop("selected", true);
                    $("#edit_stubs option[value='"+data['stubs']+"']").prop("selected", true);
                    $('#edit_opendate').val(data['opendate']);
                    $("#edit_bankstatus option[value='"+data['bankstatus']+"']").prop("selected", true);
                    if(data['bankstatus'] =='Close')
                    {
                        $('#edit_closeDate').show();
                        $('#edit_closeNote').show();
                        $('#edit_openNote').hide();
                        $('#edit_banking_notes1').val(data['banking_notes']);
                    }else{
                        $('#edit_closeDate').hide();
                        $('#edit_closeNote').hide();
                        $('#edit_openNote').show();
                        $('#edit_banking_notes').val(data['banking_notes']);
                    }
                    $('#edit_closedate').val(data['closedate']);
                    $('#editbankingid').val(data['id']);
                    $('#editAdminBanking').modal('show');
                }
        });
        }
        
        function getAdminCreditCard(id){
        $.ajaxSetup({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
        });
        $.ajax({
        type: "post",
                url: "{{ route('editAdminCreditCard') }}",
                data: {id:id},
                success: function(data)
                {
                    $('#edit_card_admin_id').val(data['admin_id']);
                    $("#edit_card_bank_name option[value='"+data['card_bank_name']+"']").prop("selected", true);
                    $('#edit_card_nick_name').val(data['card_nick_name']);
                    $('#edit_card_fourdigit').val(data['card_fourdigit']);
                    $("#edit_card_statement option[value='"+data['card_statement']+"']").prop("selected", true);
                    $('#edit_card_opendate').val(data['card_opendate']);
                    $("#edit_card_bankstatus option[value='"+data['card_bankstatus']+"']").prop("selected", true);
                    if(data['card_bankstatus'] =='Close')
                    {
                        $('#editCardCloseDate').show();
                        $('#edit_card_closedate').val(data['card_closedate']);
                    }
                    $('#edit_card_notes').val(data['card_notes']);
                    $('#editcreditcardid').val(data['id']);
                    $('#editAdminCreditCard').modal('show');
                }
        });
        }
        
        function getAdminLoan(id){
        $.ajaxSetup({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
        });
        $.ajax({
        type: "post",
                url: "{{ route('editAdminLoan') }}",
                data: {id:id},
                success: function(data)
                {
                    $('#edit_loan_admin_id').val(data['admin_id']);
                    $("#edit_types_of_loan option[value='"+data['types_of_loan']+"']").prop("selected", true);
                    $('#edit_loan_nick_name').val(data['loan_nick_name']);
                    $('#edit_loan_fourdigit').val(data['loan_fourdigit']);
                    $("#edit_loan_statement option[value='"+data['loan_statement']+"']").prop("selected", true);
                    $('#edit_loan_opendate').val(data['loan_opendate']);
                    $("#edit_loan_status option[value='"+data['loan_status']+"']").prop("selected", true);
                    if(data['loan_status'] =='Close')
                    {
                        $('#editLoanCloseDate').show();
                        $('#edit_loan_closedate').val(data['loan_closedate']);
                    }
                    $('#edit_loan_notes').val(data['loan_notes']);
                    $('#editloanid').val(data['id']);
                    $('#editAdminLoan').modal('show');
                }
        });
        }
        
        function getAdminNotesheet(id){
        $.ajaxSetup({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
        });
        $.ajax({
        type: "post",
                url: "{{ route('editAdminNotesheet') }}",
                data: {id:id},
                success: function(data)
                {
                $('#editsubject').val(data['subject']);
                $('#editadminnotes').val(data['notes']);
                $('#editnoteid').val(data['id']);
                $('#editAdminNote').modal('show');
                }
        });
        }
        $('.close-btn').click(function(e) {

        $('.close-modal').hide();
        e.preventDefault();
        });
    </script>
    
<script type="text/javascript">
$(function() {
    $(document).on("click",".date_Picker",function(){        
         $(this).datepicker({                        
            changeMonth: true,
            changeYear: true,
            format: 'mm/dd/yyyy'                       
          }).datepicker("show");
    });
    });
    
    $('#bankstatus').on('change', function()
        {   
             //otherid,insurancecompanyid,employeeuserid,vendorid
             //Client,EE-User,Vendor,Other
             var thisss=$('#bankstatus').val();
             if(thisss =='Close')
             {
                 $('#closeDate').show();
                 $('#closeNote').show();
                 $('#openNote').hide();
             }else{
                 $('#closeDate').hide();
                 $('#closeNote').hide();
                 $('#openNote').show();
             }
         });
    $('#edit_bankstatus').on('change', function()
        {   
             //otherid,insurancecompanyid,employeeuserid,vendorid
             //Client,EE-User,Vendor,Other
             var thisss=$('#edit_bankstatus').val();
             if(thisss =='Close')
             {
                 $('#edit_closeDate').show();
                 $('#edit_closeNote').show();
                 $('#edit_openNote').hide();
             }else{
                 $('#edit_closeDate').hide();
                 $('#edit_closeNote').hide();
                 $('#edit_openNote').show();
             }
         });
         
    $('#card_bankstatus').on('change', function()
        {   
             //otherid,insurancecompanyid,employeeuserid,vendorid
             //Client,EE-User,Vendor,Other
             var thisss=$('#card_bankstatus').val();
             if(thisss =='Close')
             {
                 $('#cardCloseDate').show();
             }else{
                 $('#cardCloseDate').hide();
             }
         });
    
    $('#edit_card_bankstatus').on('change', function()
        {   
             //otherid,insurancecompanyid,employeeuserid,vendorid
             //Client,EE-User,Vendor,Other
             var thisss=$('#edit_card_bankstatus').val();
             if(thisss =='Close')
             {
                 $('#editCardCloseDate').show();
             }else{
                 $('#editCardCloseDate').hide();
             }
         });
    $('#loan_status').on('change', function()
        {   
             //otherid,insurancecompanyid,employeeuserid,vendorid
             //Client,EE-User,Vendor,Other
             var thisss=$('#loan_status').val();
             if(thisss =='Close')
             {
                 $('#loanCloseDate').show();
             }else{
                 $('#loanCloseDate').hide();
             }
         });
</script>



    @endsection()