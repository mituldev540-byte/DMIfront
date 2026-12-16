@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp

<style>
    /*.content-wrapper{

    margin-top: 30px !important;

}*/

    .dt-buttons {

        text-align: right;

    }

    .pull-right-add {

        left: 67% !important;

    }

    .btn-primary {

        background-color: #52b6ef !important;

        border-color: #52b6ef !important;

    }

    .buttons-copy {

        display: none;

    }

    .btn-view-edit,
    .btn-delete {

        background: transparent;

    }

    .btn_edit {
        background: #00ff2a !important;
        color: black;
    }
    .btn_edit:hover {
        background: #00ff2a !important;
        color: black;
    }
    div#example_paginate {
    margin-top: 10px;
}
.pagination>.active>a, .pagination>.active>a:focus, .pagination>.active>a:hover, .pagination>.active>span, .pagination>.active>span:focus, .pagination>.active>span:hover {
    z-index: 3;
    color: #fff;
    cursor: default;
    background-color: #337ab7;
    border-color: #337ab7;
}
a.paginate_button.current {
    z-index: 3;
    color: #fff;
    cursor: default;
    background-color: #337ab7;
    border-color: #337ab7;
}
    /* .fa-edit {

        color: #0f4cc5 !important;

    } */

    .fa-trash {

        color: #ef1010 !important;

    }


    .btn-block {

        width: 62% !important;

    }

    .btn-block {

        width: 72% !important;

    }



    .dt-button {

        width: 11% !important;

    }

    .dt-button img {

        width: 100% !important;

    }

    .pull-right-add {

        left: 81%;

    }

    /* ===== */


    /* section.content-header h1 {
        margin: 10px 0;
        font-size: 2em;
        padding: 0 15px;
    } */

    .table>thead>tr>th {
        padding-right: 30px !important;
        white-space: nowrap;
        /* width: auto !important; */
    }

    table.dataTable thead .sorting::after,
    table.dataTable thead .sorting_asc::after,
    table.dataTable thead .sorting_desc::after,
    table.dataTable thead .sorting_asc_disabled::after,
    table.dataTable thead .sorting_desc_disabled::after {
        bottom: 4px;
    }

    .table>tbody>tr>td {
        white-space: nowrap;
    }

    .table-responsive {
        width: 100%;
        border: none;
        overflow-y: hidden;
        margin-top: 10px;
    }

    .dt-buttons {
        float: right;
        margin-bottom: 0px;
    }
    div#example_filter {
        margin-bottom: 5px;
    }

    /* .dataTables_filter {
        width: 250px !important;
        float: none;
        display: inline-block;
        position: absolute;
        top: 0px;
        left: 0;
        padding-left: 15px;
    } */

    .dataTables_filter label {
        display: flex;
        align-items: center;
    }

    div.dataTables_wrapper div.dataTables_filter input {
        width: 100% !important;
    }

    .bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 15px 0;
        flex-wrap: wrap;
        row-gap: 15px;
    }
    .content-header>h1 {
    margin: 0;
    font-size: 24px;
}
    @media (max-width: 992px) {
        .dataTables_filter {
            top: -40px;
        }
    }

    @media (max-width: 576px) {

        section.content-header h1 {
            font-size: 1.6em;
        }
    }

    @media (max-width:480px) {

        section.content-header h1 {
            font-size: 1.4em;
        }
    }

    @media only screen and (min-width: 421px) and (max-width: 768px) {
        .panel-body {
            margin-top: 0px !important;
        }
    }
</style>

<!-- MAIN -->



<div class="main">

    <section class="content-header">

        <h1>List of Member<span style="float:right;">View / Edit</span></h1>

    </section>

