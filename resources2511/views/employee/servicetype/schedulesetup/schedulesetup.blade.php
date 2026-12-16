@extends('employee.employeelayouts.app')
@section('main-content')
<style>

.dt-buttons {
    float: right;
    margin-bottom: 20px;
    right: 10;
    padding-right: 166px;
}

label{float:left;}
.box-tools{
        position:absolute !important;
        margin-top: 7px !important;
        margin-right: 150px !important;
    }
    .page-title {
    display: -ms-flexbox;
    -ms-flex-align: center;
    align-items: center;
    -ms-flex-pack: justify;
    justify-content: space-between;
    -ms-flex-direction: row;
    flex-direction: row;
    padding: 8px 18px !important;
    box-shadow: 0 1px 2px rgba(0,0,0,.1);
    background-color: #D6EBFA !important;
    text-align: center;
}

.fa{
    font-size: 16px !important;
}
.content-header.page-title h2 {
    margin: 0;
    font-size: 22px!important;
    font-weight: 600!important;
    color: #222!important;
}
@media only screen and (max-width: 991px){
    .table-title a {
        margin-top: 0px !important; 
        margin-right: -10px !important;
    }
}
@media only screen and (max-width: 860px){
    .box-header>.box-tools{
        position: relative !important;
        margin-right: 5px !important;
        margin-top: 0px !important;
    }
}
@media only screen and (max-width: 490px){
    div.dataTables_wrapper div.dataTables_filter{
        width: 100%;
        display: flex;
    }
    div.dataTables_wrapper div.dataTables_filter label{
        width: 84%;
    }
    .table-title a {
        margin-top: -34px !important;
        margin-right: 10px !important;
    }
    .box-header>.box-tools {
        position: absolute !important;
        margin-top: 51px !important;
        margin-right: 120px !important;
    }
    .box-header {
        padding: 10px !important;
    }
}

.panel-title {
    font-size: 20px;
}

.pull-right-add {
    position: absolute;
    left: 88%;
    z-index: 9;
    padding-right: 85px;
}

.panel-title {
    font-size: 20px;
}

.add-btns {
    float: right;
    margin-bottom: -34px;
    position: relative;
    z-index: 1;
    right: 10px;
}

</style>
     <div class="main">
      <!-- MAIN CONTENT -->
      <?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $userrights=DB::table('employees')->where('id',$employeeID)->first();
?>
      <section class="content-header">
              <h1 class="panel-title"> Schedule<span style="float:right;">View / Edit</span></h1>
      </section>
      @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <div class="panel-body">
              <div class="panel-body-form">
              
                <div class="col-md-12">
                  
                  <div class="row">
                     @if ( session()->has('success') )
                     <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                     @endif
                  </div>
          
                </div>
                
                <div class="col-md-12">
                  <div class="table-responsive">
                   <table class="table table-bordered" id="NotesDataTableline1">
                      <div class="add-btns">
                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                        <a href="{{route('empschedulesetup.create')}}" class="btn btn-primary btn-block add_new_emp">Add New Schedule</a>
                        @else
                         @if($userrights->emp_add_schedule_rights == '1')
                      <a href="{{route('empschedulesetup.create')}}" class="btn btn-primary btn-block add_new_emp">Add New Schedule</a>
                      @endif
                      @endif
                    </div>
                      <thead>
                        <tr>
                          <th style="text-align:center;" ># </th>  
                          <th style="text-align:center;">Duration</th>
                          <th style="text-align:center;">Start Date</th>
                          <th style="text-align:center;">End Date</th>
                          <th style="text-align:center;" class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      
                       @foreach($schedule as $employ)
                        <tr>
                          <td style="text-align:center;">{{$loop->index+1}}</td>    
                         <td>{{$employ->duration}}</td>
                            <td>{{$employ->sch_start_date}}</td>
                            <td style="text-align:center;">{{$employ->sch_end_date}}</td>


                            <td style="display: flex; justify-content: center; margin-bottom: 10px;">
                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <a class="btn-action btn-view-edit" href="{{route('empschedulesetup.edit', $employ->id)}}"><i class="fa fa-edit" style="color: #337ab7;"></i></a>
                                @else
                                @if($userrights->emp_edit_schedule_rights == '1')
                                <a class="btn-action btn-view-edit" href="{{route('empschedulesetup.edit', $employ->id)}}"><i class="fa fa-edit" style="color: #337ab7;"></i></a>
                                @endif
                                @endif
                            <form action="{{ route('empschedulesetup.destroy',$employ->id) }}" method="post" style="display:none" id="delete-id-{{$employ->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                      {event.preventDefault();document.getElementById('delete-id-{{$employ->id}}').submit();} else{event.preventDefault();}" href="" style="background: none !important;"><i class="fa fa-trash" style="color:#d9534f"></i></a>
                                      @else
                                      @if($userrights->emp_delete_schedule_rights == '1')
                                      <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                      {event.preventDefault();document.getElementById('delete-id-{{$employ->id}}').submit();} else{event.preventDefault();}" href="" style="background: none !important;"><i class="fa fa-trash" style="color:#d9534f"></i></a>
                                      @endif
                                      @endif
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
      @if($userrights->emp_view_schedule_rights == '1')
      
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <div class="panel-body">
              <div class="panel-body-form">
                <div class="col-md-12">
                  
                  <div class="row">
                     @if ( session()->has('success') )
                     <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                     @endif
                  </div>
          
                </div>
                
                <div class="col-md-12">
                  <div class="table-responsive">
                   <table class="table table-bordered" id="NotesDataTableline1">
                        <div class="add-btns">
                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                        <a href="{{route('empschedulesetup.create')}}" class="btn btn-primary btn-block add_new_emp">Add New Schedule</a>
                        @else
                         @if($userrights->emp_add_schedule_rights == '1')
                      <a href="{{route('empschedulesetup.create')}}" class="btn btn-primary btn-block add_new_emp">Add New Schedule</a>
                      @else
                      <a href="#" data-toggle="modal" data-target="#UserrightsModal"  class="btn btn-primary btn-block add_new_emp">Add New Schedule</a>
                      @endif
                      @endif
                    </div>
                      <thead>
                        <tr>
                          <th style="text-align:center;" ># </th>  
                          <th style="text-align:center;">Duration</th>
                          <th style="text-align:center;">Start Date</th>
                          <th style="text-align:center;">End Date</th>
                          <th style="text-align:center;" class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      
                       @foreach($schedule as $employ)
                        <tr>
                          <td style="text-align:center;">{{$loop->index+1}}</td>    
                         <td>{{$employ->duration}}</td>
                            <td>{{$employ->sch_start_date}}</td>
                            <td style="text-align:center;">{{$employ->sch_end_date}}</td>


                            <td style="display: flex; justify-content: center; margin-bottom: 10px;">
                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <a class="btn-action btn-view-edit" href="{{route('empschedulesetup.edit', $employ->id)}}"><i class="fa fa-edit" style="color: #337ab7;"></i></a>
                                @else
                                @if($userrights->emp_edit_schedule_rights == '1')
                                <a class="btn-action btn-view-edit" href="{{route('empschedulesetup.edit', $employ->id)}}"><i class="fa fa-edit" style="color: #337ab7;"></i></a>
                                @else
                                <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit" style="color: #337ab7;"></i></a>
                                @endif
                                @endif
                            <form action="{{ route('empschedulesetup.destroy',$employ->id) }}" method="post" style="display:none" id="delete-id-{{$employ->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                      {event.preventDefault();document.getElementById('delete-id-{{$employ->id}}').submit();} else{event.preventDefault();}" href="" style="background: none !important;"><i class="fa fa-trash" style="color:#d9534f"></i></a>
                                      @else
                                      @if($userrights->emp_delete_schedule_rights == '1')
                                      <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                      {event.preventDefault();document.getElementById('delete-id-{{$employ->id}}').submit();} else{event.preventDefault();}" href="" style="background: none !important;"><i class="fa fa-trash" style="color:#d9534f"></i></a>
                                     @else
                                      <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal" style="background: none !important;"><i class="fa fa-trash" style="color:#d9534f"></i></a>
                                      @endif
                                      @endif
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
      <h3 style="text-align: center">You have no access. Please ask administrator.</h3>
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
<style>th{ text-align:center}</style>

