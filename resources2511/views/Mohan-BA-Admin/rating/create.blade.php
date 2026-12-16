@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
    .has-error .form-control {
        border-color: #fb3b37;
    }
    .has-error .help-block {
       color: #fb3b37;
    }
    .error{
        color: #fb3b37 !important;
        font-weight: 700 !important;
        text-align: left !important;
    }
    .error.form-control {
        border-color: #fb3b37;
    }

    @media (max-width:991px) {
        .form-horizontal .form-group {margin-left: 0;margin-right: 0;}
    }

</style>
    

    <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/rating')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Rating Company</h3>
      </div>
   </div>
</section>
<div class="main">
    <!-- MAIN CONTENT -->
    <div class="main-content">
    <div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

                <div class="col-md-12">	
                        <form method="post" action="{{route('rating.store')}}" class="form-horizontal" id="RatingForm"
                            name="RatingForm" enctype="multipart/form-data">
                            {{csrf_field()}}
                            <div class="form-group {{ $errors->has('company_name') ? ' has-error' : '' }}">
                                <label class="control-label col-md-4">Company Name : <span
                                        class="star-required"></span></label>
                                <div class="col-lg-5 col-md-7">
                                    <input name="company_name" type="text" id="company_name" class="form-control" required>
                                    @if ($errors->has('company_name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('company_name') }}</strong>
                                    </span>
                                    @endif
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskcompany_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group {{ $errors->has('website') ? ' has-error' : '' }}">
                                <label class="control-label col-md-4">Website : <span
                                        class="star-required"></span></label>
                                <div class="col-lg-5 col-md-7">
                                    <input name="website" type="text" id="website" class="form-control" required>
                                    @if ($errors->has('website'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('website') }}</strong>
                                    </span>
                                    @endif
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskwebsite error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group {{ $errors->has('telephone') ? ' has-error' : '' }}">
                                <label class="control-label col-md-4">Telephone : <span
                                        class="star-required"></span></label>
                                <div class="col-lg-5 col-md-7">
                                    <input name="telephone" type="type" id="telephone" class="form-control" required>
                                    @if ($errors->has('telephone'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('telephone') }}</strong>
                                    </span>
                                    @endif
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asterisktelephone error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-xs-12">
                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                            <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/rating')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="card-footer">
                                <div class="col-lg-6 col-md-8 col-md-offset-3">
                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                            <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/rating')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a></li>
                                        </ul>
                                    </div>
                                </div>
                                
                            </div> -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#telephone').mask("(999) 999-9999");
        $('#RatingForm').validate({ // initialize the plugin
        rules: {
         company_name: {
            required: true
         },
            website: {
                required: true,
                url: true
            },
            telephone: {
                required: true,
                pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/
            }
        },
        messages: {
            company_name:{
                required : "The company name field is required.",
            },
            website :{
                 required : "The Website field is required.",
                 url: "Please enter valid url"
            },
            telephone:{
                required : "The telephone field is required.",
                pattern: "Please enter numbers only",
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
    $('#company_name').keyup(function(e) {
        $('.purchase_estimate_date-asteriskcompany_name').hide();
    });
    $('#website').keyup(function(e) {
        $('.purchase_estimate_date-asteriskwebsite').hide();
    });
    $('#telephone').keyup(function(e) {
        $('.purchase_estimate_date-asterisktelephone').hide();
    });
</script>
    @endsection()