<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $emp=DB::table('employees')->where('id',$employeeID)->first();
?>

    <!-- MAIN CONTENT -->

    @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="">



                        <div class="col-md-12">

                            <div class="table-responsive">

                                <table class="table table-bordered" id="example">

                                    <!-- <div class="col-md-3 pull-right-add">

                            <a href="{{route('customer.create')}}" class="btn btn-primary btn-block">Add Member</a>

                        </div> -->

                                    <thead>

                                        <tr>

                                            <th style="text-align: center;width: 20px;">No </th>

                                            <th style="text-align: center;width: 161px;">Member ID</th>

                                            <th style="text-align: center;width: 620px;">Member Name</th>

                                            <th style="text-align: center;width: 700px;">Email ID</th>

                                            <th style="text-align: center;width: 160px;">Telephone</th>

                                            <th style="text-align: center;width: 130px;">Status</th>

                                            <th style="text-align: center; width: 100px;" class="noExport">Action</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($inquiries as $customer)



                                        <tr>

                                            <td style="text-align:center;">{{$loop->index+1}}</td>

                                            <td style="text-align:center;">{{$customer->filename}}</td>

                                            <td><a class="btn-action" style="color:#3287B2" href="#">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a></td>

                                            <td>{{$customer->position}}</td>

                                            <td style="text-align:center;">{{$customer->telephone1}}</td>

                                            <td style="text-align:center;">
                                                
                                                @if($customer->status == 1)

                                                <a href="#" class="action_btn btn_edit">Active</a>

                                                @else

                                                <a class="action_btn btn-delete" style="background:#d9534f" href="">Inactive</a>

                                                @endif

                                            </td>
                                            
                                            <td style="text-align:center;">
                                            @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                                                <a class="btn-action btn-view-edit" href="#"><i class="fa fa-edit"></i></a>
                                                @else
                                                @if($emp->memRegistration_emp_rights_edit == '1')
                                                <a class="btn-action btn-view-edit" href="#"><i class="fa fa-edit"></i></a>
                                               
                                                @endif
                                                @endif
                                                @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
				                                 {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeemember_registration.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>
                                                 @else
                                                 @if($emp->memRegistration_emp_rights_delete == '1')
                                                 <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
				                                 {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeemember_registration.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>
                                               
                                                 @endif
                                                 @endif
                                                <form action="{{ route('employeemember_registration.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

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
    @if($emp->memRegistration_emp_rights_view == '1')
    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">



                        <div class="col-md-12">

                            <div class="table-responsive">

                                <table class="table table-bordered" id="example">

                                    <!-- <div class="col-md-3 pull-right-add">

                            <a href="{{route('customer.create')}}" class="btn btn-primary btn-block">Add Member</a>

                        </div> -->

                                    <thead>

                                        <tr>

                                            <th style="text-align:center;">No </th>

                                            <th style="text-align:center;">Member ID</th>

                                            <th style="text-align:center;">Member Name</th>

                                            <th style="text-align:center;">Email ID</th>

                                            <th style="text-align:center;">Tel. Number</th>

                                            <th style="text-align:center;">Status</th>

                                            <th style="text-align:center;" class="noExport">Action</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($inquiries as $customer)



                                        <tr>

                                            <td style="text-align:center;">{{$loop->index+1}}</td>

                                            <td style="text-align:center;">{{$customer->filename}}</td>

                                            <td><a class="btn-action" style="color:#3287B2" href="#">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a></td>

                                            <td>{{$customer->position}}</td>

                                            <td style="text-align:center;">{{$customer->telephone1}}</td>

                                            <td style="text-align:center;">
                                                
                                                @if($customer->status == 1)

                                                <a href="#" class="action_btn btn_edit">Active</a>

                                                @else

                                                <a class="action_btn btn-delete" style="background:#d9534f" href="">Inactive</a>

                                                @endif

                                            </td>
                                            
                                            <td style="text-align:center;">
                                            @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                                                <a class="btn-action btn-view-edit" href="#"><i class="fa fa-edit"></i></a>
                                                @else
                                                @if($emp->memRegistration_emp_rights_edit == '1')
                                                <a class="btn-action btn-view-edit" href="#"><i class="fa fa-edit"></i></a>
                                                @else
                                                 <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                                                @endif
                                                @endif
                                                @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
				                                 {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>
                                                 @else
                                                 @if($emp->memRegistration_emp_rights_delete == '1')
                                                 <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
				                                 {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>
                                                 @else
                                                   <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                                                 @endif
                                                 @endif
                                                <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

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
<script>
    $(document).ready(function() {

        var table = $('#sampleTable4').DataTable({

            dom: 'Bfrtlip',

            "oLanguage": {
                "sSearch": "Search"
            },

            "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": [1, 2, 3, 4, 5]

                },

                {

                    "searchable": false,

                    "orderable": false,

                    "targets": [0, 6]

                }

            ],

            "order": [
                [1, 'desc']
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



        });

        $('input.global_filter').on('keyup click', function() {

            filterGlobal();

        });



        $('input.column_filter').on('keyup click', function() {

            filterColumn($(this).parents('tr').attr('data-column'));

        });

        table.on('order.dt search.dt', function() {

            table.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {

                cell.innerHTML = i + 1;

            });

        }).draw();



        table

            .columns(7)

            .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

            .draw();

        table

            .columns(7)

            .search('^(?:(?!Approval).)*$\r?\n?', true, false)

            .draw();

        $("#choice").on("change", function() {

            var _val = $(this).val(); //alert(_val);



            if (_val == 'In-Active') {

                table.columns(7).search(_val).draw();

            } else if (_val == 'Active') { //alert();

                table.columns(7).search(_val).draw();

                table

                    .columns(7)

                    .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

                    .draw();

                table.columns(7).search(_val).draw();

                table

                    .columns(7)

            } else if (_val == 'Approval') { //alert();

                table.columns(7).search(_val).draw();

                table

                    .columns(7)

                    .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

                    .draw();

                table

                    .columns(7)

                    .search('^(?:(?!Active).)*$\r?\n?', true, false)

                    .draw();

            } else {

                table

                    .columns()

                    .search('')

                    .draw();

            }

        })

    });





    function filterGlobal() {

        $('#example').DataTable().search(

            $('#global_filter').val(),

            $('#global_regex').prop('checked'),

            $('#global_smart').prop('checked')

        ).draw();

    }



    function filterColumn(i) {

        $('#example').DataTable().column(i).search(

            $('#col' + i + '_filter').val(),

            $('#col' + i + '_regex').prop('checked'),

            $('#col' + i + '_smart').prop('checked')

        ).draw();

    }





    $("#types").on('change', function() {

        // For unique choice

        var selVal = $("#types option:selected").val();

        if (selVal == 'Type')

        {

            $('#filter_global').hide();

            $('#filter_col3').hide();

            $('#filter_col4').hide();

            $('#filter_col5').hide();

            $('#filter_col6').hide();

            $('#filter_col7').hide();

            $('#filter_col2').show();

        } else if (selVal == 'EE / User ID')

        {

            $('#filter_col7').hide();

            $('#filter_global').hide();

            $('#filter_col2').hide();

            $('#filter_col4').hide();

            $('#filter_col5').hide();

            $('#filter_col6').hide();

            $('#filter_col3').show();

        } else if (selVal == 'Employee Name')

        {

            $('#filter_global').hide();

            $('#filter_col2').hide();

            $('#filter_col3').hide();

            $('#filter_col5').hide();

            $('#filter_col6').hide();

            $('#filter_col4').show();

            $('#filter_col7').hide();

        } else if (selVal == 'Email ID')

        {

            $('#filter_global').hide();

            $('#filter_col2').hide();

            $('#filter_col7').hide();

            $('#filter_col3').hide();

            $('#filter_col4').hide();

            $('#filter_col6').hide();

            $('#filter_col5').show();

        } else if (selVal == 'Tel. Number')

        {

            $('#filter_global').hide();

            $('#filter_col2').hide();

            $('#filter_col3').hide();

            $('#filter_col4').hide();

            $('#filter_col5').hide();

            $('#filter_col7').hide();

            $('#filter_col6').show();

        } else if (selVal == 'Tel. Number')

        {

            $('#filter_global').hide();

            $('#filter_col2').hide();

            $('#filter_col3').hide();

            $('#filter_col4').hide();

            $('#filter_col5').hide();

            $('#filter_col6').hide();

            $('#filter_col7').show();

        } else {

            $('#filter_global').show();

            $('#filter_col3').hide();

            $('#filter_col4').hide();

            $('#filter_col5').hide();

            $('#filter_col6').hide();

            $('#filter_col7').hide();

            $('#filter_col2').hide();

        }

    });
</script>
<script>
    $(document).ready(function() {
        var table2 = $('#example').DataTable({
           dom: 'Bfrtlip', 
           "columnDefs": [{
               "searchable": true,
               "orderable": true,
               "targets": 0
           }],
       "order": [
           [1, 'asc']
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

       
       });
    });
</script>


@endsection()