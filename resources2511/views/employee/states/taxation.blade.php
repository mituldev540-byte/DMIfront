@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style type="text/css">

div.dataTables_wrapper div.dataTables_info {
    padding-top: 8px;
    margin-left: 50px;
    white-space: nowrap;
}

   .dataTables_length, .dataTables_info {
    width: 27% !important;
    display: inline-block;
}
.pagination>li:first-child>a, .pagination>li:first-child>span {
    margin-left: 421px;
    border-top-left-radius: 4px;
    border-bottom-left-radius: 4px;
}
ul.curency li {
    border: 1px solid;
    padding: 5px 10px 14px;
    margin-bottom: 7px;
    list-style: none;
    font-size: 14px !important;
}
.main-header{max-height: unset;}
.error {color: red;}
.dataTables_filter {
	width: 40%;
	float: left;
	margin-top: 0px;
	margin-bottom: 5px;
}
@media (max-width:991px) {
   .error{padding-left: 15px !important; margin-top: 10px;}
}

</style>
<script type="text/javascript">
   $(document).ready(function() {
      $("#businessname").validate({
         rules: {
            authority_name: "required",
            short_name: "required",
            //type_of_tax: "required",
            telephone: "required",
            address: "required",
            city: "required",
            state: "required",
            zip: "required",
            website: "required",
            website_link_name: "required",
            website_link: "required"
         },
         // Specify validation error messages
         messages: {
            authority_name: "Please add authority name.",
            short_name: "Please add short name.",
            //type_of_tax: "Please add type of tax.",
            telephone: "Please add telephone.",
            address: "Please add address.",
            city: "Please add city.",
            state: "Please add state.",
            zip: "Please add zip.",
            website: "Please add website.",
            website_link_name: "Please add website link name.",
            website_link: "Please add website link."
         },
         submitHandler: function(form) {
            form.submit();
         }
      });
   });
