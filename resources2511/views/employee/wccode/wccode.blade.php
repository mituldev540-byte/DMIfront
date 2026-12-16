@extends('employee.employeelayouts.app')

@section('main-content')

<style>

div.dataTables_wrapper div.dataTables_info {
    padding-top: 8px;
    margin-left: 50px;
    white-space: nowrap;
  }

.box.box-success {
   border-color: #58aae0;
}
.box {
   position: relative;
   border-radius: 3px;
   background: #ffffff;
   border: 2px solid #d2d6de;
   margin-bottom: 20px;
   width: 100%;
   box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
}

.panel .panel-body-form {
width: 100%;
float: left;
background: #fafafa;
padding-top: 10px;
border: 1px dotted #DDD;
}

.dt-buttons{

    text-align:right;

}

.pull-right-add {

    left: 61% !important;

    padding-left:134px;

}

.alert-success {

    color: #0f0f0f;

    background-color: #79c879;

    border-color: #3c763d;

}

/*.content-wrapper{

    margin-top: 30px !important;

}*/



.dt-button img {

    width: 100% !important;

}

.buttons-copy{

    display:none;

}

.dt-button {

    width: 10% !important;

}

.btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.fa-trash{

    padding: 0px 5px!important;

}

.btn-primary1 {

    background-color: #e0f3ff;

    border-color: #075387;

    color: #075387;

}

/* ===== */
.text-center {
	text-align: center !important;
}
.dataTables_length, .dataTables_info {
	width: 25% !important;
	display: inline-block;
}
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-buttons img {width: 25px;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

.dt-buttons {
    margin-right: 111px;
    margin-bottom: 10px;
    position: absolute;
    right: 0;
}
.add-btns {
    float: right;
    margin-bottom: -32px;
    position: relative;
    z-index: 1;
    position: absolute;
    right: 15px;
    top: 0;
}
.panel-title {
    font-size: 20px;
}

  @media (max-width: 991px) {
    .modal-body .form-group .col-md-4 {text-align: left !important;}
    .dataTables_length, .dataTables_info {
        width: 50% !important;
        display: inline-block;
    }
  }

  @media (max-width:550px) {
    .dataTables_filter{width: 100%;}
  }

  div.dataTables_wrapper div.dataTables_paginate {
    margin: 1px;
    white-space: nowrap;
    text-align: right;
}

@media (max-width:450px) {
    .dataTables_length, .dataTables_info {
        width: 100% !important;
        display: inline-block;
    }
}


.table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
.dataTables_paginate {
    width: 25%;
    margin-top: 5px !important;
}
.dataTables_info {
    position: absolute;
    left: 31%;
}
.dataTables_length, .dataTables_info {
    width: 23% !important;
}

</style>



<div class="main">

    <section class="content-header">

              <h1 class="panel-title">List of Workers' Compensation Codes<span style="float:right;">Add / View / Edit</span></h1>

      </section>

    <div class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

          <div class="col-md-12">

                            @if ( session()->has('success') )

                            <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                            @endif

                            @if ( session()->has('error') )

                            <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                            @endif


                            <div class="add-btns">

                                <a data-toggle="modal" data-target="#addWCCode" class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add Code</a>

                            </div>

                            <div class="table-responsive">

                                <table class="table table-hover table-bordered" id="exampleletter">

                                    <thead>

                                        <tr>

                                            <th width="5%">No</th>

                                            <th width="10%">State</th>

                                            <th width="15%">Code #</th>

                                            <th>Code Description</th>

                                            <th width="8%" class="noExport">Action</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($wccodes as $code)

                                        <tr>

                                            <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

                                            <td style="text-align:center;">{{$code->state}}</td>

                                            <td>{{$code->code_no}}</td>

                                            <td>{{$code->description}}</td>

                                            <td style="width:120px;" class="text-center">
                                            <div style="display: flex; justify-content: center; align-items: center;">

                                                <a class="btn-action btn-view-edit getclicks" id="EditWCCodeLink" href="javascript:void(0)" 
                                                data-action="{{ route('empwccode.update', $code->id)}}" 
                                                onclick="getWCCode({{ $code->id }})" 
                                                data-id="{{ $code->id }}">
                                                    <i class="fa fa-edit" style="color:#0f4cc5 !important; font-size: 16px;"></i>
                                                </a>

                                                <a class="btn-action" 
                                                onclick="if(confirm('Are you sure, You want to delete this record')) {
                                                            event.preventDefault();
                                                            document.getElementById('delete-id-{{$code->id}}').submit();
                                                        } else { event.preventDefault(); }" 
                                                href="{{route('empwccode.destroy',$code->id)}}">
                                                    <i class="fa fa-trash" style="color: #ef1010; font-size: 16px;"></i>
                                                </a>

                                                <form action="{{ route('empwccode.destroy',$code->id) }}" method="post" 
                                                    style="display:none" id="delete-id-{{$code->id}}">
                                                    {{csrf_field()}} 
                                                    {{method_field('DELETE')}}
                                                </form>
                                            </div>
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



