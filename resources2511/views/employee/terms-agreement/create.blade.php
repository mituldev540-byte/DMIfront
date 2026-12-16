@extends('employee.employeelayouts.app')
@section('main-content')
<!-- MAIN -->
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
   .panel {
      padding-top: 10px;
   }


      /* .main-content {
         padding: 10px 0;
      }
   .tab-pane {
      padding: 15px 15px 10px 15px;
   }
   .tab-content {
      width: 100%;
      float: left;
      background: #ffffff;
      border: 0px solid #075387;
      margin: 0px 0 0 0;
      padding: 10px 0;
   } */
   .error {

      color: #fb3b37 !important;

      font-weight: 700 !important;

      text-align: left !important;

   }
   .dataTables_info {
      float: unset;
      margin-bottom: 0px;
      text-align: right;
   }
   .error.form-control {

      border-color: #fb3b37;

   }
   #sampleTable3categroy_filter {
      margin-bottom: 5px;
   }
   @media (max-width:991px) {
      .form-tab label{padding-left: 15px;}
   }


   .dataTables_paginate{
          margin-top:5px !important;
              width: 30%;
   }
   .dataTables_length, .dataTables_info{
          width: 32%;
   }
</style>

<section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{url('/employee/emptermsagreement')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right" style="margin-left: 100px;">
         <h3 style="margin:0;">New Terms & Condition / agreement</h3>
      </div>
   </div>
</section>

<div class="main">

   <!-- MAIN CONTENT -->

   <div class="main-content">

      <div class="container-fluid">

         <div class="panel" style="display: flex;">

            <div class="panel-heading" style="width: 100%;">

               <div id="exTab2 box-header" class="tab-form">

                  <form role="form" method="post" id="saveBank" action="{{route('emptermsagreement.store')}}">

                     {{csrf_field()}}

                     <div class="tab-content">

                        <input type="hidden" class="form-control" name="random" value="{{time().'-'.rand(9999,1000)}}">

                        <div class="form-tab {{ $errors->has('title') ? ' has-error' : '' }}">

                           <label class="col-md-4">Panel Title : <span class="star-required"></span></label>

                           <div class="col-md-6">

                              <div class="row">

                                 <div class="col-md-10">

                                    <select id="panel_title" name="panel_title" class="form-control">

                                       <option value="">Select</option>

                                       <?php

                                       if (!empty($panel_list))

                                          foreach ($panel_list as $key) {

                                       ?>

                                          <option value="{{$key->title}}">{{$key->title}}</option>

                                       <?


                                          }

                                       ?>

                                    </select>

                                    @if ($errors->has('title'))

                                    <span class="help-block">

                                       <strong>{{ $errors->first('title') }}</strong>

                                    </span>

                                    @endif

                                 </div>


                                 <div class=" col-md-2" style="display: flex;align-items:center;">

                                    <a href="" data-toggle="modal" data-target="#Addtypeofbond" class="redius btn btn-primary"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp; <br>

                                    <a href="" data-toggle="modal" data-target="#typeofbondsModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>
                                 </div>

                              </div>

                           </div></div>

                           <div class="modal fade" id="Addtypeofbond" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                              <div class="modal-dialog" role="document" style="max-width:600px;">

                                 <div class="modal-content">

                                    <div class="modal-header">

                                       <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Panel</h4>

                                       <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                                          <span aria-hidden="true">&times;</span>

                                       </button>

                                    </div>



                                    {{csrf_field()}}

                                    <div class="modal-body" style="width: 100%;">
                                       <div class="col-md-11">
                                          <div class="row">
                                             <input type="text" id="new_panel_title" name="new_panel_title" class="form-control" placeholder="Enter Panel Title" />
                                          </div>
                                       </div>
                                    <div class="col-lg-1 purchase_estimate_date-asterisknew_panel_title error" style=""> <i class="fa fa-asterisk "></i> </div>

                                    </div>

                                    <div class="card-footer">
                                 <div class="row">
            
                                    <div class="col-xs-12">
                                        <div class="btn-box">
                                            <ul>
                                                <li><button type="button" id="add_opt_bname" class="btn_new_save" style="margin-top:5px;background: #1885f2 !important;">Save</button></li></li>
                                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li> 
                                            </ul>
                                        </div>
                                       
                                    </div>
                                 </div>
                              </div>

                                    <!-- <div class="modal-footer" style="padding-bottom:0;">
                                       <div class="col-xs-12">
                                             <div class="btn-box">
                                                <ul>
                                                   <li> <button type="button" id="add_opt_bname" class="btn_new_save">Save</button></li></li>
                                                   <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
                                                </ul>
                                             </div>
                                       </div>
                                    </div> -->

                           </div>

                              </div>

                           </div>

                          <div class="modal fade" id="typeofbondsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                           <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                    <div class="modal-header">
                                       <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Panel Title List</h4>
                                       <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                                          <span aria-hidden="true">&times;</span>
                                       </button>
                                    </div>
                                    <div class="modal-body" style="width:100%">
                                       <div class="curency curency_ref" id="div">
                                          <div class="col-md-12">
                                                <div class="table-responsive">
                                                   <table class="table table-bordered" id="sampleTable3categroy">
                                                      <thead>
                                                            <tr>
                                                               <th>List</th>
                                                               <th>Action</th>
                                                            </tr>
                                                      </thead>
                                                      <?php $panel_list = DB::table('panel_master')->get(); ?>
                                                      <tbody>
                                                            @if(!empty($panel_list))
                                                               @foreach($panel_list as $cur)
                                                                  
                                                                  <tr>
                                                                        <td>
                                                                        <div id="cur_" class="col-md-12">
                                                                        {{$cur->title}}</td>
                                                                        <td style="text-align:center !important;">

                                                                        <span>

                                                                        <a class="edit btn-action btn-edit pull-right removeButton" 
                                                                           style="color: #000;" 
                                                                           data-branch-id="{{ $cur->id }}">
                                                                           <i class="fa fa-edit"></i>
                                                                        </a>
                                                                        
                                                                        <a class="delete btn-action btn-delete pull-right" style="color:#000;" data-id="{{ $cur->id }}">
                                                                           <i class="fa fa-trash"></i>
                                                                        </a>
                                                                        
                                                                     </span>

                                                                  </a></li>
                                                                   <!-- Edit Form (Initially Hidden) -->
                                                                   <div class="edit-container" id="editForm_{{ $cur->id }}" style="display: none;">
                                                                           <form action="{{ route('updatelists') }}" method="post" class="edit-form">
                                                                              {{ csrf_field() }}
                                                                              <input type="hidden" name="fromToId" value="{{ $cur->id }}">

                                                                              <ul style="list-style: none; margin-top: 10px;">
                                                                                 <li>
                                                                                       <input type="text" class="form-control" 
                                                                                             name="title" 
                                                                                             id="editForm_value_{{ $cur->id }}" 
                                                                                             value="{{ $cur->title }}" 
                                                                                             placeholder="Edit something...">
                                                                                 </li>
                                                                                 <li>
                                                                                       <button type="button" 
                                                                                             class="btn primary1 btn_new_save saveEditBranch" 
                                                                                             data-branch-id="{{ $cur->id }}" 
                                                                                             style="margin-top:5px;background: #1885f2 !important;">
                                                                                          Save
                                                                                       </button>
                                                                                 </li>
                                                                              </ul>
                                                                           </form>
                                                                     </div>
                                                                   </div>
                                                                        </td>
                                                                  </tr>	
                                                                  
                                                               @endforeach
                                                            @endif
                                                      </tbody>
                                                   </table>
                                                </div>
                                          </div>
                                       </div>
                                    </div>
                              </div>
                           </div>
                        </div>

                        <div class="form-tab {{ $errors->has('title') ? ' has-error' : '' }}">

                           <label class="col-md-4">Title : <span class="star-required"></span></label>

                           <div class="col-md-6">

                              <div class="row">

                                 <div class="col-md-10">

                                    <input type="text" class="form-control name1" name="title">

                                    @if ($errors->has('title'))

                                    <span class="help-block">

                                       <strong>{{ $errors->first('title') }}</strong>

                                    </span>

                                    @endif

                                 </div>

                                 <div class="col-lg-1 purchase_estimate_date-asteriskname1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
  
                              </div>
                              

                           </div>

                        </div>


                        <div class="form-tab {{ $errors->has('description') ? ' has-error' : '' }}">

                           <label class="col-md-4">Description : <span class="star-required"></span></label>

                           <div class="col-md-6">

                              <div class="row">

                                 <div class="col-md-10">

                                    <textarea class="form-control" rows="3" cols="3" name="description" id="name2"></textarea>

                                    @if ($errors->has('description'))

                                    <span class="help-block">

                                       <strong>{{ $errors->first('description') }}</strong>

                                    </span>

                                    @endif

                                 </div>
                                  
                              </div>
                              
                           </div>

                        </div>

                        <div class="form-tab {{ $errors->has('location') ? ' has-error' : '' }}">

                           <label class="col-md-4">Location : <span class="star-required"></span></label>

                           <div class="col-md-6">

                              <div class="row">

                                 <div class="col-md-10">

                                    <input type="text" class="form-control name3" name="location">

                                    @if ($errors->has('location'))

                                    <span class="help-block">

                                       <strong>{{ $errors->first('location') }}</strong>

                                    </span>

                                    @endif

                                 </div>

                                 <div class="col-lg-1 purchase_estimate_date-asteriskname3 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                              </div>

                           </div>

                        </div>

                  </form>
                  
                  </div>

               </div>
               <div class="modal-footer" style="border: none;">
                  <div class="col-xs-12">
                     <div class="btn-box">
                           <ul>
                              <li><button type="submit" class="btn_new_save" id="primary1" style="margin-top:5px;background: #1885f2 !important;">Save</button></li>
                              <li><a href="{{url('/employee/emptermsagreement')}}" class="btn_new_cancel"> Cancel </a></li>
                           </ul>
                     </div>
                  </div>
               </div>

      </div>

   </div>



</div>

<script type="text/javascript">
   $(document).ready(function() {

      $("#button").click(function() {

         location.reload(true);

      });

   });
</script>



<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>



<script type="text/javascript">
   $(document).ready(function()

      {

         $('#saveBank').validate({ // initialize the plugin

            rules: {

               title: {

                  required: true,

               },

   
               location: {

                  required: true,

               },

            },

            messages: {

               title: {

                  required: "The title field is required.",

               },

              
               location: {

                  required: "The location field is required.",

               },

            },

         });

      });



   $('#add_opt_bname').click(function() { //alert();

      var new_panel_title = $('#new_panel_title').val();

      if (new_panel_title == '') {

         alert('Please enter something!');

         return;

      }

      //check if the option value is already in the select box

      $('#new_panel_title option').each(function(index) {

         if ($(this).val() == new_panel_title) {

            alert('Duplicate option, Please enter new!');

            $('#new_panel_title').val('');

         }

      })

      $.ajax({

         type: "post",

         url: "{!!route('addpanelname')!!}",

         dataType: "json",

         data: 'new_panel_title=' + new_panel_title + "&_token={{ csrf_token() }}",

         success: function(data) {

            alert('Successfully Add');

            $('#panel_title').append('<option value=' + new_panel_title + '>' + new_panel_title + '</option>');

            //   $("#div5").load(" #div5 > *");

            $("#new_panel_title").val('');
            location.reload();

         },

      });

      $('#Addtypeofbond').modal('hide');

      //window.location.reload(true);

   });

   $(document).ready(function () {
        $('.delete').click(function () {
            var id = $(this).data('id');
            //alert(id);
            var button = $(this); 

            if (confirm('Are you sure you want to delete this record?')) { 
                $.ajax({
                    type: 'get', 
                    url: '{{ route("empdeletepanelname") }}',
                    data: {
                     id: id
                    },
                    
                    success: function (data) {
                        //alert(data.message);
                        $('#typeofbondsModal').modal('hide');
                        $('.modal-backdrop').hide();
                        location.reload();
                    },
                    error: function (data) {
                        console.log(data);
                        alert('Something went wrong. Please try again.');
                    }
                });
            }
            
        });
    });

</script>
<script>
    $(document).ready(function() {
   var table = $('#sampleTable3categroy').DataTable( {
      dom: 'frtlip',
   "columnDefs": [ {
         "searchable": true,
         "orderable": true,
         "targets": 0
      } ],
      "order": [[ 0, 'asc' ]],
      
         } );

      } );

$('.name1').keyup(function(e) {
      $('.purchase_estimate_date-asteriskname1').hide();
   });
$('.name2').keyup(function(e) {
      $('.purchase_estimate_date-asteriskname2').hide();
   });
$('.name3').keyup(function(e) {
      $('.purchase_estimate_date-asteriskname3').hide();
   });
   $('#new_panel_title').keyup(function(e) {
      $('.purchase_estimate_date-asterisknew_panel_title').hide();
   }); 
</script>

<script>
   $(document).ready(function() {
    // Click event to show only the clicked edit form
    $(document).on('click', '.removeButton', function(e) {
        e.preventDefault();
        var dataId = $(this).data('branch-id');

        // Hide all edit forms
        $('.edit-container').hide();

        // Show only the selected edit form
        $('#editForm_' + dataId).show();
    });

    // Click event for Save button
    $(document).on('click', '.saveEditBranch', function(e) {
        e.preventDefault();
        var dataId = $(this).data('branch-id');
        var newTitle = $('#editForm_value_' + dataId).val();

        $.ajax({
            url: "{{ route('updatelists') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                fromToId: dataId,
                title: newTitle
            },
            success: function(response) {
                if (response.success) {
                    // Update title in table
                    $('#titleText_' + dataId).text(newTitle);
                    $('#editForm_' + dataId).hide();
                    alert("Updated Successfully!");
                    location.reload();
                } else {
                    alert("Update Failed: " + response.message);
                }
            },
            error: function() {
                alert("Something went wrong!");
            }
        });
    });

    // Hide edit form when clicking outside
    $(document).on('click', function(event) {
        if (!$(event.target).closest('.edit-container, .removeButton').length) {
            $('.edit-container').hide();
        }
    });
});

</script>

@endsection()