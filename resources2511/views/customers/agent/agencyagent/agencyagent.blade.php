@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style>
    .btn-primary {
    background-color: #52b6ef !important;
    border-color: #52b6ef !important;
}
.buttons-copy{
    display:none;
}
.btn-view-edit,.btn-delete {
    background: transparent;
}
.fa-edit{
    color: #0f4cc5!important;
}
.fa-trash{
    color: #ef1010!important;
}
.btn-primary {
    background-color: #52b6ef !important;
    border-color: #52b6ef !important;
}
.buttons-copy{
    display:none;
}
.btn-view-edit,.btn-delete {
    background: transparent;
}
.fa-edit{
    color: #0f4cc5!important;
}
.fa-trash{
    color: #ef1010!important;
}
</style>
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1>Agencyagent Login Page</h1>
      </section>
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
          <div class="row">
                    <!--<div class="col-md-3 pull-right">
                      <a href='{{url('/VARR-Admin/employee-setup/create')}}' class="btn btn-primary btn-block add_new_emp">Add New </a>-->
                  </div>
                </div>
                
                <div class="col-md-12">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="sampleTable3">
                      <thead>
                        <tr>
                          <th>Description </th>
                          <th>Image</th>
                          <th style="width:10%;" class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                      
                       @foreach($employee as $empscreen)
                        <tr>
                          <td>{{$empscreen->details }}</td>
                          <!--<td>{{$empscreen->photo}}</td>-->
                          <td><img src="{{s3_public_url('agencyagent/img')}}/{{$empscreen->photo}}" alt="img" class="main-image" style="width: 300px;"/></td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agencyagent.edit',$empscreen->id)}}"><i class="fa fa-edit"></i></a>
<!--<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
            {event.preventDefault();document.getElementById('delete-id-{{$empscreen->id}}').submit();} else{event.preventDefault();}" href="{{route('employee-setup.destroy',$empscreen->id)}}"><i class="fa fa-trash"></i></a>-->
<form action="{{ route('employee-setup.destroy',$empscreen->id) }}" method="post" style="display:none" id="delete-id-{{$empscreen->id}}">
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
    </div>
         
<script type="text/javascript">

    $(document).ready(function() {
//    $('#sampleTable3').DataTable( {
//        dom: 'Bfrtip',
//        
//        buttons: [
//            {
//                extend:    'copyHtml5',
//                text:      '<img src="{{URL::asset('admincss/img/icon_copy.png')}}">',
//                titleAttr: 'Copy'
//            },
//            {
//                extend:    'excelHtml5',
//                text:      '<img src="{{URL::asset('admincss/img/icon_xlsx.png')}}">',
//                titleAttr: 'Excel'
//            },
//            {
//                extend:    'csvHtml5',
//                text:      '<img src="{{URL::asset('admincss/img/icon_csv.png')}}">',
//                titleAttr: 'CSV'
//            },
//            {
//                extend:    'pdfHtml5',
//                text:      '<img src="{{URL::asset('admincss/img/icon_pdf.png')}}">',
//                titleAttr: 'PDF'
//            },
//            {
//                extend:    'print',
//                text:      '<img src="{{URL::asset('admincss/img/icon_print.png')}}">',
//                titleAttr: 'Print'
//            }
//        ]
//
//    } );
} );

</script>

@endsection()