<script>
    var table10category = $('#NotesDataTableline1').DataTable( {
                    dom: 'Bfrtlip',
                    "oLanguage": { "sSearch": "Search" },
                    "autoWidth": false,
                    "columnDefs": [ {
                        "searchable": true,
                                           },
                    {
                        "searchable": false,
                   }
                    ], buttons: [
            /* {
                extend:    'copyHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                titleAttr: 'Copy',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            }, */
            {
                extend:    'excelHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'csvHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                titleAttr: 'CSV',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'pdfHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                titleAttr: 'PDF',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'print',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                titleAttr: 'Print',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            }
        ],
        } );
$(document).ready(function() {
    
$('input.global_filter').on( 'keyup click', function () {
        filterGlobal();
    } );
 
    $('input.column_filter').on( 'keyup click', function () {
        filterColumn( $(this).parents('tr').attr('data-column') );
    } );
  table.on( 'order.dt search.dt', function () {
       table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
          cell.innerHTML = i + 1;
          table.cell(cell).invalidate('dom'); 
       } );
    } ).draw();
       table.columns(6)
        .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)
        .draw();
    $("#choice").on("change",function(){
 var _val = $(this).val();//alert(_val);
 
 if(_val == 'Inactive'){   
        table.columns(6).search(_val).draw();
  }
 else if(_val == 'New'){   
        table.columns(6).search(_val).draw();
  }
  else if(_val == 'Active'){  //alert();
         table.columns(6).search(_val).draw();
          table.columns(6)
        .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)
        .draw();
  }
  else{
        table
        .columns()
        .search('')
        .draw(); 
  }
  })
} );

   	</script>
    <style>
        .table-title a {
    display: inline-block;
    float: right;
    font-size: 14px;
    color: #FFF;
    background: #e67300;
    padding: 2px 15px 2px;
    border: 1px solid #333;
}
        </style>

        <script type="text/javascript">
   $(document).ready(function() {
    $('#sampleTable3bank').DataTable( {
        dom: 'Bfrtlip',
        "oLanguage": { "sSearch": "Search" },
        "autoWidth": false,
       "columns": [
                     { "width": '3%' },
                     { "width": '5%' },
                     { "width": '35%' },
                     { "width": '35%' },
                     { "width": '7%' }
                  ],
        buttons: [
           /*  {
                extend:    'copyHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                titleAttr: 'Copy',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            }, */
            {
                extend:    'excelHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'csvHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                titleAttr: 'CSV',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'pdfHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                titleAttr: 'PDF',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'print',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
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