</script>
<div class="main">

       <section class="content-header">

         <h1>Add Taxation Filing Due Date</h1>

    </section>
   <section class="content">
      <div class="row">
         <div class="col-md-12">
            <div class="box box-success">
               <div class="card"    style=" background-color: #fff;margin-bottom: 30px;border: 1px solid #29abe2;">
                  <div class="card-body" style="margin-top: 10px;">
                     <section class="content">


                        <form method="post" action="{{route('taxation.store')}}" class="form-horizontal" id="taxations" name="taxations" enctype="multipart/form-data">
                           {{csrf_field()}}

                           @php
                           $typeoftaxation =  DB::table('typeoftaxation')->get();
                           @endphp
                           <div class="form-group {{ $errors->has('typeoftaxation') ? ' has-error' : '' }}">
                              <label class="control-label col-md-4">Type of Taxation : <span class="star-required"></span></label>
                              <div class="col-lg-5 col-md-5">
                                 <select name="typeoftaxation" id="typeoftaxation" class="form-control fsc-input" required>
                                 <option value="">Select</option>
                                 @foreach($typeoftaxation as $typeoftaxation)
                                    <option value="{{$typeoftaxation->id}}" id="per_{{$typeoftaxation->id}}" >{{$typeoftaxation->typeoftaxation}}</option>
                                 @endforeach
                                 </select>
                                 @if ($errors->has('typeoftaxation'))
                                 <span class="help-block">
                                    <strong>{{ $errors->first('typeoftaxation') }}</strong>
                                 </span>
                                 @endif
                              </div>
                              <div class="col-lg-1 col-xs-1   purchase_estimate_date-asterisktypeoftaxation error" style="color:red;padding: 0px;width: 26px !important;"> <i class="fa fa-asterisk "></i> </div>
                               <div class="col-md-2 col-sm-2" style="right: 80px;position: unset !important;">
                                 <a href="#" data-toggle="modal" data-target="#addservice" class="redius"><i class="fa fa-plus"></i></a>
                                 <a href="#" data-toggle="modal" data-target="#listservice" class="redius">
                                    <i class="fa fa-minus"></i>
                                 </a>      
                              </div>
                           </div>
                           <div class="form-group {{ $errors->has('typeoftaxation') ? ' has-error' : '' }}">
                              <label class="control-label col-md-4">State : <span class="star-required"></span></label>
                              <div class="col-lg-5 col-md-7">
                                 <select name="state" id="state" class="form-control fsc-input" required>
                                    <option value="">State</option>
                                    <option value="AL">AL</option>
                                    <option value="AK">AK</option>
                                    <option value="AS">AS</option>
                                    <option value="AZ">AZ</option>
                                    <option value="AR">AR</option>
                                    <option value="AF">AF</option>
                                    <option value="AA">AA</option>
                                    <option value="AC">AC</option>
                                    <option value="AE">AE</option>
                                    <option value="AM">AM</option>
                                    <option value="AP">AP</option>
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
                              <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskstate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                           </div>
                           <div class="form-group {{ $errors->has('typeoftaxation') ? ' has-error' : '' }}">
                              <label class="control-label col-md-4">Period: <span class="star-required"></span></label>
                              <div class="col-lg-5 col-md-7 ">
                                 <select name="period" id="period" class="form-control fsc-input periods" required>
                                    <option value="">Service Period</option>
                                    <option value="10">Monthly</option>
                                    <option value="4">Quarterly</option>
                                    <option value="7">Annually</option>
                                 </select>
                                 @if ($errors->has('period'))
                                 <span class="help-block">
                                    <strong>{{ $errors->first('period') }}</strong>
                                 </span>
                                 @endif
                              </div>
                              <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskperiod error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                           </div>
                           <div class="form-group {{ $errors->has('typeoftaxation') ? ' has-error' : '' }}">
                              <label class="control-label col-md-4">Due Date : <span class="star-required"></span></label>
                              <div class="col-lg-5 col-md-7">
                                 <input type="text" name="duedate" id="duedate" class="form-control" required />
                                 @if ($errors->has('duedate'))
                                 <span class="help-block">
                                    <strong>{{ $errors->first('duedate') }}</strong>
                                 </span>
                                 @endif
                              </div>
                              <div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskduedate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                           </div>
                           <div class="modal-footer">
                              <div class="col-xs-12">
                                    <div class="btn-box">
                                       <ul>
                                          <li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li></li>
                                          <li><a class="btn_new_cancel" href="{{url('employee/taxation')}}"style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                       </ul>
                                    </div>
                              </div>
                           </div>
                           
                        </form>

                     </section>
   <div class="modal fade" id="addservice" tabindex="-1" role="dialog" aria-labelledby="addtypeoftaxation" aria-hidden="true">
      <div class="modal-dialog" role="document" style="max-width:600px;">
         <div class="modal-content">
            <div class="modal-header">
               <h4 class="modal-title" id="addtypeoftaxation">Type of Taxation </h4>
               <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <form action="" method="post" id="taxation_ajax" >
               {{ csrf_field() }}
               <div class="modal-body" style="width:100%;">
                  <div class="col-md-12">
                     <input type="text" id="typeoftaxations" name="typeoftaxations" class="form-control"
                           placeholder="Type of Taxation"  style="margin-left: 2px;">
                  </div>
               </div>
               <div class="modal-footer">
                  <div class="col-xs-12">
                     <div class="btn-box">
                           <ul>
                              <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                              <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</button></li>
                           </ul>
                     </div>
                  </div>
               </div>
            </form>
         </div>
      </div>
   </div>
@php
$typeoftaxation =  DB::table('typeoftaxation')->get();
@endphp
<div class="modal fade" id="listservice" tabindex="-1" role="dialog" aria-labelledby="addtypeoftaxation" aria-hidden="true">
   <div class="modal-dialog" role="document"style="max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4
            class="modal-title" id="exampleModalLabel" style="display: inline">List Type of Taxation</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body" style="width:100%;">
            <ul class="curency"  id="serv1111" style="padding:0;">
               @foreach($typeoftaxation as $typeoftaxation)
               
               <li id="per_{{$typeoftaxation->id}}">{{$typeoftaxation->typeoftaxation}}
            
                  <a  class="delete2" data-id="{{$typeoftaxation->id}}">
                  <span><i class="fa fa-trash button_white_color" style="
                  border: 1px solid #da0206 !important;
                  font-size: 15px !important;
                  text-align: center;
                  padding-top: 2px;
                  float: right;
                  "></i></span>
                  </a>
                  <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update" class="basicExampleModal2_update" data-id='{{$typeoftaxation->id}}' data-periodname='{{$typeoftaxation->typeoftaxation}}'><span><i class="fa fa-edit button_white_color" style="
                  border: 1px solid ##337ab7 !important;
                  font-size: 15px !important;
                  text-align: center;
                  padding-top: 2px;
                  float: right;"></i></span></a> &nbsp;&nbsp;&nbsp;
                  
               </li>

               @endforeach
            </ul>
         </div>
         <!-- <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
         </div> -->
      </div>
   </div>
