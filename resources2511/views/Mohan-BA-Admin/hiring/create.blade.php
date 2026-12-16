@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
@endphp
<style>

    .error{

        color: #fb3b37;

    }

    .error.form-control {

        border-color: #fb3b37;

    }

    .Req_S {

    color: red;

}
.datepicker {
	padding: 4px;
	-webkit-border-radius: 4px;
	-moz-border-radius: 4px;
	border-radius: 0px !important;
	direction: ltr;
}
@media  (max-width:991px) {
   .form-horizontal .form-group { margin: 0;}
   .col-md-1 {padding-left: 15px !important;	margin-top: 5px;}
}
@media (max-width:767px) {
   .col-xs-4 {
      width: 100%;
      padding-bottom: 5px;
   }
}
@media (max-width:420px) {
   .panel-body {
      /* margin-top: 220px !important; */
      margin-top: 0px !important;
   }
}
@media only screen and (min-width: 421px) and (max-width: 768px) {
  .panel-body {
    /* margin-top: 140px !important; */
    margin-top: 0px !important;
  }
}
@media (max-width:400px) {
   .col-xs-4,.col-xs-5,.col-xs-6{width: 100%;}
}

</style>

<section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{ route('hiring.index') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">New Hiring</h3>
      </div>
   </div>
</section>




<!-- MAIN -->
<div class="main-content">
      <div class="">

       <div class="container-fluid">

      <div class="panel">

         <div class="panel-body">

             <div class="box-header">

             

            </div>

            <div class="card-body">

               <form method="post" action="{{route('hiring.store')}}" class="form-horizontal" id="content" enctype="multipart/form-data">

                	{{csrf_field()}}

<div class="form-group">

                     <label class="control-label col-md-3">Posting Date :</label>
                     <div class="col-lg-6 col-md-8">
                        <div class="row">

                           <div class="col-md-4">
      
                                 <input name="postdate" type="text" id="date1" value="{{date('m/d/Y')}}" class="form-control datepicker opendate"> 
      
                           </div>
                        </div>
                     </div>


                  </div>

                  <div class="form-group {{ $errors->has('position_name') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">Position Name :</label>
                     <div class="col-lg-6 col-md-8">
                        <div class="row">

                           <div class="col-md-12">
                     
                              <input name="position_name" type="text" id="position_name" class="form-control">	
                     
                                       @if ($errors->has('position_name'))
                     
                                    <span class="help-block">
                     
                                       <strong>{{ $errors->first('position_name') }}</strong>
                     
                                    </span>
                     
                                 @endif				
                     
                           </div>
                        </div>
                     </div>

                        <div class="col-lg-1 purchase_estimate_date-asteriskposition_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                  </div>

                   <div class="form-group {{ $errors->has('city') ? ' has-error' : '' }}">

                     <label class="control-label col-md-3">City / Country / State: </label>

                     <div class="col-lg-6 col-md-8">
                        <div class="row">
                                 <div class="col-md-4 col-xs-4">
                                    <input name="city" type="text" id="city" class="form-control"> 
                                    @if ($errors->has('city'))
                                          <span class="help-block">
                                             <strong>{{ $errors->first('city') }}</strong>
                                          </span>
                                       @endif				
                              </div>
                              <div class="col-md-4 col-xs-4">
                                    <select name="country" class="form-control bfh-countries" id="countries_states1" data-country="USA">
                                       </select>
                                 </div>
                              <div class="col-md-4 col-xs-4">
                                       <select name="state" id="stateId" class="form-control fsc-input bfh-states" data-country="countries_states1" data-state="GA">
                                          <option value="">State</option>
                                       </select>
                              </div>
                        </div>
                     </div>
                  <div class="col-lg-1 purchase_estimate_date-asteriskcountries_states1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                  </div>

                  <div class="form-group {{ $errors->has('type') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Job Type :</label>
                     <div class="col-lg-6 col-md-8">
                        <div class="row">
                           <div class="col-md-4">
                                 <select name="type" id="type" class="form-control fsc-input">
                                    <option value="">Select Post Type</option>
                                    <option value="Full Time">Full Time</option>
                                    <option value="Part Time">Part Time</option>
                                 </select>
                                  @if ($errors->has('type'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('type') }}</strong>
                                    </span>
                                 @endif
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-1 purchase_estimate_date-asterisktype error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                  </div>

                  <div class="form-group">

                     <label class="control-label col-md-3">Description :</label>

                     <div class="col-lg-6 col-md-8">

                           <textarea id="editor1" name="description" rows="10" cols="80"></textarea>

                     </div>

                  </div>

                  <div class="form-group">

                     <label class="control-label col-md-3"></label>

                     <div class="col-md-8">

                           <input name="link" type="hidden" id="link" class="form-control" value="{{route('hiring.create')}}"> 

                     </div>

                  </div>

                  <div class="card-footer">
                     <div class="form-group">
                        <div class="col-xs-12">
                           <div class="btn-box">
                              <ul>
                                 <li><input class="btn_new_save" type="submit"  value="Save"></li>
                                 <li><a class="btn_new_cancel" href="{{route('hiring.index')}}">Cancel</a></li>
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

   </div>
   </div>
 

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>      

<script>

    function truncateDate(date) {

  return new Date(date.getFullYear(), date.getMonth(), date.getDate());

}

$(document).ready(function(){

    var dateInput = $('input[name="postdate"]'); 

    var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';

    dateInput.datepicker({

    format: 'mm/dd/yyyy',

    container: container,

    todayHighlight: true,

    autoclose: true,

    startDate: truncateDate(new Date())

  });

     $('#content').validate({ // initialize the plugin

        rules: {

            position_name: {

                required: true,

            },

            city:{

                required : true,

            },

            type:{

                required : true,

            },

        },

        messages: {

            position_name:{

                required : "Position Name field is required",

            },

            city:{

                required : "City field is required",

            },

            type:{

                required : "Job Type field is required",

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

    $('input').on('keyup',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      

      if(input)

      {

         if(name == 'city' || name == 'state' || name == 'country')

         {

            var city = $('#city').val();

            var state = $('#stateId').val();

            var country = $('#countries_states1').val();

            if(city !== '' && state !== null && country !== null)

            {

               $(this).parent().parent().find('.Req_S').hide();

            }

            else

            {

               $(this).parent().parent().find('.Req_S').show();

            }

         }

         else

         {

            $(this).parent().parent().find('.Req_S').hide();

         }

      }

      else

      {

         if(name == 'city' || name == 'state' || name == 'country')

         {

            $(this).parent().parent().find('.Req_S').show();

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

   $('select').on('change',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      if(input)

      {

         if(name == 'state' || name == 'country')

         {

            var city = $('#city').val();

            var state = $('#stateId').val();

            var country = $('#countries_states1').val();

            if(city !== '' && state !== null && country !== null)

            {

               $(this).parent().parent().find('.Req_S').hide();

            }

            else

            {

               $(this).parent().parent().find('.Req_S').show();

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

});

$('#position_name').keyup(function(e) {
      $('.purchase_estimate_date-asteriskposition_name').hide();
   });
$('#city').change(function(e) {
      $('.purchase_estimate_date-asteriskcountries_states1').hide();
   });
$('#type').change(function(e) {
      $('.purchase_estimate_date-asterisktype').hide();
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

   document.getElementById('date1').addEventListener('input', function (e) {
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

@endsection()