<div class="modal fade" id="addWCCode" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"

            aria-hidden="true">

            <div class="modal-dialog" role="document"style="max-width: 600px;">

                <div class="modal-content">

                    <div class="modal-header">

                        <h4 class="modal-title" id="exampleModalLabel" >Add Workers' Compensation Code</h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

                    </div>

                    <div class="modal-body" style="width: 100%;">

                        <form action="{{ route('empwccode.store') }}" method="post" name="WCCodeAdd" id="WCCodeAdd" enctype="multipart/form-data">

                            {{ csrf_field() }}

                            
                               
                            <div class="form-group row" style="margin-top:5px;">

                                <div class="col-md-4" style="margin-top:5px;text-align:right">

                                    <label for="producttype">Country: <span class="star-required"></span></label>

                                </div>
                        
                                <div class="col-md-5">

                                    <select name="country" id="countries_states1" data-country="USA"  class="form-control bfh-countries" placeholder="Country">

                                    </select>
                                </div>

                                <div class="col-lg-1 purchase_estimate_date-asteriskcountries_states1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div>

                            <div class="form-group row" style="margin-top:5px;">

                                <div class="col-md-4" style="margin-top:5px;text-align:right">

                                    <label for="producttype">State : <span class="star-required"></span></label>

                                </div>

                                <div class="col-md-5" style="margin-top:5px;">

                                    <select id="state" name="state" class="form-control bfh-states" data-country="countries_states1" data-state="GA">
                                    </select>

                                </div>

                                <div class="col-lg-1 purchase_estimate_date-asteriskstate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div>

                            <div class="clearfix"></div>

                            <div class="form-group row" style="margin-top:5px;">

                                <div class="col-md-4" style="margin-top:5px;text-align:right">

                                    <label for="producttype">Code # : <span class="star-required"></span></label>

                                </div>

                                <div class="col-md-5" style="margin-top:5px;">

                                <input type="text" class="form-control" id="code_no" onkeypress="return isNumberKey(event)" name="code_no" required placeholder="Enter Code #">

                                <div class="codenoError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                </div>

                                <div class="col-lg-1 purchase_estimate_date-asteriskcode_no error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div>

                            <div class="form-group row" style="margin-top:5px;" required>

                                <div class="col-md-4" style="margin-top:5px;text-align:right">

                                    <label for="industry_name">Code Description : <span class="star-required"></span></label>

                                </div>

                                <div class="col-md-7 " style="margin-top:5px;">

                                <textarea class="form-control" id="description" style="height:100px !important" name="description" placeholder="Enter Description"></textarea>

                                </div>

                            </div>

                            <div class="modal-footer"style="padding-bottom: 0;">
                                <div class="col-xs-12">
                                    <div class="btn-box">
                                        <ul>
                                            <li><button type="submit" id="addWCCodeInfo" class="btn primary1 btn_new_save" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                            <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;width: 17%;padding: 0px !important;width: 78px !important;height: 26px !important;"> Cancel </a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="form-group">

                                <div class="col-md-offset-4 col-md-8" style="margin-top: 15px;">
                                    <div class="btn-box">
                                        <ul>
                                            <li><button type="submit" id="addWCCodeInfo" class="btn primary1 btn_new_save" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                            <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;width: 17%;padding: 0px !important;width: 78px !important;height: 26px !important;"> Cancel </a></li>
                                        </ul>
                                    </div>
                                </div>

                            </div> -->

                        </form>

                    </div>

                </div>

            </div>

        </div>



        <div class="modal fade" id="editWCCode" tabindex="-1" role="dialog"

            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document"style="max-width: 600px;">

                <div class="modal-content">

                    <div class="modal-header">

                        <h4 class="modal-title" id="exampleModalLabel">Edit Workers' Compensation Code </h5>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

                    </div>

                    <div class="modal-body" style="width: 100%;">
                        <form action="" name="WCCodeEdit" method="post"
                            id="WCCodeEdit" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{method_field('PATCH')}}
                            <input type="hidden" name="wccode_id" id="wccode_id" value="">
                     
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-4" style="margin-top:5px;text-align:right">
                                    <label for="producttype">Country: <span class="star-required"></span></label>
                                </div>
                                <div class="col-md-5" style="margin-top:5px;">
                                    <select name="edit_country" id="edit_countries_states1" data-country="USA"  class="form-control bfh-countries" placeholder="Country"></select>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-4" style="margin-top:5px;text-align:right">
                                    <label for="producttype">State : <span class="star-required"></span></label>
                                </div>
                                <div class="col-md-5" style="margin-top:5px;">
                                 
                                    <select id="edit_state" name="edit_state" class="form-control bfh-states" data-country="edit_countries_states1" data-state="GA">
                                    </select>
                                       
                                </div>
                            </div>
                              
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-4" style="margin-top:5px;text-align:right">
                                    <label for="producttype">Code # : <span class="star-required"></span></label>
                                </div>
                                <div class="col-md-5" style="margin-top:5px;">
                                    <input type="text" class="form-control" id="edit_code_no" name="edit_code_no" required placeholder="Enter Code #">
                                    <div class="editcodenoError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top:5px; ">
                                <div class="col-md-4" style="margin-top:5px;text-align:right">
                                    <label for="industry_name">Code Description : <span class="star-required"></span></label>
                                </div>
                                <div class="col-md-8" style="margin-top:5px;">
                                    <textarea class="form-control" id="edit_description" style="height:100px !important" name="edit_description" required placeholder="Enter Description"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="col-xs-12">
                                <div class="btn-box">
                                    <ul>
                                        <li><button type="submit" id="updateWCCode" class="btn primary1 btn_new_save updateWCCode" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Update</button></li>
                                        <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important"> Cancel </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                            <!-- <div class="form-group">
                                <div class="col-md-8 col-md-offset-4" style="margin-top: 10px;">
                                    <div class="btn-box">
                                        <ul>
                                            <li><button type="submit" id="updateWCCode" class="btn primary1 btn_new_save updateWCCode" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Update</button></li>
                                            <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important"> Cancel </a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div> -->

                    </form>

                </div>

            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>

    <script>