</div>
<div class="modal fade" id="basicExampleModal2_update" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document" style="max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Method of Payment</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="taxation_type">
            {{csrf_field()}}
            <div class="modal-body"style="width:100%;">
               <input type="hidden" id="taxation_typeid" name="taxation_typeid"  class="form-control" value="" />
               <input type="text" id="type_of_taxation" name="type_of_taxation"  class="form-control" value="" />
            </div>
            <div class="modal-footer">
               <div class="col-xs-12">
                  <div class="btn-box">
                        <ul>
                           <li><input type="submit" value="Save" class="btn_new_save btn-primary1 addopt2_update" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                           <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</button></li>
                        </ul>
                  </div>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>

<script>
   $('#typeoftaxation').change(function(e) {
      $('.purchase_estimate_date-asterisktypeoftaxation').hide();
   });
   $('.periods').change(function(e) {
      $('.purchase_estimate_date-asteriskperiod').hide();
   });
   $('#state').change(function(e) {
      $('.purchase_estimate_date-asteriskstate').hide();
   });
   $('#duedate').keyup(function(e) {
      $('.purchase_estimate_date-asteriskduedate').hide();
   });
</script>
<script>
$(document).ready(function () {
   $('#addservice').on('hidden.bs.modal', function (e) {
      console.log('Modal hidden event triggered');
   });
   
   $('#taxation_ajax').submit(function (e) {
      e.preventDefault(); // Prevent the form from submitting normally
      
      var typeoftaxations = $('#typeoftaxations').val();

      $.ajax({
            type: 'POST',
            url: '{{ route('typeoftaxation.add') }}',
            data: $(this).serialize(),
            success: function (data) {
               if (data.status === 'success') {
                  alert('Successfully added!');
                  
                  // Append the new option to the select box
                  $('#typeoftaxation').append('<option value=' + typeoftaxations + '>' + typeoftaxations + '</option>');
                  
                  // Optionally, you can clear the input field
                  $('#typeoftaxations').val('');

                  $('#addservice').modal('hide');
                  $("#serv1111").load(" #serv1111 > *");
               } else {
                  console.error('Error adding business type');
               }
            },
            error: function (data) {
               console.error('AJAX request failed');
            }
      });
   });
});
   
$(document).ready(function () {
   $('.addopt2_update').click(function () {
   
      var taxation_typeid = $('#taxation_typeid').val();
      var type_of_taxation = $('#type_of_taxation').val();

      $.ajax({
            type: 'POST',
            url: '{{ route('typeoftaxation-update') }}',
            data: {
               '_token': $('input[name=_token]').val(),
               'taxation_typeid': taxation_typeid,
               'type_of_taxation': type_of_taxation
            },
            success: function (data) {
               if (data.status === 'success') {
                  alert('Taxation Filing updated successfully!');
                     $("#serv1111").load(" #serv1111 > *");
                     $('#per_' + taxation_typeid).text(type_of_taxation);

                     $('#basicExampleModal2_update').modal('hide');
               } else {
                  console.error('Error updating method of payment');
               }
            },
            error: function () {
               console.error('AJAX request failed');
            }
      });
   });
   
});

$(document).on('click','.basicExampleModal2_update' , function() {
   var id = $(this).attr('data-id');
   var period = $(this).attr('data-periodname');
   $('#taxation_typeid').val(id);
   $('#type_of_taxation').val(period);
});

$(document).ready(function () {
   $(document).on('click', '.delete2', function (e) {
      e.preventDefault();
      var taxationId = $(this).data('id');
      
      if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
               type: 'POST',
               url: '{{ route('typeoftaxation.delete') }}',
               data: {
                  '_token': $('meta[name="csrf-token"]').attr('content'),
                  'taxationId': taxationId
               },
               success: function (data) {
                  if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#per_' + taxationId).remove(); // Remove the list item from the DOM
                        $("#serv1111").load(" #serv1111 > *");
                        location.reload();
                  } else {
                        console.error('Error deleting record');
                  }
               },
               error: function () {
                  console.error('AJAX request failed');
               }
            });
      }
   });
});
</script>
@endsection()