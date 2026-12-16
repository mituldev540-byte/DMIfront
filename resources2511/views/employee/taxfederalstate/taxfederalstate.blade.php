@extends('employee.employeelayouts.app')
@section('main-content')
<style>
div.dataTables_wrapper div.dataTables_filter {

    margin-bottom: -8px !important;
    margin-top:5px !important;
}
</style>
<style>
.buttons-excel:hover{
   background: #008d4c !important;

}
.buttons-pdf:hover{
   background: #f6f6f6  !important;
}

.buttons-print:hover{
   background: #367fa9 !important;
}


.fa{
    font-size: 16px !important;
}
.box-header .table-title a {
	margin: 0px 5px;
	border: transparent;
	font-size: 14px;
	color: #FFF;
	background: #e67300;
	padding: 2px 15px 2px;
	border: 1px solid #333;
}

.box-header .table-title a:last-child{ background:#367fa9 ; }
div.dataTables_filter > label {display: flex;align-items: center;width: 100%;}
div.dataTables_wrapper div.dataTables_filter {margin-bottom: 0px;max-width: 250px;}
</style>
<div class="main">
 <!-- Content Header (Page header) -->
 <section class="content-header page-title" style="">
     <div class="">
         <div class="" style="text-align:center;">
             <h2>List of State Tax Authorities <span style="text-align:right;padding-right: 20px !important;position: absolute;right: 0;">Add / View / Edit</span></h2>
         </div>

     </div>
 </section>
 <!-- Main content -->
 <section class="content">
   <div class="row">
       <!--<div class="branch">Federal</div>-->
       <div class="col-md-12">
         @if ( session()->has('success') )
         <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
         @endif

         <div class="box box-success">
           <div class="box-header " style="padding:0px;">
               <!-- <h3 class="box-title">Tax Authorities / Form</h3>-->
               <div class="box-tools pull-right" style="position:absolute;margin-bottom:10px;margin-top:3px;z-index:9999;margin-right:135px;">
                <div class="table-title">

                  <a href="{{route('taxfederal.create_stateauthority',$id)}}">Add New</a>
                   <a  class="marginleft" href="{{url('employee/taxfederal')}}">Back</a>
              </div>
          </div>
      </div>
      <div class="col-md-12">
        <div class="table-responsive">
          <table class="table table-hover table-bordered" id="example">
             <thead>
                <tr>
                   <th>No</th>
                   <th>State</th>
                   <th>Type of Entity</th>
                   <th>Type Of Tax</th>
                   <th>Form No</th>
                   <th>Due Date</th>
                   <th>Extension Due Date</th>
                   <th>Action</th>
               </tr>
           </thead>
           <tbody>
            <?php 
            $statetax_state =array();
            foreach($clienttaxstate as $value) 
            {
               $statetax_state[]=$value->statetax;
            }
            ?>
            @foreach($stateauthority as $bus)
            <tr>
               <td style="text-align:center;">{{$loop->index + 1}}</td>
               <td> <a class="" href="{{route('taxfederal.editstatetax', [$bus->id,$bus->fadral_id])}}">{{$bus->statename}}</a></td>
               <td>{{$bus->authority_name}}</td>	
               <td>{{$bus->typeofform}}</td>
               <td>{{$bus->formname}}</td>	
               <td style="text-align:center;">{{$bus->due_date}}</td>	
               <td style="text-align:center;">{{$bus->extension_due_date}}</td>	
                
               <td style="text-align:center;">

               <a class="btn-action btn-view-edit" href="{{route('taxfederal.editstatetax', [$bus->id,$bus->fadral_id])}}"><i class="fa fa-edit"></i></a>
                    <?php 
                    If(in_array($bus->statename, $statetax_state))
                    {

                    }else{
                    ?>
                      <form action="{{ route('taxfederal.delete_state_authority',[$bus->id,$bus->fadral_id]) }}" method="get" style="display:none" id="delete-id-{{$bus->id}}">
                    {{csrf_field()}} 
                    </form>

                     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                         {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                    <?php } ?>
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
</section>
<!--</div>-->

<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#example').DataTable({
                dom: 'Bfrtlip', // Removed 'B' from 'Bfrtlip'
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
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

    });
});
</script>

@endsection()