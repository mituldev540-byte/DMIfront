@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">

  .dataTables_length, .dataTables_info {
	width: 23% !important;
	display: inline-block;
  }
    .dataTables_filter label input {
	margin-left: 10px;
	border: 2px solid #29abe2;
	padding: 6px 20px;
}
input[type="checkbox"], input[type="radio"] {
	width: 20px;
	height: 20px;
}
input[type="checkbox"], input[type="radio"] {
	margin: 4px 0 -4px;
	margin-top: 1px\9;
	line-height: normal;
}
    .check-box {
        margin-right: 180px;
    }
    .action_btn {
        padding: 1px 0;
    }
    .top {
        margin-top: -50px;
        position: absolute;
        margin-left: 160px;
    }
    label {
        display: inline-block;
        max-width: 100%;
        margin-bottom: 5px;
        font-weight: 500;
    }
    .table > tbody > tr > td, .table > tfoot > tr > td {
        line-height: 20px !important;
        /* height: 15px !important; */
        padding: 5px 5px !important;
        vertical-align: inherit;
    }
    .dt-buttons {
        text-align: right;
    }

    .alert-success {
        color: #0f0f0f;
        background-color: #79c879;
        border-color: #3c763d;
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
        width: 11% !important;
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
    .fa-edit, .fa-trash {
        margin-left: 0px;
    }

    /* ==== */
    .pagination {
        width: auto;
    }
    .table>thead>tr>th {padding-right: 25px !important;white-space: nowrap;}

    table.dataTable thead .sorting::after,    table.dataTable thead .sorting_asc::after,    table.dataTable thead .sorting_desc::after,    table.dataTable thead .sorting_asc_disabled::after,    table.dataTable thead .sorting_desc_disabled::after {        bottom: 5px;        right: 5px;    }
    div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    #example_paginate {position: unset;right: 150px;top: 0; width: 50%;}
    /* #customPagination {	margin-top: -50px !important; float: unset;margin-left: 530px; margin-bottom: 10px;} */
    .bottom {display: flex;align-items: center;	flex-wrap: wrap;row-gap: 5px; position: relative;padding-bottom: 10px;}
    #example_length {width: 50%;}
    .table-responsive{width: 100%; overflow-y: hidden;}
    .dataTables_filter {width: auto; margin-bottom: 10px;}
    .top-box {display: flex;align-items: center;justify-content: space-between;position: relative; margin-bottom: 10px;}
    .top-box .drop-box .dropdown {	display: flex;	align-items: center;}
    .add-employee {position: absolute;right: 0px; }
    /* .btn-action {
        margin: 0 0px 0 0;
    } */
    #customPagination {
    margin-top: -41px !important;
    float: right;
    margin-left: 0;
    margin-bottom: 10px;
    margin-right: 300px;
}
    @media (max-width:1300px) {
        #customPagination {
            /* margin-top: 0px !important;
            float: unset;
            margin-left: 0px;
            margin-bottom: 10px; */
        }
    }
    /* @media (max-width:1100px) {
        .top-box {	margin-left: 0;	margin-bottom: 10px;}
        .table-responsive{overflow: hidden;}
        .table-responsive .table{display: block; overflow-x: auto;}
    } */
     @media (max-width:1214px) {
        .table-responsive:has(#example) {
            overflow-x: hidden !important;
        }

        .table-responsive:has(#example) table {
            display: block !important;
            overflow-x: auto !important;
        }
     }
    @media (max-width:1090px) {

        .top {
            margin-top: 0px;
            position: relative;
            margin-left: 0;
        }
        .check-box {
            margin-right: 0px;
        }
    }
    @media (max-width:991px) {
        section.content-header.page-title h1 {text-align: center; width: 100%;}
        #example_paginate {position: unset;}
        #customPagination {margin-top: -40px !important;}
        .bottom {justify-content: space-between;}
        .dataTables_length, .dataTables_info {
            width: 50% !important;
            display: inline-block;
        }
           
    }
    @media (min-width: 767px) and (max-width: 810px) {
        .check-box {
            margin-left: 0;
        }
        .add-employee {
            position: absolute !important;
        }
    }

    @media (max-width:767px) {
        #example_length {text-align: left;}
        .add-employee {
            z-index: 999;
        }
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
        /* .add-employee {position: unset;} */
        .check-box {margin-left: auto;}
        #example_paginate {
            position: unset;
            right: 150px;
            top: 0;
            width: 100%;
        }
        #customPagination {
            margin-top: -10px !important;
            text-align: center;
            width: 100%;
        }
    }
    @media (max-width:420px) {
        .panel-body {
            /* margin-top: 220px !important; */
            margin-top: 0px !important;
            padding:0;
        }
    }
        @media only screen and (min-width: 421px) and (max-width: 768px) {
        .panel-body {
            /* margin-top: 140px !important; */
            margin-top: 0px !important;
        }
    }
    @media (max-width: 480px) {
        #example_paginate {	width: 100% !important;}
        #customPagination {	margin-top: 0px !important;}
    }

    @media (max-width: 580px) {
        .add-employee {
            position: absolute;
            z-index: 999;
        }
        .check-box {
            margin-left: 0;
        }
        /* .add-employee {
            margin-top: 0;
            position: unset;
        } */
         
    }

    @media (max-width:520px) {
        .add-employee {
            margin-bottom: 35px;
        }
        .check-box {
            margin-right: 180px;
        }
    }
    @media (min-width:767px) and (max-width:810px) {
        .top-box {flex-wrap: wrap;row-gap: 8px;}
        .add-employee {position: unset;}
        .check-box {margin-left: auto;}
    }
      @media (max-width:1090px) {
     .add-employee {
            position: absolute;
            right: 153px;
            margin-bottom: -90px;
            top: 35px;
        }
 }
