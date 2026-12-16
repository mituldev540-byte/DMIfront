@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
@endphp
<style type="text/css">
   .main-header {
      max-height: unset;
   }

   .error {
      color: red;
   }
   ul.curency li {
	border: 1px solid;
	padding: 5px 10px;
	margin-bottom: 7px;
	list-style: none;
	font-size: 14px;
}
   @media (max-width:991px) {
      .error {
         padding-left: 15px !important;
         margin-top: 10px;
      }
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
<div class="">
  

   <section class="content-header">
      <div class="row">
         <div class="pull-left" style="padding-left:15px;">
               <a href="{{url('Ganesh-Admin/taxations')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
           </div>
         <div class="col-md-6 text-right">
            <h3 style="margin:0;">Edit Taxation Filing Due Date</h3>
         </div>
      </div>
   </section>
   <div class="main-content">
      <div class="container-fluid">
         <div class="panel">
            <div class="panel-heading">
               <div class="card">
                  <div class="card-body" style="margin-top: 10px;">
                     <section class="content">


                        <form method="post" action="{{route('taxations.update',$statetaxation->id)}}" class="form-horizontal" id="taxations" name="taxations" enctype="multipart/form-data">
                           {{csrf_field()}} {{method_field('PATCH')}}

                           @php
                           $typeoftaxation =  DB::table('typeoftaxation')->get();
                           @endphp
                           <div class="form-group {{ $errors->has('typeoftaxation') ? ' has-error' : '' }}">
                              <label class="control-label col-md-4">Type of Taxation : <span class="star-required"></span></label>
                              <div class="col-lg-5 col-md-8">
                                 <select name="typeoftaxation" id="typeoftaxation" class="form-control fsc-input">
                                    @foreach($typeoftaxation as $typeoftaxation)
                                    <option value="{{$typeoftaxation->id}}" @if($statetaxation->typeoftaxation == $typeoftaxation->id) selected @endif id="per_{{$typeoftaxation->id}}" >{{$typeoftaxation->typeoftaxation}}</option>
                                    @endforeach
                                 </select>
                                 @if ($errors->has('typeoftaxation'))
                                 <span class="help-block">
                                    <strong>{{ $errors->first('typeoftaxation') }}</strong>
                                 </span>
                                 @endif
                              </div>
                              <div class="col-md-2" style="">
                                 <a href="#" data-toggle="modal" data-target="#addservice" class="redius" style="margin-right: 5px;"><i class="fa fa-plus"></i></a>
                                 <a href="#" data-toggle="modal" data-target="#listservice" class="redius">
                                    <i class="fa fa-minus"></i>
                                 </a>      
                              </div>
                           </div>
                           <div class="form-group {{ $errors->has('typeoftaxation') ? ' has-error' : '' }}">
                              <label class="control-label col-md-4">State : <span class="star-required"></span></label>
                              <div class="col-lg-5 col-md-8">
                                 <select name="state" id="state" class="form-control fsc-input">
                                    <option value="">State</option>
                                    <option value="AL" @if($statetaxation->state == 'AL') selected @endif>AL</option>
                                    <option value="AK" @if($statetaxation->state == 'AK') selected @endif>AK</option>
                                    <option value="AS" @if($statetaxation->state == 'AS') selected @endif>AS</option>
                                    <option value="AZ" @if($statetaxation->state == 'AZ') selected @endif>AZ</option>
                                    <option value="AR" @if($statetaxation->state == 'AR') selected @endif>AR</option>
                                    <option value="AF" @if($statetaxation->state == 'AF') selected @endif>AF</option>
                                    <option value="AA" @if($statetaxation->state == 'AA') selected @endif>AA</option>
                                    <option value="AC" @if($statetaxation->state == 'AC') selected @endif>AC</option>
                                    <option value="AE" @if($statetaxation->state == 'AE') selected @endif>AE</option>
                                    <option value="AM" @if($statetaxation->state == 'AM') selected @endif>AM</option>
                                    <option value="AP" @if($statetaxation->state == 'AP') selected @endif>AP</option>
                                    <option value="CA" @if($statetaxation->state == 'CA') selected @endif>CA</option>
                                    <option value="CO" @if($statetaxation->state == 'CO') selected @endif>CO</option>
                                    <option value="CT" @if($statetaxation->state == 'CT') selected @endif>CT</option>
                                    <option value="DE" @if($statetaxation->state == 'DE') selected @endif>DE</option>
                                    <option value="DC" @if($statetaxation->state == 'DC') selected @endif>DC</option>
                                    <option value="FM" @if($statetaxation->state == 'FM') selected @endif>FM</option>
                                    <option value="FL" @if($statetaxation->state == 'FL') selected @endif>FL</option>
                                    <option value="GA" @if($statetaxation->state == 'GA') selected @endif>GA</option>
                                    <option value="GU" @if($statetaxation->state == 'GU') selected @endif>GU</option>
                                    <option value="HI" @if($statetaxation->state == 'HI') selected @endif>HI</option>
                                    <option value="ID" @if($statetaxation->state == 'ID') selected @endif>ID</option>
                                    <option value="IL" @if($statetaxation->state == 'IL') selected @endif>IL</option>
                                    <option value="IN" @if($statetaxation->state == 'IN') selected @endif>IN</option>
                                    <option value="IA" @if($statetaxation->state == 'IA') selected @endif>IA</option>
                                    <option value="KS" @if($statetaxation->state == 'KS') selected @endif>KS</option>
                                    <option value="KY" @if($statetaxation->state == 'KY') selected @endif>KY</option>
                                    <option value="LA" @if($statetaxation->state == 'LA') selected @endif>LA</option>
                                    <option value="ME" @if($statetaxation->state == 'ME') selected @endif>ME</option>
                                    <option value="MH" @if($statetaxation->state == 'MH') selected @endif>MH</option>
                                    <option value="MD" @if($statetaxation->state == 'MD') selected @endif>MD</option>
                                    <option value="MA" @if($statetaxation->state == 'MA') selected @endif>MA</option>
                                    <option value="MI" @if($statetaxation->state == 'MI') selected @endif>MI</option>
                                    <option value="MN" @if($statetaxation->state == 'MN') selected @endif>MN</option>
                                    <option value="MS" @if($statetaxation->state == 'MS') selected @endif>MS</option>
                                    <option value="MO" @if($statetaxation->state == 'MO') selected @endif>MO</option>
                                    <option value="MT" @if($statetaxation->state == 'MT') selected @endif>MT</option>
                                    <option value="NE" @if($statetaxation->state == 'NE') selected @endif>NE</option>
                                    <option value="NV" @if($statetaxation->state == 'NV') selected @endif>NV</option>
                                    <option value="NH" @if($statetaxation->state == 'NH') selected @endif>NH</option>
                                    <option value="NJ" @if($statetaxation->state == 'NJ') selected @endif>NJ</option>
                                    <option value="NM" @if($statetaxation->state == 'NM') selected @endif>NM</option>
                                    <option value="NY" @if($statetaxation->state == 'NY') selected @endif>NY</option>
                                    <option value="NC" @if($statetaxation->state == 'NC') selected @endif>NC</option>
                                    <option value="ND" @if($statetaxation->state == 'ND') selected @endif>ND</option>
                                    <option value="MP" @if($statetaxation->state == 'MP') selected @endif>MP</option>
                                    <option value="OH" @if($statetaxation->state == 'OH') selected @endif>OH</option>
                                    <option value="OK" @if($statetaxation->state == 'OK') selected @endif>OK</option>
                                    <option value="OR" @if($statetaxation->state == 'OR') selected @endif>OR</option>
                                    <option value="PW" @if($statetaxation->state == 'PW') selected @endif>PW</option>
                                    <option value="PA" @if($statetaxation->state == 'PA') selected @endif>PA</option>
                                    <option value="PR" @if($statetaxation->state == 'PR') selected @endif>PR</option>
                                    <option value="RI" @if($statetaxation->state == 'RI') selected @endif>RI</option>
                                    <option value="SC" @if($statetaxation->state == 'SC') selected @endif>SC</option>
                                    <option value="SD" @if($statetaxation->state == 'SD') selected @endif>SD</option>
                                    <option value="TN" @if($statetaxation->state == 'TN') selected @endif>TN</option>
                                    <option value="TX" @if($statetaxation->state == 'TX') selected @endif>TX</option>
                                    <option value="UT" @if($statetaxation->state == 'UT') selected @endif>UT</option>
                                    <option value="VT" @if($statetaxation->state == 'VT') selected @endif>VT</option>
                                    <option value="VI" @if($statetaxation->state == 'VI') selected @endif>VI</option>
                                    <option value="VA" @if($statetaxation->state == 'VA') selected @endif>VA</option>
                                    <option value="WA" @if($statetaxation->state == 'WA') selected @endif>WA</option>
                                    <option value="WV" @if($statetaxation->state == 'WV') selected @endif>WV</option>
                                    <option value="WI" @if($statetaxation->state == 'WI') selected @endif>WI</option>
                                    <option value="WY" @if($statetaxation->state == 'WY') selected @endif>WY</option>
                                 </select>
                              </div>
                           </div>
                           <div class="form-group {{ $errors->has('typeoftaxation') ? ' has-error' : '' }}">
                              <label class="control-label col-md-4">Period : <span class="star-required"></span></label>
                              <div class="col-lg-5 col-md-8">
                                 <select name="period" id="period" class="form-control fsc-input">
                                    <option value="">Service Period</option>
                                    <option value="10" @if($statetaxation->period == 10) selected @endif>Monthly</option>
                                    <option value="4" @if($statetaxation->period == 4) selected @endif>Quarterly</option>
                                    <option value="7" @if($statetaxation->period == 7) selected @endif>Annually</option>

                                 </select>
                                 @if ($errors->has('period'))
                                 <span class="help-block">
                                    <strong>{{ $errors->first('period') }}</strong>
                                 </span>
                                 @endif
                              </div>
                           </div>
                           <div class="form-group {{ $errors->has('typeoftaxation') ? ' has-error' : '' }}">
                              <label class="control-label col-md-4">Due Date : <span class="star-required"></span></label>
                              <div class="col-lg-5 col-md-8">
                                 <input type="text" name="duedate" id="duedate" value="{{$statetaxation->duedate}}" class="form-control datepicker"/>
                                 @if ($errors->has('duedate'))
                                 <span class="help-block">
                                    <strong>{{ $errors->first('duedate') }}</strong>
                                 </span>
                                 @endif
                              </div>
                           </div>
                           <div class="modal-footer">
                              <div class="col-xs-12">
                                    <div class="btn-box">
                                       <ul>
                                          <li><input class="btn_new_save" type="submit" name="submit" value="save"></li></li>
                                          <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/taxations')}}">Cancel</a></li>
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
                              <li> <input class="btn_new_save" id="" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                              <li><a class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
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
   <div class="modal-dialog" role="document" style="max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4
            class="modal-title" id="exampleModalLabel" style="display: inline">List Type of Taxation</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body" style="width:100%;">
            <ul class="curency"  id="serv1111"  style="padding:0;">
               @foreach($typeoftaxation as $typeoftaxation)
               
               <li id="per_{{$typeoftaxation->id}}" style="display: flex;justify-content: space-between;align-items: center;">{{$typeoftaxation->typeoftaxation}}
            <div class="" style="display: flex;align-items: center;">

               <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update" class="basicExampleModal2_update" data-id='{{$typeoftaxation->id}}' data-periodname='{{$typeoftaxation->typeoftaxation}}'><span><i class="fa fa-edit button_white_color"></i></span></a> &nbsp;&nbsp;&nbsp;
               <a  class="delete2" data-id="{{$typeoftaxation->id}}">
               <span><i class="fa fa-trash button_white_color"></i></span>
               </a>
            </div>
                  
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
   <div class="modal-dialog" role="document"  style="max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Method of Payment</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="taxation_type">
            {{csrf_field()}}
            <div class="modal-body"  style="width:100%;">
               <input type="hidden" id="taxation_typeid" name="taxation_typeid"  class="form-control" value="" />
               <input type="text" id="type_of_taxation" name="type_of_taxation"  class="form-control" value="" />
            </div>
            <div class="modal-footer">
               <div class="col-xs-12">
                  <div class="btn-box">
                        <ul>
                           <li> <input class="btn_new_save addopt2_update" id="" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                           <li><a class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                        </ul>
                  </div>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>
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
                  alert('Method of Payment updated successfully!');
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
<!-- jQuery UI -->
<link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<script>
    $(document).ready(function() {
        $("#duedate").datepicker({
            dateFormat: 'mm/dd/yy', 
            todayHighlight: true,
        autoclose: true,
        });
    });
</script>
   @endsection()