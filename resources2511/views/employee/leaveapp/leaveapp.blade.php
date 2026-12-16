@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<style>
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
    margin-right: 100px;
}



@media (max-width:1630px) {

}
@media (max-width:1500px) {

}
@media (max-width:1300px) {

}

.add-btns {
    position: absolute ;
    right: 16px !important;
    top: 12px !important;
    z-index: 9;
}
</style>
<?php 

$employeeID = Auth::user()->id;
$userrights=DB::table('employees')->where('id',$employeeID)->first();
        
?>
<!-- MAIN -->
    <div class="main">
              <section class="content-header">
                      <h1>List of Leave Application</h1>
              </section>
      <!-- MAIN CONTENT -->
      @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
      <div class="main-content">
        <div class="container-fluid" style="padding:0px;">
            <div class="panel">
                <div class="panel-body">
                <div class="tab-content mt-0">
              <div class="panel-body-form" style="position: relative;">
                @if( session()->has('success') )
                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                @endif
                
                @if( session()->has('error') )
                        <div class="alert alert-success alert-dismissable">{{session()->get('error') }}</div>
                @endif
                <!-- <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-2 pull-right" style="
                      width: 13%;
                  ">
                  @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                  <a href="{{route('leaveapp.create')}}" class="btn btn-primary btn-block">Add New</a>
                  @else
                      @if($userrights->leaveadd=='1')
                      <a href="{{route('leaveapp.create')}}" class="btn btn-primary btn-block">Add New</a>
                      @endif
                      @endif
                      <br>
                    </div>
                  </div>
                 
                </div> -->

                  <div class="add-btns ">
                  @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                  <a href="{{ route('leaveapp.create')}}" class="btn btn-primary add_new_emp" style="margin: 0;">Add New</a>
                  @else
                    @if($userrights->leaveadd=='1')
                    <a href="{{route('leaveapp.create')}}" class="btn btn-primary btn-block">Add New</a>
                    @endif
                    @endif
                    <br>
                  </div> 
                
                <div class="col-md-12">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="sampleTable3">
                      <thead>
                        <tr>
                          <th style="text-align:center;">No.</th>
                          <th style="text-align:center;">Start Date</th>
                          <th style="text-align:center;">End Date</th>
                          <th style="text-align:center;">Total Days</th>
                          <th style="text-align:center;">Reason</th>
                          <th style="text-align:center;">Status</th>
                          <th style="text-align:center;">Creation Date</th>
                          <th style="text-align:center;">View</th>
                        </tr>
                      </thead>
                      
                        @foreach($leavedata as $rul)
                           <tr>
                               <td style="text-align:center;">{{$loop->index+1}}</td>
                               <td style="text-align:center;"><?php echo date("m/d/Y", strtotime($rul->leavedate));?></td>
                               <td style="text-align:center;"><?php echo date("m/d/Y", strtotime($rul->enddate));?> </td>
                               <td style="text-align:center;">{{$rul->leavedays}}</td>
                               <td style="text-align:center;">{!!$rul->reason!!}</td>
                               <td style="text-align:center;">@if($rul->status==0) <a href="#" class="btn btn-warning" style="padding: 6px 12px;">Pending</a> @elseif($rul->status==1) <a href="#" style="padding: 6px 12px;" class="btn btn-danger">Not Approved</a>  @else <a href="#" style="padding: 6px 12px;" class="btn btn-success">Approved</a> @endif</td>
                               <td style="text-align:center;"><?php echo date("m/d/Y", strtotime($rul->created_at));?></td>
                               <td style="display: flex; justify-content: center;">
                               @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                               <a class="btn-action btn-view-edit" href="{{route('leaveapp.edit',$rul->id)}}"><i class="fa fa-edit"></i></a>
                               @else
                                   @if($userrights->leaveedit=='1')
                                    <a class="btn-action btn-view-edit" href="{{route('leaveapp.edit',$rul->id)}}"><i class="fa fa-edit"></i></a>
                                    @endif
                                    @endif
                                   <form action="{{ route('leaveapp.destroy',$rul->id) }}" method="post" style="display:none" id="delete-id-{{$rul->id}}">
                                {{csrf_field()}} {{method_field('DELETE')}}
                                </form>                       
                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$rul->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                @else
                                 @if($userrights->leavedelete=='1')
                                 <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$rul->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                 @endif
                                 @endif
                               </td>
                            
                           </tr>
                        @endforeach
                      
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
            </div>
        </div>
      </div>
      @else
      @if($userrights->leaveviews == '1')
      <div class="main-content">
        <div class="container-fluid" style="padding:0px;">
            <div class="panel">
                <div class="panel-heading">
              <h3 class="panel-title">List of Leave Application</h3>
            </div>
                <div class="panel-body">
                <div class="tab-content mt-0">
              <div class="panel-body-form" style="position: relative;">
                @if( session()->has('success') )
                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                @endif
                
                @if( session()->has('error') )
                        <div class="alert alert-success alert-dismissable">{{session()->get('error') }}</div>
                @endif

                <div class="add-btns ">
                  @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                  <a href="{{ route('leaveapp.create')}}" class="btn btn-primary add_new_emp" style="margin: 0;">Add New</a>
                  @else
                    @if($userrights->leaveadd=='1')
                    <a href="{{route('leaveapp.create')}}" class="btn btn-primary btn-block">Add New</a>
                    @else
                    <a href="#" data-toggle="modal" data-target="#UserrightsModal" class="btn btn-primary btn-block">Add New</a>
                    @endif
                    @endif
                  <br>
                </div> 
                
                <div class="col-md-12">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="sampleTable3">
                      <thead>
                        <tr>
                          <th style="text-align:center;">No.</th>
                          <th style="text-align:center;">Start Date</th>
                          <th style="text-align:center;">End Date</th>
                          <th style="text-align:center;">Total Days</th>
                          <th style="text-align:center;">Reason</th>
                          <th style="text-align:center;">Status</th>
                          <th style="text-align:center;">Creation Date</th>
                          <th style="text-align:center;">View</th>
                        </tr>
                      </thead>
                      
                        @foreach($leavedata as $rul)
                           <tr>
                               <td style="text-align:center;">{{$loop->index+1}}</td>
                               <td style="text-align:center;"><?php echo date("m/d/Y", strtotime($rul->leavedate));?></td>
                               <td style="text-align:center;"><?php echo date("m/d/Y", strtotime($rul->enddate));?> </td>
                               <td style="text-align:center;">{{$rul->leavedays}}</td>
                               <td style="text-align:center;">{!!$rul->reason!!}</td>
                               <td style="text-align:center;">@if($rul->status==0) <a href="#" class="btn btn-warning" style="padding: 6px 12px;">Pending</a> @elseif($rul->status==1) <a href="#" style="padding: 6px 12px;" class="btn btn-danger">Not Approved</a>  @else <a href="#" style="padding: 6px 12px;" class="btn btn-success">Approved</a> @endif</td>
                               <td style="text-align:center;"><?php echo date("m/d/Y", strtotime($rul->created_at));?></td>
                               <td style="display: flex; justify-content: center;">
                               @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                               <a class="btn-action btn-view-edit" href="{{route('leaveapp.edit',$rul->id)}}"><i class="fa fa-edit"></i></a>
                               @else
                                   @if($userrights->leaveedit=='1')
                                    <a class="btn-action btn-view-edit" href="{{route('leaveapp.edit',$rul->id)}}"><i class="fa fa-edit"></i></a>
                                    @else
                                     <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                                    @endif
                                    @endif
                                   <form action="{{ route('leaveapp.destroy',$rul->id) }}" method="post" style="display:none" id="delete-id-{{$rul->id}}">
                                {{csrf_field()}} {{method_field('DELETE')}}
                                </form>
                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$rul->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                @else                                        
                                 @if($userrights->leavedelete=='1')
                                 <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$rul->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                 @else
                                   <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash"></i></a>
                                 @endif
                                 @endif
                               </td>
                           </tr>
                        @endforeach
                      
                    </table>
                  </div>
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
 <div id="UserrightsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModal" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">User Right</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="margin-left: 146px;text-align: center;">
					You have not access to this tab
				</p>
			</div>
		</div>
	</div>
</div>
    <script>

$(document).ready(function() {

  var table = $('#sampleTable3').DataTable( {

  dom: 'Bfrtlip',

  "oLanguage": { "sSearch": "Search" },

  "columnDefs": [ {

      "searchable": true,

      "orderable": true,

      "targets": [1,2,3,4]

  },

  {

      "searchable": false,

      "orderable": false,

      "targets": [0,5]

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

});

</script>

              
@endsection()

