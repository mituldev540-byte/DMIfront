@extends('employee.employeelayouts.app')

@section('main-content')



<style>

   .form-check{width: 50%;float: left;}

</style>
<div class="main">

   <!-- Content Header (Page header) -->

   <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('employee/employeepolicy')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Insurance Policy</h3>
            </div>
        </div>
    </section>

   <!-- Main content -->

   <section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

                  <div class="col-md-12">

                  <form method="post" action="{{route('employeepolicy.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

                     {{csrf_field()}}

                     <div class="form-group {{ $errors->has('country') ? ' has-error' : '' }}">
                <label class="control-label col-md-3">Country:</label>
                <div class="col-lg-6 col-md-8">
                    <select name="country" id="country" class="form-control" required>
                        <option value="">Select</option>
                        @foreach($countryNames as $country)
                            <option value="{{ $country->name }}" data-code="{{ $country->code }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('country'))
                        <span class="help-block">
                            <strong>{{ $errors->first('country') }}</strong>
                        </span>
                    @endif
                </div>
                <div class="col-lg-1 purchase_estimate_date-asteriskcountry error" style="color:red;padding: 0px;">
                    <i class="fa fa-asterisk"></i>
                </div>
            </div>

            <!-- State Dropdown -->
            <div class="form-group {{ $errors->has('state') ? ' has-error' : '' }}">
                <label class="control-label col-md-3">State:</label>
                <div class="col-lg-6 col-md-8">
                    <select name="state" id="state" class="form-control" required>
                        <option value="">Select</option>
                        @foreach($stateNames as $state)
                            <option value="{{ $state->code }}">{{ $state->code }}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('state'))
                        <span class="help-block">
                            <strong>{{ $errors->first('state') }}</strong>
                        </span>
                    @endif
                </div>
                <div class="col-lg-1 purchase_estimate_date-asteriskstate error" style="color:red;padding: 0px;">
                    <i class="fa fa-asterisk"></i>
                </div>
            </div>

            <!-- Country Code Field -->
            <div class="form-group {{ $errors->has('code') ? ' has-error' : '' }}">
                <label class="control-label col-md-3" for="code"></label>
                <div class="col-lg-6 col-md-8">
                    <input type="hidden" name="code" id="code" class="form-control" readonly>
                    @if ($errors->has('code'))
                        <span class="help-block">
                            <strong>{{ $errors->first('code') }}</strong>
                        </span>
                    @endif
                </div>
            </div>
            
                  <div class="form-group{{ $errors->has('policy_name') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3" for="policy_name">Policy Name : <span style="color: red;"></span></label>
                     <div class="col-lg-6 col-md-8">
                        <input name="policy_name" type="text" id="policy_name" class="form-control" autocomplete="off" required>
                        <!-- <span class="text-danger" style="position: absolute;margin-left: 615px;margin-top: -17px;color: red;">*</span> -->
                        @if ($errors->has('policy_name'))
                        <span class="help-block">
                           <strong>{{ $errors->first('policy_name') }}</strong>
                        </span>
                        @endif
                     </div>
                     <div class="col-lg-1 purchase_estimate_date-asteriskpolicy_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                  </div>   

                     <div class="form-group">

                        <label class="control-label col-md-3">Policy Details :</label>

                        <div class="col-lg-6 col-md-8">

                           <input name="policy_details" type="text" id="policy_details" class="form-control" autocomplete="off">       

                        </div>

                     </div>

                     <div class="card-footer">

                        <div class="form-group">
                           <div class="col-lg-6 col-md-8 col-md-offset-3" >
                              <div class="btn-box">
                                 <ul>
                                    <li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;"></li>
                                    <li><a class="btn_new_cancel" href="{{url('employee/employeepolicy')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> </li>
                                 </ul>
                              </div>
                           </div>
                        </div>

                     </div>



                  </form>

               </div>

            </div>

         </div>

      </div>

   </section>

   <script>
        document.addEventListener('DOMContentLoaded', function() {
            var countrySelect = document.getElementById('country');
            var codeInput = document.getElementById('code');

            countrySelect.addEventListener('change', function() {
                var selectedOption = countrySelect.options[countrySelect.selectedIndex];
                var countryCode = selectedOption.getAttribute('data-code');
                codeInput.value = countryCode;
            });
        });
    </script>

<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#country').change(function() {
            var selectedCountry = $(this).val();
            var countryCode = $(this).find(':selected').data('code');
            $('#code').val(countryCode);

            // Clear previous state options
            $('#state').empty().append('<option value="">---Select State---</option>');

            // Example states for each country
            var states = {
                'India': ['AP', 'MH', 'DL', 'TN', 'KA'],
                'USA': ['AK', 'AS', 'AZ', 'AR', 'CA'],
                'Afghanistan': ['BDS', 'BDG', 'BGL', 'BAM', 'DAY']
            };

            if (states[selectedCountry]) {
                $.each(states[selectedCountry], function(index, value) {
                    $('#state').append('<option value="' + value + '">' + value + '</option>');
                });
            }
        });
    });
</script> -->


   <script>

$('#country').change(function(e) {
      $('.purchase_estimate_date-asteriskcountry').hide();
   });      
$('#state').change(function(e) {
      $('.purchase_estimate_date-asteriskstate').hide();
   });      
$('#policy_name').keyup(function(e) {
      $('.purchase_estimate_date-asteriskpolicy_name').hide();
   });      

</script>




@endsection()



