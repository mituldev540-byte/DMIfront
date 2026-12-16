@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style>
/*.content-wrapper{
    margin-top: 30px !important;
}*/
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
    padding: 0px 10px!important;
}
</style>
  <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1 class="panel-title"> Language Setting<span style="float:right;">View / Edit</span></h1>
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
          
                </div>
                
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="sampleTable3bank">
                            <div class="col-md-2 pull-right-add">
                                <a href='{{url('/Ganesh-Admin/language/create')}}' class="btn btn-primary btn-block add_new_emp">Add Language</a>
                            </div>
                            <thead>
                                <tr>
                                    <th style="text-align:center;" ># </th>  
                                    <th style="text-align:center;">Language Name</th>
                                    <th style="text-align:center;" class="noExport">Action</th>
                                </tr>
                            </thead>
                      <tbody>
                      
                       @foreach($language_setting as $language)
                        <tr>
                          <td style="text-align:center;">{{$loop->index+1}}</td>    
                          <td>{{$language->name ?? ''}}</td>
                          
                          <td style="text-align:center; display: block;">
                            <a class="btn-action btn-view-edit" href="{{route('language.edit',$language->id)}}"><i class="fa fa-edit"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$language->id}}').submit();} else{event.preventDefault();}" href="{{route('language.destroy',$language->id)}}"><i class="fa fa-trash"></i></a>
                            <form action="{{ route('language.destroy',$language->id) }}" method="post" style="display:none" id="delete-id-{{$language->id}}">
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
    $('#sampleTable3bank').DataTable( {
        dom: 'Bfrtip',
        "oLanguage": { "sSearch": "Search" },
        "autoWidth": false,
       "columns": [
                     { "width": '3%' },
                     { "width": '35%' },
                     { "width": '15%' },
                     
                  ],
        buttons: [
            {
                extend:    'copyHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                titleAttr: 'Copy',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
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