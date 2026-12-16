@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<style>

  .add-btn {	float: right;	margin-bottom: -32px;	position: relative;	z-index: 1;}
  .add-btn > a {min-width: 120px;}

    @media (max-width:650px) {
      .add-btn {margin-bottom: 10px;}
  }

    .gif{width: 70px;position: absolute;top: 45px;margin-left:10px;}
    .btn-success, .btn-primary {
    color: #444 !important;
    font-weight: 600 !important;
    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;
    border: 1px solid #e2a616 !important;
    padding: 5px 10px!important;
    font-size: 14px!important;
}

.dt-buttons {
    float: right;
    margin-bottom: 20px;
    margin-right: 130px;
}

</style>
<?php 

$employeeID = Auth::user()->id;
$userrights=DB::table('employees')->where('id',$employeeID)->first();
        
?>
    <section class="content-header">
         <div class="row">
              <h3 class="panel-title" style="font-size: 24px !important;">View Edit Task</h3>
        </div>
</section>     
<!-- MAIN -->
    <div class="main">
      <!-- MAIN CONTENT -->
      @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">

            <div class="panel-body">
              <div class="panel-body-form">
                 @if( session()->has('success') )
                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                @endif
                
                <div class="col-md-12">
                  <div class="add-btn">
                      @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                      <a href="{{url('/employee/tasks/create')}}" class="btn btn-primary" style="margin-right: 0;">Add New</a>
                      @else
                      @if($userrights->add_task=='1')
                      <a href="{{url('/employee/tasks/create')}}" class="btn btn-primary" style="margin-right: 0;">Add New</a>
                      @else
                      <a href="" class="btn btn-primary" style="margin-right: 0;" data-toggle="modal" data-target="#UserrightsModal">Add New</a>
                      @endif
                      @endif

                  </div>
                </div>
                
                <div class="col-md-12">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="sampleTable3">
                      <thead>
                        <tr>
                            
                            <th>No</th>

                            <th>Creation Date</th>

                            <th>Priority</th>

                            <th>Employee / User</th>

                            <th>For Whom</th>

                            <th>Subject</th>

                            <th>Send By</th>

                            <th>Status</th>

                            <th>Due Date</th>

                          <th class="noExport">Action</th>
                        </tr>
                      </thead>
                      
                      <tbody>
                    
                    @foreach($task as $com)
                   <?php
                                $color = DB::table('general_settings')->first();
                                $class = '';
                                if($com->priority == "Regular") {
                                    $class = $color->Regular;
                                } else if($com->priority == "Very Urgent") {
                                    $class = $color->veryurgent;
                                } else if($com->priority == "Urgent") {
                                    $class = $color->Urgent;
                                }?>
								<tr>
									<td style="text-align:center;">{{$loop->index+1}}</td>
                  <td style="text-align: center;">@if($com->created_at!='') {!! date('m-d-Y',strtotime($com->created_at)) !!} <br> {{$com->time}}@endif</td>

                  <td style="background-color:{{$class}};" >{!! $com->priority !!}</td>
                  <td>
                      @foreach($emp as $com1) @if($com->employeeid==$com1->id) {{ucwords($com1->fname.' '.$com1->mname.' '.$com1->lname)}} @endif @endforeach</td>
                      <?php $insurancecompany = DB::table('insurancecompany')->where('id', $com->insurance_company)->first();
                          $agent = DB::table('agents')->where('id', $com->insurance_company)->first();
                          $member = DB::table('customers')->where('id', $com->insurance_company)->first(); ?>
                      <td>
                          @if ($com->whone == 'Insurance Company') 
                          @if (!is_null($insurancecompany))
                              <a href="{{ url('employee/insurancecompany/' . $insurancecompany->id . '/edit') }}">
                                  {{ $insurancecompany->insuranceid ?? '' }} <br> Insurance Company  
                                  ({{ $insurancecompany->company_name ?? '' }})
                              </a>
                          @endif

                          @elseif ($com->whone == 'Agent / Agency')
                          @if (!is_null($agent))
                          <a href="{{ url('employee/emplAgentedit/' . $agent->id . '') }}">
                          {{$agent->agent_id ?? ''}} <br> Agent
                          ({{$agent->fname ?? ''}} {{$agent->lname ?? ''}})
                          </a>
                          @endif

                          @elseif ($com->whone == 'Member')
                          @if (!is_null($member))
                          <a href="{{ url('employee/emplcustomeredit/' . $member->id . '') }}">
                          {{$member->filename ?? ''}} <br> Member
                          ({{$member->fname ?? ''}} {{$member->lname ?? ''}})
                          </a>
                          @endif

                              @else
                              Other
                              ({{$com->insurance_company ?? ''}})

                              @endif
                    
                              
                          </td>
                  <td>{{$com->title}}</td>
                  <?php $users = DB::table('users')->where('id', $com->admin_id)->first();
                    $employee = DB::table('employees')->where('id', $com->sendby)->first(); ?>
                     <td>
                  @if($com->admin_id)
                   {{ $users->mr ?? '' }} {{ $users->first_name ?? '' }} {{ $users->last_name ?? ''}}
                    @else  
                    {{ $employee->nametype ?? '' }} {{ $employee->fname ?? '' }} {{ $employee->lname ?? ''}}
                   @endif
                   </td>
                   @php
                    $color = DB::table('general_settings')->first();

                        $todaywork = DB::table('todays_work')->where('emp_id',$com->employeeid)->where('clientid',$com->insurance_company)->where('type',$com->title)->orderby('id','desc')->first();

                        $status = "";

                        if(isset($todaywork)) {
                        if($todaywork->work_status == null) {
                        $status = "Work Started";
                            $colorcode = ' #FFFF00 !important;';
                        }else if($todaywork->work_status == 'Work Under Process') {
                            $status = "Work Under Process";
                            $colorcode = '#5b67a4 !important;';
                        }elseif($todaywork->work_status == 'Work Hold') {
                            $status = "Work Hold";
                            $colorcode = '#5b67a4 !important;';
                        }  elseif($todaywork->work_status == 'Discussion') {
                            $status = "Discussion";
                            $colorcode = '#5b67a4 !important;';
                        }elseif($todaywork->work_status == 'Ready for Cheked') {
                            $status = "Done";
                            $colorcode = $color->Work_Status_done;
                        }else{
                            $status = '';
                            $colorcode='';
                        }
                                
                        } else {
                            if($com->status == 1) {
                                $status = "Send";
                                $colorcode = $color->Work_Status_ColorPlaningsend;
                            } elseif($com->status == 2) {
                                $status = "Received";
                                $colorcode = $color->Work_Status_ColorPlaningsend;
                            } elseif($com->status == 3) {
                                $status = "On Hold";
                                $colorcode = $color->Work_Status_ColorWork_Hold;
                            } elseif($com->status == 4) {
                                $status = "Under Process";
                                $colorcode = $color->Work_Status_ColorWork_U_P;
                            } elseif($com->status == 5) {
                                $status = "Waiting";
                                $colorcode = $color->Work_Status_ColorPlaningwaiting;
                            } elseif($com->status == 6) {
                                $status = "Done";
                                $colorcode = $color->Work_Status_done;
                            }else{
                                $colorcode='';
                            }
                        }
                    @endphp

                    <td style='background:{{$colorcode}} !important;border:1px solid !important;'>{{$status}}</td>
                  <td style="text-align: center; width: 10%">@if($com->duedate!='') {!! date('m/d/Y',strtotime($com->duedate)) !!}@endif</td>
                  
									<td style="display: flex; justify-content: center; margin-bottom: 10px;">
                  @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                  <a class="btn-action btn-view-edit" href="{{route('tasks.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                  @else
										 @if($userrights->emp_edit_task_rights=='1' || $userrights->edit_task=='1')
                     <a class="btn-action btn-view-edit" href="{{route('tasks.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                     @else
                     <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                    @endif
                     @endif
                     @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                      {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                      @else
										 @if($userrights->emp_delete_task_rights=='1' || $userrights->delete_task=='1')
                     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                      {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                      @else
                     <a class="btn-action btn-delete"  href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash"></i></a>

                      @endif
                      @endif
                      <form action="{{ route('tasks.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                        {{csrf_field()}} {{method_field('DELETE')}}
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
          </div>
        </div>
      </div>
      @else
      @if($userrights->emp_view_task_rights == '1')
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <div class="panel-heading">
              <h3 class="panel-title">View Edit Task</h3>
            </div>
            <div class="panel-body">
              <div class="panel-body-form">
                 @if( session()->has('success') )
                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                @endif
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-2 pull-right-add" style="z-index: 9;left: 90%;">
                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                    <a href="{{url('/employee/tasks/create')}}" class="btn btn-primary btn-block">Add New</a>
                    @else
                      @if($userrights->emp_add_task_rights=='1' || $userrights->add_task=='1' )
                      <a href="{{url('/employee/tasks/create')}}" class="btn btn-primary btn-block">Add New</a>
                      @else
                       <a href="#" data-toggle="modal" data-target="#UserrightsModal"  class="btn btn-primary btn-block">Add New</a>
                      @endif
                      @endif
                      <br>
                    </div>
                  </div>
                 
                </div>
                
                <div class="col-md-12">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="sampleTable3">
                      <thead>
                        <tr>
                            
                            <th>No</th>

                            <th>Creation Date</th>

                            <th>Priority</th>

                            <th>Employee / User</th>

                            <th>For Whom</th>

                            <th>Subject</th>

                            <th>Send By</th>

                            <th>Status</th>

                            <th>Due Date</th>

                          <th class="noExport">Action</th>
                        </tr>
                      </thead>
                      
                      <tbody>
                    
                    @foreach($task as $com)
                    <?php

                           $class= 'bregular';

                           ?>

                           @if($com->priority == 'Urgent')

                           <?php

                           $class= 'burgent';

                           ?>

                           @endif

                           @if($com->priority == 'Very Urgent')

                           <?php

                           $class= 'bvurgent';

                           ?>
                           @endif
								<tr>
									<td style="text-align:center;">{{$loop->index+1}}</td>

                  <td style="text-align: center;">@if($com->created_at!='') {!! date('m-d-Y',strtotime($com->created_at)) !!} <br> {{$com->time}}@endif</td>

                  <td class="{{$class}}">{{$com->priority}}</td>

                  <td @if($com->priority == 'Regular')  @endif @if($com->priority == 'Very Urgent') style='background:#f55c5c !important;' @endif

                  @if($com->priority == 'Urgent') style='background:#ffa210 !important;' @endif>{!! $com->priority !!}</td>
              <td>
                  @foreach($emp as $com1) @if($com->employeeid==$com1->id) {{ucwords($com1->fname.' '.$com1->mname.' '.$com1->lname)}} @endif @endforeach</td>
                  <?php $insurancecompany = DB::table('insurancecompany')->where('id', $com->insurance_company)->first();
                      $agent = DB::table('agents')->where('id', $com->insurance_company)->first();
                      $member = DB::table('customers')->where('id', $com->insurance_company)->first(); ?>
                  <td>
                  @if ($com->whone == 'Insurance Company') 
                          @if (!is_null($insurancecompany))
                              <a href="{{ url('employee/insurancecompany/' . $insurancecompany->id . '/edit') }}">
                                  {{ $insurancecompany->insuranceid ?? '' }} <br> Insurance Company  
                                  ({{ $insurancecompany->company_name ?? '' }})
                              </a>
                          @endif

                          @elseif ($com->whone == 'Agent / Agency')
                          @if (!is_null($agent))
                          <a href="{{ url('employee/emplAgentedit/' . $agent->id . '') }}">
                          {{$agent->agent_id ?? ''}} <br> Agent
                          ({{$agent->fname ?? ''}} {{$agent->lname ?? ''}})
                          </a>
                          @endif

                          @elseif ($com->whone == 'Member')
                          @if (!is_null($member))
                          <a href="{{ url('employee/emplcustomeredit/' . $member->id . '') }}">
                          {{$member->filename ?? ''}} <br> Member
                          ({{$member->fname ?? ''}} {{$member->lname ?? ''}})
                          </a>
                          @endif

                              @else
                              Other
                              ({{$com->insurance_company ?? ''}})

                              @endif
                    
                              
                          </td>
                  <td>{{$com->title}}</td>
                  <?php $users = DB::table('users')->where('id', $com->admin_id)->first();
                    $employee = DB::table('employees')->where('id', $com->sendby)->first(); ?>
                     <td>
                  @if($com->admin_id)
                   {{ $users->mr ?? '' }} {{ $users->first_name ?? '' }} {{ $users->last_name ?? ''}}
                    @else  
                    {{ $employee->nametype ?? '' }} {{ $employee->fname ?? '' }} {{ $employee->lname ?? ''}}
                   @endif
                   </td>
                   @php
                    $color = DB::table('general_settings')->first();

                        $todaywork = DB::table('todays_work')->where('emp_id',$com->employeeid)->where('clientid',$com->insurance_company)->where('type',$com->title)->orderby('id','desc')->first();

                        $status = "";

                        if(isset($todaywork)) {
                        if($todaywork->work_status == null) {
                        $status = "Work Started";
                            $colorcode = ' #FFFF00 !important;';
                        }else if($todaywork->work_status == 'Work Under Process') {
                            $status = "Work Under Process";
                            $colorcode = '#5b67a4 !important;';
                        }elseif($todaywork->work_status == 'Work Hold') {
                            $status = "Work Hold";
                            $colorcode = '#5b67a4 !important;';
                        }  elseif($todaywork->work_status == 'Discussion') {
                            $status = "Discussion";
                            $colorcode = '#5b67a4 !important;';
                        }elseif($todaywork->work_status == 'Ready for Cheked') {
                            $status = "Done";
                            $colorcode = $color->Work_Status_done;
                        }else{
                            $status = '';
                            $colorcode='';
                        }
                                
                        } else {
                            if($com->status == 1) {
                                $status = "Send";
                                $colorcode = $color->Work_Status_ColorPlaningsend;
                            } elseif($com->status == 2) {
                                $status = "Received";
                                $colorcode = $color->Work_Status_ColorPlaningsend;
                            } elseif($com->status == 3) {
                                $status = "On Hold";
                                $colorcode = $color->Work_Status_ColorWork_Hold;
                            } elseif($com->status == 4) {
                                $status = "Under Process";
                                $colorcode = $color->Work_Status_ColorWork_U_P;
                            } elseif($com->status == 5) {
                                $status = "Waiting";
                                $colorcode = $color->Work_Status_ColorPlaningwaiting;
                            } elseif($com->status == 6) {
                                $status = "Done";
                                $colorcode = $color->Work_Status_done;
                            }else{
                                $colorcode='';
                            }
                        }
                    @endphp

                  <td style='background:{{$colorcode}} !important;border:1px solid !important;'>{{$status}}</td>
              <!-- <td @if($com->status==3) style='background:#b9f0b2 !important;border:1px solid !important;' @endif> @if($com->status==1) In Progress @endif @if($com->status==2) Wait @endif @if($com->status==3) Done @endif</td> -->
              <td style="text-align: center; width: 10%">@if($com->duedate!='') {!! date('m/d/Y',strtotime($com->duedate)) !!}@endif</td>
									<td style="display: flex; justify-content: center; margin-bottom: 10px;">
                  @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                  <a class="btn-action btn-view-edit" href="{{route('tasks.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                  @else
										 @if($userrights->emp_edit_task_rights=='1' || $userrights->edit_task=='1')
                     <a class="btn-action btn-view-edit" href="{{route('tasks.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                     @else
                     <a href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                     @endif
                     @endif
                     @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                      {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                      @else
										 @if($userrights->emp_delete_task_rights=='1' || $userrights->delete_task=='1')
                     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                      {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                      @else
                      <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                      @endif
                      @endif
                      <form action="{{ route('tasks.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                        {{csrf_field()}} {{method_field('DELETE')}}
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
          </div>
            
        </div>
      </div>
      @else
      <h3>You have no access. Please ask administrator.</h3>
      @endif  
      @endif
    </div>
    <script>

$(document).ready(function() {

  var table = $('#sampleTable3').DataTable( {

      dom: 'Bfrtlip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

            "searchable": true,

            "orderable": true,

            "targets": [1,2,3,4,5,6,7]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,8]

        }

     ],

         buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                        titleAttr: 'PDF',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'print',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                        titleAttr: 'Print',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    }

                ]




    } );

$('input.global_filter').on( 'keyup click', function () {

        filterGlobal();

    } );

 

    $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );

table.on( 'order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();

    

     table

        .columns(7)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

      table

        .columns(7)

        .search('^(?:(?!Approval).)*$\r?\n?', true, false)

        .draw();

  });

    </script>
              
@endsection()