</style>


<div class="main">

    <section class="content-header">
        <h1 class="panel-title">List of Employee / User<span style="float:right;">View / Edit</span></h1>
    </section>
<div class="">
    <div class="main-content">
        <div class="container-fluid">

            <div class="panel">
                <div class="panel-body" style="padding: 0;">
                    <div class="">
                        <div class="">
                            <div class="row">
                                @if ( session()->has('success') )
                                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                                @endif
                                @if ( session()->has('error') )
                                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                                @endif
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
                                    <a href='{{url('/Ganesh-Admin/employee/create')}}' class="btn btn-primary btn-block add_new_emp">Add Employee / User</a>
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
                                            
                                            <tr @if($com->type=="User")style="background-color: #b2f8b0;"@endif>
                                                <td style="text-align:center;">{{$loop->index+1}}</td>
                                                <td style="text-align:center;">@if($com->type=="User") U @elseif($com->type=="Employee") EE @endif</td>
                                                <td style="text-align:center;"><a class="btn-action" href="{{route('employee.edit',$com->id)}}">{{$com->employee_id }}</a></td>
                                                <td><a class="btn-action" href="{{route('employee.edit',$com->id)}}">{{$com->fname.' '.$com->mname.' '.$com->lname}}</a></td>

                                                <td style="text-align:center;">{{$com->telephone1}}</td>
                                                <td>{{$com->email}}</td>
                                                <td style="text-align:center;" style="pointer-events:none">@if($com->status==1)<a class="action_btn btn_edit" style="pointer-events:none" href="">Active</a> @else <a class="action_btn btn-delete" style="pointer-events:none" href="">Inactive</a> @endif</td>
                                                <td style="text-align:center;">
                                                    <a class="btn-action" href="{{route('employee.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                                                    <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('employee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
                                                    <form action="{{ route('employee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                                                        {{csrf_field()}} {{method_field('DELETE')}}
                                                    </form>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tbody class="dvPassport1" style="display:none;">
                                            @foreach($empin as $com)
                                            
                                            <tr @if($com->type=="User") style="background-color: #b2f8b0;" @endif>
                                              
                                                <td style="text-align:center;">{{$loop->index+1}}</td>
                                                <td style="text-align:center;">@if($com->type=="User") U @elseif($com->type=="Employee") EE @endif</td>
                                                <td style="text-align:center;"><a class="btn-action" href="{{route('employee.edit',$com->id)}}">{{$com->employee_id }}</a></td>
                                                <td><a class="btn-action" href="{{route('employee.edit',$com->id)}}">{{$com->fname.' '.$com->mname.' '.$com->lname}}</a></td>

                                                <td style="text-align:center;">{{$com->telephone1}}</td>
                                                <td>{{$com->email}}</td>
                                                <td style="text-align:center;" style="pointer-events:none">@if($com->status==1)<a class="action_btn btn_edit" style="pointer-events:none" href="">Active</a> @else <a class="action_btn btn-delete" style="pointer-events:none" href="">Inactive</a> @endif</td>
                                                <td style="text-align:center;">
                                                    <a class="btn-action" href="{{route('employee.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                                                    <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('employee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
                                                    <form action="{{ route('employee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                                                        {{csrf_field()}} {{method_field('DELETE')}}
                                                    </form>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tbody class="dvPassport2">
                                            @foreach($empinall as $com)
                                            
                                            <tr @if($com->type=="User") style="background-color: #b2f8b0;" @endif>
                                               
                                                <td style="text-align:center;">{{$loop->index+1}}</td>
                                                <td style="text-align:center;">@if($com->type=="User") U @elseif($com->type=="Employee") EE @endif</td>
                                                <td style="text-align:center;"><a class="btn-action" href="{{route('employee.edit',$com->id)}}">{{$com->employee_id }}</a></td>
                                                <td><a class="btn-action" href="{{route('employee.edit',$com->id)}}">{{$com->fname.' '.$com->mname.' '.$com->lname}}</a></td>

                                                <td style="text-align:center;">{{$com->telephone1}}</td>
                                                <td>{{$com->email}}</td>
                                                <td style="text-align:center;" style="pointer-events:none">@if($com->status==1)<a class="action_btn btn_edit" style="pointer-events:none" href="">Active</a> @else <a class="action_btn btn-delete" style="pointer-events:none" href="">Inactive</a> @endif</td>
                                                <td style="text-align:center;white-space: nowrap;">
                                                    <a class="btn-action" href="{{route('employee.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                                                    <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('employee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
                                                    <form action="{{ route('employee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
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
</div>
<script>
    $(document).ready(function() {
        var table = $('#sampleTable4').DataTable({
            dom: 'Bfrtip',
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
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
     $(document).ready(function() {
    $('#example').DataTable({
      "dom": 'Bfrtlip',
      "pagingType": "input",
      "oLanguage": {
        "sSearch": "Search"
      },
      "columnDefs": [{
          "searchable": true,
          "orderable": true,
          "targets": [1, 2, 3, 4, 5, 6]
        },
        {
          "searchable": true,
          "orderable": true,
          "targets": [0, 7]
        }
      ],
      pagingType: 'full_numbers',
      lengthMenu: [10, 25, 50, 100],
      pageLength: 10, // Default number of records per page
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