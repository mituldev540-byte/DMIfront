@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style>
    .tab-pane {
        padding: 15px 15px 10px 15px;
    }

    .error {
        color: #fb3b37 !important;
        font-weight: 700 !important;
        text-align: left !important;
    }

    .error.form-control {
        border-color: #fb3b37;
    }
    @media (max-width:991px) {
        .form-tab label{padding-left: 15px;}
    }
    @media (max-width: 480px) {
        .form-tab {margin-bottom: 0px;}
    }
</style>

<section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{url('/Ganesh-Admin/country#state')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">State / Add</h3>
      </div>
   </div>
</section>
<div class="main">
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="container-fluid">
            <div class="panel">
                <div class="panel-heading">
                    <div id="exTab2" class="tab-form box-header">
                        <!--                                 <ul class="nav nav-tabs nav-justified">
                                    <li class="active"><a href="#1" data-toggle="tab">Bank Info</a></li>
                                    <li><a href="#2" data-toggle="tab">Branch Info</a></li>
                                 </ul>-->

                        <form role="form" method="post" id="saveBank" action="{{route('state.store')}}">
                            {{csrf_field()}}
                            <div class="tab-content">
                                <input type="hidden" class="form-control" name="random" value="{{time().'-'.rand(9999,1000)}}">

                                <div class="form-tab {{ $errors->has('bankname') ? ' has-error' : '' }}">
                                    <label class="col-md-4">Country : <span class="star-required"></span></label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <select name="countrycode" id="countrycode" data-country="" class="form-control" placeholder="State" required>
                                                    <option value="">Select Country</option>
                                                    @foreach($countryaster as $clist)
                                                    <option value="{{$clist->code}}">{{$clist->code}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-1 purchase_estimate_date-asteriskcountrycode error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-tab {{ $errors->has('bankaddress') ? ' has-error' : '' }}">
                                    <label class="col-md-4">State Name : <span class="star-required"></span></label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <input type="text" class="form-control" name="state_name" id="state_name" placeholder="Enter State Name" required>
                                                <!--@if ($errors->has('bankaddress'))-->
                                                <!--<span class="help-block">-->
                                                <!--<strong>{{ $errors->first('bankaddress') }}</strong>-->
                                                <!--</span>-->
                                                <!--@endif-->
                                            </div>
                                            <div class="col-lg-1 purchase_estimate_date-asteriskstate_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-tab {{ $errors->has('routingnumber') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                    <label class="col-md-4">State Code : <span class="star-required"></span></label>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <input type="text" class="form-control" id="state_code" name="state_code" maxlength="3" placeholder="Enter State Code" required>
                                                <!--@if ($errors->has('routingnumber'))-->
                                                <!--<span class="help-block">-->
                                                <!--<strong>{{ $errors->first('routingnumber') }}</strong>-->
                                                <!--</span>-->
                                                <!--@endif-->
                                                <div class="telError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                            </div>
                                            <div class="col-lg-1 purchase_estimate_date-asteriskstate_code error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                        </div>
                                    </div>
                                </div>
                                </div></div>
                                <div class="modal-footer"style="">
                                    <div class="col-xs-12">
                                        <div class="btn-box">
                                            <ul>
                                                <li><button type="submit" class="btn_new_save" id="primary1">Save</button></li>
                                                <li><a href='{{url('/Ganesh-Admin/country#state')}}' class="btn_new_cancel"> Cancel </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="form-tab-button">
                                    <div class="col-md-7 col-md-offset-3">
                                        <div class="row">
                                            <div class="col-md-8">

                                                <div class="btn-box">
                                                    <ul>
                                                        <li><button type="submit" class="primary1 btn-primary1 btn_new_save" id="primary1" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                                                        <li><a href='{{url('/Ganesh-Admin/country#state')}}' class="btn_new_cancel" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;"> Cancel </a></li>
                                                    </ul>
                                                </div>
                                        </div>
                                    </div>
                                        
                                    </div>
                                </div> -->
                        </form>

                   

                

            </div>
        </div>
    </div>

</div>



<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#saveBank').validate({ // initialize the plugin
            rules: {
                bankname: {
                    required: true,
                },
                bankaddress: {
                    required: true,
                },
                routingnumber: {
                    required: true,
                    number: true,
                },
                bankwebsite: {
                    required: true,
                },
                contactnumber: {
                    required: true,
                },
            },
            messages: {
                bankname: {
                    required: "The bankname field is required.",
                },
                bankaddress: {
                    required: "The bankaddress field is required.",
                },
                routingnumber: {
                    required: "The routingnumber field is required.",
                    pattern: "Please enter numbers only",
                },
                bankwebsite: {
                    required: "The bankwebsite field is required.",
                },
                contactnumber: {
                    required: "The contactnumber field is required.",
                },
            },
        });
    });
</script>
<script type="text/javascript">
    function isNumberKey(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }
    $('#countrycode').change(function(e) {
        $('.purchase_estimate_date-asteriskcountrycode').hide();
    });
    $('#state_name').keyup(function(e) {
        $('.purchase_estimate_date-asteriskstate_name').hide();
    });
    $('#state_code').keyup(function(e) {
        $('.purchase_estimate_date-asteriskstate_code').hide();
    });
</script>
@endsection()