function getWCCode(id) {

    var action = $('#EditWCCodeLink').attr('data-action');

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            $.ajax({

                type: "post",

                url: "{{ route('empeditWCCodeInfo') }}",

                data: {

                    id: id

                },

                success: function(data) {

                    var url = "{{url('empwccode')}}"+'/'+data.id;

                    $('#edit_country').val(data['country']);

                    $('#edit_state').val(data['state']);

                    $('#edit_code_no').val(data['code_no']);

                    $('#edit_description').val(data['description']);

                    $('#wccode_id').val(data['id']);

                    $('#editWCCode').modal('show');

                    $('#WCCodeEdit').attr('action',action);

                }

            });

        }

        

        $(document).ready(function() {

            $('#WCCodeAdd').validate({

            rules: {

                country: {

                    required: true

                },

                state: {

                    required: true,

                    remote: function(){

                        var code_no = $('#code_no').val();

                        var state = $('#state').val();

                        if(code_no != ''){

                            $.ajaxSetup({

                                headers: {

                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                }

                            });

                            $.ajax({

                                type: "POST",

                                url: "{{route('empwccode.checkDuplication')}}",

                                data: {

                                    code_no:code_no,

                                    state:state

                                },

                                dataType: "json",

                                success: function (result, status, xhr) {

                                    if(result['code_no'] === code_no){

                                        $('.codenoError').text('The Code # has already been taken.').show();  

                                        $(':button[type="submit"]').prop('disabled', true);

                                    }

                                    else{

                                        $('.codenoError').text('').hide();  

                                        $(':button[type="submit"]').prop('disabled', false);

                                    }



                                },

                            });

                        }

                    },

                },

                code_no: {

                    required: true,

                    remote: function(){

                        var code_no = $('#code_no').val();

                        var state = $('#state').val();

                        if(code_no != ''){

                            $.ajaxSetup({

                                headers: {

                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                }

                            });

                            $.ajax({

                                type: "POST",

                                url: "{{route('empwccode.checkDuplication')}}",

                                data: {

                                    code_no:code_no,

                                    state:state

                                },

                                dataType: "json",

                                success: function (result, status, xhr) {

                                    if(result['code_no'] === code_no){

                                        $('.codenoError').text('The Code # has already been taken.').show();  

                                        $(':button[type="submit"]').prop('disabled', true);

                                    }

                                    else{

                                        $('.codenoError').text('').hide();  

                                        $(':button[type="submit"]').prop('disabled', false);

                                    }



                                },

                            });

                        }

                    },

                },

            },

            messages: {

                country: {

                    required: "This field is required."

                },

                state: {

                    required: "This field is required."

                },

                code_no: {

                    required: "This field is required."

                },

            },

            errorPlacement: function (error, element) {

            if(element.hasClass('select2') && element.next('.select2-container').length) {

               error.insertAfter(element.next('.select2-container'));

            } else if (element.parent('.input-group').length) {

               error.insertAfter(element.parent());

            }

            else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

               error.insertAfter(element.parent().parent());

            }

            else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

               error.appendTo(element.parent().parent());

            }

            else {

               error.insertAfter(element);

            }

         }

        });

            $('#WCCodeEdit').validate({

            rules: {

                edit_country: {

                    required: true

                },

                edit_state: {

                    required: true,

                    remote: function(){

                        var code_no = $('#edit_code_no').val();

                        var state = $('#edit_state').val();

                        var wccode_id = $('#wccode_id').val();

                        if(code_no != ''){

                            $.ajaxSetup({

                                headers: {

                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                }

                            });

                            $.ajax({

                                type: "POST",

                                url: "{{route('empwccode.checkDuplication1')}}",

                                data: {

                                    code_no:code_no,

                                    state:state,

                                    wccode_id:wccode_id

                                },

                                dataType: "json",

                                success: function (result, status, xhr) {

                                    if(result['code_no'] === code_no){

                                        $('.editcodenoError').text('The Code # has already been taken.').show();  

                                        $(':button[type="submit"]').prop('disabled', true);

                                    }

                                    else{

                                        $('.editcodenoError').text('').hide();  

                                        $(':button[type="submit"]').prop('disabled', false);

                                    }



                                },

                            });

                        }

                    },

                },

                edit_code_no: {

                    required: true,

                    remote: function(){

                        var code_no = $('#edit_code_no').val();

                        var state = $('#edit_state').val();

                        var wccode_id = $('#wccode_id').val();

                        if(code_no != ''){

                            $.ajaxSetup({

                                headers: {

                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                }

                            });

                            $.ajax({

                                type: "POST",

                                url: "{{route('empwccode.checkDuplication1')}}",

                                data: {

                                    code_no:code_no,

                                    state:state,

                                    wccode_id:wccode_id

                                },

                                dataType: "json",

                                success: function (result, status, xhr) {

                                    if(result['code_no'] === code_no){

                                        $('.editcodenoError').text('The Code # has already been taken.').show();  

                                        $(':button[type="submit"]').prop('disabled', true);

                                    }

                                    else{

                                        $('.editcodenoError').text('').hide();  

                                        $(':button[type="submit"]').prop('disabled', false);

                                    }



                                },

                            });

                        }

                    },

                },

                edit_description: {

                    required: true

                }

            },

            messages: {

                edit_country: {

                    required: "This field is required."

                },

                edit_state: {

                    required: "This field is required."

                },

                edit_code_no: {

                    required: "This field is required."

                },

                edit_description: {

                    required: "This field is required."

                }

            },

            errorPlacement: function (error, element) {

            if(element.hasClass('select2') && element.next('.select2-container').length) {

               error.insertAfter(element.next('.select2-container'));

            } else if (element.parent('.input-group').length) {

               error.insertAfter(element.parent());

            }

            else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

               error.insertAfter(element.parent().parent());

            }

            else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

               error.appendTo(element.parent().parent());

            }

            else {

               error.insertAfter(element);

            }

         }

        });

            var table = $('#exampleletter').DataTable({

                dom: 'Bfrtlip',

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": [1,2]

                },

                {

                    "searchable": false,

                    "orderable": false,

                    "targets": [0,3]

                },

                ],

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

            $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );

table.on( 'order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();

        });

$('#countries_states1').change(function(e) {
        $('.purchase_estimate_date-asteriskcountries_states1').hide();
    });
$('#state').change(function(e) {
        $('.purchase_estimate_date-asteriskstate').hide();
    });
$('#code_no').keyup(function(e) {
        $('.purchase_estimate_date-asteriskcode_no').hide();
    });
    </script>
    @endsection()