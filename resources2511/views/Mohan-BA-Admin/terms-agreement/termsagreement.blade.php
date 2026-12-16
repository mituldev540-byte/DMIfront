@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
<!-- MAIN -->
<style>
/*.content-wrapper{
    margin-top: 30px !important;
}*/
.dataTables_length, .dataTables_info {
    width: 28% !important;
    display: inline-block;
}
.dt-buttons{
    display:none !important;
}
.pull-right-add {
    position: absolute;
    left: 83%!important;
    z-index: 9;
}
label{float:left;}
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

/* ===== */

div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center; margin-left: -880px;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
.add-btns {float: right;margin-bottom: -32px;position: relative;z-index: 1;}
.dataTables_filter {
	width: 40%;
	float: left;
	margin-top: 0px;
	margin-bottom: 10px;
}
.dataTables_info {
	float: unset;
	margin-bottom: 0px;
	text-align: right;
	vertical-align: top;
}
@media (max-width:1300px) {
  .table-responsive{overflow: hidden;}
  .table-responsive .table {display: block; overflow-x: auto;}
}

@media (max-width:550px) {
  .dataTables_filter{width: 100%;}
  .add-btns{margin-bottom: 10px;}
}
@media (max-width:991px) {
    .dataTables_length, .dataTables_info {
        width: 50% !important;
        display: inline-block;
    }
    .dataTables_info {
        float: unset;
        margin-bottom: 20px;
        text-align: right;
        vertical-align: top;
    }
}
@media (max-width:550px) {
    .dataTables_filter{width: 100%;}
    .dataTables_length, .dataTables_info {
        width: 100% !important;
        display: inline-block;
    }
    #sampleTable3who_length > label {
        float: unset;
    }
}

div.dataTables_wrapper div.dataTables_filter input {
    margin-left: 8.5em;
    display: inline-block;
    width: auto;
}
.dataTables_info {
    position: absolute;
}

</style>
<div class="main">
  <!-- MAIN CONTENT -->
  <section class="content-header">
    <h1 class="panel-title"> Terms & Condition / Agreement<span style="float:right;">View / Edit</span></h1>
  </section>
  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <div class="">
          <div class="box-header">
            
            <div class="col-md-12">
              
              <div class="row">
               @if ( session()->has('success') )
               <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
               @endif
             </div>
             
           </div>
           
           <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-bordered" id="sampleTable3who" style="margin-top: 40px !important;">
                <div class="add-btns">
                  <a href="{{url('/Ganesh-Admin/termsagreement/create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0; min-width:100px;">Add</a>
                </div>
                <thead>
                  <tr>
                    <th style="text-align:center;width:5% !important;" ># </th>  
                    <th style="text-align:center;">Title</th>
                    <th style="text-align:center; min-width:600px;">Description</th>
                    <th style="text-align:center;">Panel Name</th>
                    <th style="text-align:center;">Location</th>
                    <th style="text-align:center;width:7% !important;" class="noExport">Action</th>
                  </tr>
                </thead>
                <tbody>
                  
                 @foreach($termsagreement as $terms)
                 <tr>
                  <td style="text-align:center;padding: 10px 0px;">{{$loop->index+1}}</td>    
                  <td>{{$terms->title}}</td>
                  <td>{{$terms->description}}</td>
                  <td>{{$terms->panel_title}}</td>
                  <td>{{$terms->location}}</td>
                  <td style="text-align:center; display:flex; justify-content: center;">
                    <a class="btn-action btn-view-edit" href="{{route('termsagreement.edit',$terms->id)}}" style="margin: 0;"><i class="fa fa-edit" style="margin: 0;"></i></a>
                    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                    {event.preventDefault();document.getElementById('delete-id-{{$terms->id}}').submit();} else{event.preventDefault();}" href="{{route('termsagreement.destroy',$terms->id)}}" style="margin: 0;"><i class="fa fa-trash"></i></a>
                    <form action="{{ route('termsagreement.destroy',$terms->id) }}" method="post" style="display:none" id="delete-id-{{$terms->id}}">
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>

  <script type="text/javascript">
  var table = $('#sampleTable3who').DataTable({

dom: 'Bfrtlip',

"columnDefs": [{

    "searchable": true,

    "orderable": true,

    "targets": [1,2]

},

],

"order": [

    [1, 'asc']

],

buttons: [

{

extend:    'excelHtml5',

title: 'List of Ratings',

text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',

titleAttr: 'Excel',

exportOptions: {

    columns: "thead th:not(.noExport)"

}

},

{

extend:    'csvHtml5',

title: 'List of Ratings',

text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_csv.png">',

titleAttr: 'CSV',

exportOptions: {

    columns: "thead th:not(.noExport)"

}

},

{

extend:    'pdfHtml5',

title: 'List of Ratings',

text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_pdf.png">',

titleAttr: 'PDF',

exportOptions: {

    columns: "thead th:not(.noExport)"

}

},

{

extend:    'print',

text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_print.png">',

titleAttr: 'Print',

exportOptions: {

    columns: "thead th:not(.noExport)"

}

}

]

});
</script>
    @endsection()

