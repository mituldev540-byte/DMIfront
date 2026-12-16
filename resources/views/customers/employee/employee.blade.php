@extends('customers.layouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
    .dt-buttons {
        text-align: right;
    }

    .alert-success {
        color: #0f0f0f;
        background-color: #79c879;
        border-color: #3c763d;
    }

    .main-content {
        padding: 0 !important;
    }

    .btn-block {
        display: block;
        width: 100% !important;
    }

    .pull-right-add {
        left: 65% !important;
        width: 20%;
    }

    .dt-button img {
        width: 100% !important;
    }

    .dt-button {
        width: 10% !important;
    }

    .btn-primary {
        background-color: #52b6ef !important;
        border-color: #52b6ef !important;
    }

    .fa-edit {
        color: #0f4cc5 !important;
        padding: 5px;
    }

    .fa-trash {
        color: #ef1010 !important;
        padding: 5px;
    }

    .buttons-copy {
        display: none;
    }

    .T_Number {
        width: 110px !important;
    }

    .btn-delete {
        background: red;
    }


    /* ==== */

    .table>thead>tr>th {padding-right: 25px !important;white-space: nowrap;}

    table.dataTable thead .sorting::after,    table.dataTable thead .sorting_asc::after,    table.dataTable thead .sorting_desc::after,    table.dataTable thead .sorting_asc_disabled::after,    table.dataTable thead .sorting_desc_disabled::after {        bottom: 5px;        right: 5px;    }
    div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    #example_paginate {position: absolute;right: 150px;top: 0;}
    #customPagination {	margin-top: -30px !important; float: right;}
    .bottom {display: flex;align-items: center;	flex-wrap: wrap;row-gap: 5px; position: relative;}
    #example_length {width: 50%;}
    .table-responsive{width: 100%; overflow-y: hidden;}
    .dataTables_filter {width: auto;}
    .top-box {display: flex;align-items: center;justify-content: space-between;margin-left: 300px;margin-bottom: -30px;position: relative;}
    .top-box .drop-box .dropdown {	display: flex;	align-items: center;}
    .add-employee {position: absolute;right: 170px;}

    @media (max-width:1100px) {
        .top-box {	margin-left: 0;	margin-bottom: 10px;}
        .table-responsive{overflow: hidden;}
        .table-responsive .table{display: block; overflow-x: auto;}
    }
    @media (max-width:991px) {
        section.content-header.page-title h1 {text-align: center; width: 100%;}
        #example_paginate {position: unset;}
        #customPagination {margin-top: 0px !important;}
        .bottom {justify-content: space-between;}
    }


    @media (max-width:767px) {
        #example_length {text-align: left;}
    }

    @media (max-width:720px) {
        .content-header.page-title h2 > span{
            position: unset !important;
            display: block;
        }
    }

    @media (max-width: 666px) {
        .content-header.page-title h2 {	text-align: center !important;}
    }

    @media (max-width: 580px) {
        .top-box {flex-wrap: wrap;row-gap: 8px;}
        .add-employee {position: unset;}
        .check-box {margin-left: auto;}
    }

    @media (max-width: 480px) {
        #example_paginate {	width: 100% !important;}
        #customPagination {	margin-top: 0px !important;}
    }



    @media (min-width:767px) and (max-width:810px) {
        .top-box {flex-wrap: wrap;row-gap: 8px;}
        .add-employee {position: unset;}
        .check-box {margin-left: auto;}
    }
</style>


<div class="main">

    <section class="content-header">
        <h1 class="panel-title">List of Employee / User<span style="float:right;">View / Edit</span></h1>
    </section>
    <div class="main-content">
        <div class="container-fluid">

            <div class="panel" style="margin-top: 7px;">
                <div class="panel-body">
                    <div class="panel-body-form">
                        <div class="col-md-12">
                            <div class="row">
                                @if ( session()->has('success') )
                                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                                @endif
                                @if ( session()->has('error') )
                                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                                @endif

                            </div>
                        </div>
                        <div class="col-md-12">
                          <div class="top-box">

                            <div class="drop-box">
                                <div class="dropdown">
                                    <label style="white-space: nowrap;">Filter : &nbsp;</label>
                                    <select style="width: 95px;" class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                                        <option value="A">All</option>
                                        <option value="Y">Active</option>
                                        <option value="N">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="add-employee">
                                <a href='{{url('/customers/memberemployee/create')}}' class="btn btn-primary btn-block add_new_emp">Add Employee / User</a>
                            </div>
                              
                            <div class="check-box">  
                                <input type="checkbox" name="" readonly class="color1" style="background:#b9f0b2">&nbsp;&nbsp;User&nbsp;&nbsp;
                                <input type="checkbox" class="color2" name="" readonly style="background: #fff;">&nbsp;&nbsp;&nbsp;&nbsp;Employee
                            </div>
                          </div>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="example">
                                    <thead>
                                        <tr class="content">
                                            <th style="text-align:center;">No </th>
                                            <th style="text-align:center;">Type </th>
                                            <th style="text-align:center;">EE / User ID </th>
                                            <th style="text-align:center;">EE / User Name</th>

                                            <th style="text-align:center;" class="T_Number">Tel. Number</th>
                                            <th style="text-align:center;">Email</th>
                                            <th style="text-align:center;">Status</th>
                                            <th style="text-align:center;width:10%;" class="noExport">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="dvPassport" style="display:none;">
                                        @foreach($emp as $com)
                                        @if($com->type=="User")
                                        <tr style="background-color: #b2f8b0;">
                                            @else
                                        <tr>
                                            @endif
                                            <td style="text-align:center;">{{$loop->index+1}}</td>
                                            <td style="text-align:center;">@if($com->type=="User") U @elseif($com->type=="Employee") EE @endif</td>
                                            <td style="text-align:center;">{{$com->employee_id }}</td>
                                            <td><a class="btn-action" href="{{route('memberemployee.edit',$com->id)}}">{{$com->fname.' '.$com->mname.' '.$com->lname}}</a></td>

                                            <td style="text-align:center;">{{$com->telephone1}}</td>
                                            <td>{{$com->email}}</td>
                                            <td style="text-align:center;" style="pointer-events:none">@if($com->status==1)<a class="action_btn btn_edit" style="pointer-events:none" href="">Active</a> @else <a class="action_btn btn-delete" style="pointer-events:none" href="">Inactive</a> @endif</td>
                                            <td style="text-align:center; display: block;">
                                                <a class="btn-action" href="{{route('memberemployee.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                                                <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('memberemployee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
                                                <form action="{{ route('memberemployee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tbody class="dvPassport1" style="display:none;">
                                        @foreach($empin as $com)
                                        @if($com->type=="User")
                                        <tr style="background-color: #b2f8b0;">
                                            @else
                                        <tr>
                                            @endif
                                            <td style="text-align:center;">{{$loop->index+1}}</td>
                                            <td style="text-align:center;">@if($com->type=="User") U @elseif($com->type=="Employee") EE @endif</td>
                                            <td style="text-align:center;">{{$com->employee_id }}</td>
                                            <td><a class="btn-action" href="{{route('memberemployee.edit',$com->id)}}">{{$com->fname.' '.$com->mname.' '.$com->lname}}</a></td>

                                            <td style="text-align:center;">{{$com->telephone1}}</td>
                                            <td>{{$com->email}}</td>
                                            <td style="text-align:center;" style="pointer-events:none">@if($com->status==1)<a class="action_btn btn_edit" style="pointer-events:none" href="">Active</a> @else <a class="action_btn btn-delete" style="pointer-events:none" href="">Inactive</a> @endif</td>
                                            <td style="text-align:center; display: block;">
                                                <a class="btn-action" href="{{route('memberemployee.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                                                <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('memberemployee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
                                                <form action="{{ route('memberemployee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tbody class="dvPassport2">
                                        @foreach($empinall as $com)
                                        @if($com->type=="User")
                                        <tr style="background-color: #b2f8b0;">
                                            @else
                                        <tr>
                                            @endif
                                            <td style="text-align:center;">{{$loop->index+1}}</td>
                                            <td style="text-align:center;">@if($com->type=="User") U @elseif($com->type=="Employee") EE @endif</td>
                                            <td style="text-align:center;">{{$com->employee_id }}</td>
                                            <td><a class="btn-action" href="{{route('memberemployee.edit',$com->id)}}">{{$com->fname.' '.$com->mname.' '.$com->lname}}</a></td>

                                            <td style="text-align:center;">{{$com->telephone1}}</td>
                                            <td>{{$com->email}}</td>
                                            <td style="text-align:center;" style="pointer-events:none">@if($com->status==1)<a class="action_btn btn_edit" style="pointer-events:none" href="">Active</a> @else <a class="action_btn btn-delete" style="pointer-events:none" href="">Inactive</a> @endif</td>
                                            <td style="text-align:center; display: block;">
                                                <a class="btn-action" href="{{route('memberemployee.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                                                <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('memberemployee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
                                                <form action="{{ route('memberemployee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div id="customPagination" >
                                <label for="pageInput">Page : &nbsp;</label>
                                <input type="number" id="pageInput" min="1" value="1" style="width: 50px;">
                                <button id="goToPage">Go</button>
                            </div>
                            
                        </div>
                        <!--<div class="col-md-12">
				<div class="row">
				<div class="col-md-4">
				<div class="dataTables_info" id="sampleTable3_info" role="status" aria-live="polite">Showing 1 to 4 of 4 entries</div>
				</div>
				<div class="col-md-8">
				<nav aria-label="Page navigation example " class="pull-right">
				<ul class="pagination">
				<li class="page-item"><a class="page-link" href="#">Previous</a></li>
				<li class="page-item"><a class="page-link" href="#">1</a></li>
				<li class="page-item"><a class="page-link" href="#">2</a></li>
				<li class="page-item"><a class="page-link" href="#">3</a></li>
				<li class="page-item"><a class="page-link" href="#">Next</a></li>
				</ul>
				</nav>
				</div>
				</div>
				</div>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var table = $('#sampleTable4').DataTable({
            dom: 'Bfrtip',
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
                    "targets": [0, 6, 7]
                }
            ],
            "pageLength": 10,
            "pagingType": 'full_numbers',
            "language": {
                "oPaginate": {
                    "sNext": '<i class="fa fa-forward"></i>',
                    "sPrevious": '<i class="fa fa-backward"></i>',
                    "sFirst": '<i class="fa fa-step-backward"></i>',
                    "sLast": '<i class="fa fa-step-forward"></i>'
                }
            },
            "order": [
                [1, 'asc']
            ],
             buttons: [
                        {
                            extend: 'copyHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'pdfHtml5',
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
        $('#goToPage').on('click', function() {
            var page = $('#pageInput').val();
            if (page > 0) {
                table.page(page - 1).draw('page');
            }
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
        if (selVal == 'Type') {
            $('#filter_global').hide();
            $('#filter_col3').hide();
            $('#filter_col4').hide();
            $('#filter_col5').hide();
            $('#filter_col6').hide();
            $('#filter_col7').hide();
            $('#filter_col2').show();
        } else if (selVal == 'EE / User ID') {
            $('#filter_col7').hide();
            $('#filter_global').hide();
            $('#filter_col2').hide();
            $('#filter_col4').hide();
            $('#filter_col5').hide();
            $('#filter_col6').hide();
            $('#filter_col3').show();
        } else if (selVal == 'Employee Name') {
            $('#filter_global').hide();
            $('#filter_col2').hide();
            $('#filter_col3').hide();
            $('#filter_col5').hide();
            $('#filter_col6').hide();
            $('#filter_col4').show();
            $('#filter_col7').hide();
        } else if (selVal == 'Email ID') {
            $('#filter_global').hide();
            $('#filter_col2').hide();
            $('#filter_col7').hide();
            $('#filter_col3').hide();
            $('#filter_col4').hide();
            $('#filter_col6').hide();
            $('#filter_col5').show();
        } else if (selVal == 'Tel. Number') {
            $('#filter_global').hide();
            $('#filter_col2').hide();
            $('#filter_col3').hide();
            $('#filter_col4').hide();
            $('#filter_col5').hide();
            $('#filter_col7').hide();
            $('#filter_col6').show();
        } else if (selVal == 'Tel. Number') {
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
<style type="text/css">
    .color1 {
        appearance: none;
        width: 15px;
        height: 15px;
        /* border: 2px solid #000; */
        /: ;
        Add a border to create the checkbox box /: ;
        outline: none;
        cursor: pointer;
        border-radius: 3px;
    }

    .color1:checked {
        background-color: #b9f0b2;
    }

    .color2 {
        appearance: none;
        width: 15px;
        height: 15px;
        border: 3.5px solid #000;
        /: ;
        Add a border to create the checkbox box /: ;
        outline: none;
        cursor: pointer;
        border-radius: 3px;
    }

    .color2:checked {
        background-color: #fff;
    }
</style>
<script>
    window.addEventListener('scroll', function() {
        var fixedElement = document.querySelector('.fixed-element');
        var content = document.querySelector('.content');

        if (window.scrollY > content.offsetTop - fixedElement.clientHeight) {
            fixedElement.classList.add('scrolling');
        } else {
            fixedElement.classList.remove('scrolling');
        }
    });
</script>

<style>
    .scrolling {
        position: relative !important;
        top: auto;

    }
</style>
<script type="text/javascript">
    $("#ddlPassport").change(function() {
        if ($('#ddlPassport option:selected').val() == 'Y') {
            $('.dvPassport').show();
            $('.dvPassport1').hide();
            $('.dvPassport2').hide();
        } else if ($('#ddlPassport option:selected').val() == 'N') {

            $('.dvPassport').hide();
            $('.dvPassport1').show();
            $('.dvPassport2').hide();
        } else {
            $('.dvPassport').hide();
            $('.dvPassport1').hide();
            $('.dvPassport2').show();
        }
    });
</script>
<script>
    $(document).ready(function() {
        $('#example').DataTable({
            "dom": '<"top"f>rt<"bottom"lp>',
            pagingType: 'full_numbers',
            lengthMenu: [10, 25, 50, 100],
            pageLength: 10, // Default number of records per page
        });
    });
</script>

@endsection()