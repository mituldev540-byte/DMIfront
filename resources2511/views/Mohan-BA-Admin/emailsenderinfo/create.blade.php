@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
    .main-content {
        padding: 10px 0;
    }
    input#customize_date {
        width: 20px;
        height: 20px;
        position: absolute;
    }
</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <!-- <section class="content-header">
              <h1></h1>
      </section> -->

      <section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{ url('Ganesh-Admin/Emailsenderinfo') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Email Sender Info</h3>
      </div>
   </div>
</section>
    <div class="main-content">
        <div class="container-fluid">

            <div class="panel">
                <div class="panel-heading">
                <!-- <div class="panel-heading">
                    <h3 class="panel-title">Add Holidays</h3>
                </div> -->

         <div class="">
                <div class="box-header">
               <div class="col-md-12">
               <form method="post" id="registrationForm" action="{{route('emailsenderinfo.store')}}"
                            class="form-horizontal" name="clientname" enctype="multipart/form-data">
                            {{csrf_field()}}
                            <div id="smartwizard" class="service_div"   >
                  <div class="form-body">
                                    <div id="error"></div>
                                   
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label  col-md-4">Sender Email : <span class="required">  </span></label>
                                                    <div class="col-md-4">
                                                        <input type="email" class="form-control" id="sendermail"  name="sendermail" placeholder="Sender Email" required>
                                                            <p style="color:#000 !important; margin-bottom:0 !important;"></p>
                                                        <div class="row">
                                                            <div class="col-md-12"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asterisksendermail error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label  col-md-4">Receiver Email : <span class="required">  </span></label>
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control" id="receiveremail"  name="receiveremail" placeholder="Receiver Email" >
                                                            <p style="color:#000 !important; margin-bottom:0 !important;"></p>
                                                        <div class="row">
                                                            <div class="col-md-12"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label  col-md-4">Subject : <span class="required">  </span></label>
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control" id="subject"  name="subject" placeholder="Subject" required>
                                                            <p style="color:#000 !important; margin-bottom:0 !important;"></p>
                                                        <div class="row">
                                                            <div class="col-md-12"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asterisksubject error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>
                                
                                </div>
                  
	         
                        <div class="card-footer">
                        <div class="row">

                            <div class="col-xs-12">
                                <div class="btn-box">
                                    <ul>
                                        <li><input class="btn_new_save" type="submit" name="submit" value="save"></li>
                                        <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/Emailsenderinfo')}}">Cancel</a> </li>
                                    </ul>
                                </div>
                            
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
      </div>
   </div>
</div>
<script>
$('#receiveremail').keyup(function(e) {
        $('.purchase_estimate_date-asteriskreceiveremail').hide();
    });
$('#subject').keyup(function(e) {
        $('.purchase_estimate_date-asterisksubject').hide();
    });
$('#sendermail').keyup(function(e) {
        $('.purchase_estimate_date-asterisksendermail').hide();
    });

</script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>

@endsection() 
<style>
    input.btn.btn-primary.icon-btn {
    border: 0.6px solid #0F2A70 !important;border-radius: 11px !important;
    background: linear-gradient(180deg, #9DD7FF 0%, #426BB3 100%) !important;
}
    .btn-primary { border: 0.6px solid #0F2A70;background: linear-gradient(180deg, #9DD7FF 0%, #426BB3 100%); }
    </style>

