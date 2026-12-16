@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>
   .panel .panel-body {

      padding: 0px !important;

   }
   @media (max-width:991px) {
        .form-tab label{padding-left: 15px;}
    }
</style>

<section class="content-header">
   <div class="row">
      <div  class="pull-left" style="padding-left:15px;">
            <a href="{{url('/Ganesh-Admin/country#County')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">County/Add</h3>
      </div>
   </div>
</section>

<div class="main">

   <!-- MAIN CONTENT -->

   <div class="main-content">

      <div class="container-fluid">

         <div class="panel">

            <div class="panel-heading">

               <div class="box-header">

                  <div class="col-md-12" style="padding-bottom:10px !important;">

                     <form method="post" action="{{route('taxstate.store')}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">

                        {{csrf_field()}}

                        <div class="form-group {{ $errors->has('state') ? ' has-error' : '' }}">

                           <label class="control-label col-md-4">State :</label>

                           <div class="col-md-4">

                              <select name="state" id="state" class="form-control fsc-input">

                                 <option value="">---Select State---</option>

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

                           <div class="col-lg-1 purchase_estimate_date-asteriskstate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group {{ $errors->has('county') ? ' has-error' : '' }}">

                           <label class="control-label col-md-4">County Name :</label>

                           <div class="col-md-4">

                              <input type="text" name="county" id="county" class="form-control" placeholder="County Name" />

                              @if ($errors->has('county'))

                              <span class="help-block">

                                 <strong>{{ $errors->first('county') }}</strong>

                              </span>

                              @endif

                           </div>

                           <div class="col-lg-1 purchase_estimate_date-asteriskcounty error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group {{ $errors->has('countycode') ? ' has-error' : '' }}">

                           <label class="control-label col-md-4">County Code :</label>

                           <div class="col-md-4">

                              <input type="text" name="countycode" id="countycode" class="form-control " placeholder="County Code" />

                              @if ($errors->has('countycode'))

                              <span class="help-block">

                                 <strong>{{ $errors->first('countycode') }}</strong>

                              </span>

                              @endif

                           </div>

                           <div class="col-lg-1 purchase_estimate_date-asteriskcountycode error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group {{ $errors->has('type') ? ' has-error' : '' }}">

                           <label class="control-label col-md-4">Type :</label>

                           <div class="col-md-4">

                              <input type="text" name="type" id="type" readonly value="County" class="form-control num" placeholder="Type" />

                              @if ($errors->has('type'))

                              <span class="help-block">

                                 <strong>{{ $errors->first('type') }}</strong>

                              </span>

                              @endif

                           </div>

                        </div>

                        <!--	          <div class="form-group {{ $errors->has('rate') ? ' has-error' : '' }}">

                     <label class="control-label col-md-4">Rate :</label>

                     <div class="col-md-4">

                        <input type="text" name="rate" id="rate" class="form-control "  placeholder="Rate" /> 

                        @if ($errors->has('rate'))

                        <span class="help-block">

                        <strong>{{ $errors->first('rate') }}</strong>

                        </span>

                        @endif

                     </div>

                  </div>-->


                        <div class="modal-footer" style="padding-bottom: 0;">
                           <div class="col-xs-12">
                                 <div class="btn-box">
                                    <ul style="margin-bottom: 0;">
                                       <li><input class="primary1 btn-primary1 btn_new_save" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                       <li><a href='{{url('/Ganesh-Admin/country#County')}}' class="btn_new_cancel" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;"> Cancel </a></li>
                                    </ul>
                                 </div>
                           </div>
                        </div>
                        <!-- <div class="card-footer">

                           <div class="row">

                              <div class="col-md-4 col-md-offset-4">
                                 <div class="btn-box">
                                    <ul>
                                       <li><input class="primary1 btn-primary1 btn_new_save" type="submit" name="submit" value="save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"> </li>
                                       <li><a href='{{url('/Ganesh-Admin/country#County')}}' class="btn_new_cancel" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;"> Cancel </a></li>
                                    </ul>
                                 </div>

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

</div>

<script>
$('#state').change(function(e) {
      $('.purchase_estimate_date-asteriskstate').hide();
   });

$('#county').keyup(function(e) {
      $('.purchase_estimate_date-asteriskcounty').hide();
   });

$('#countycode').keyup(function(e) {
      $('.purchase_estimate_date-asteriskcountycode').hide();
   });
</script>



@endsection()