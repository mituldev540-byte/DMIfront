@extends('employee.layouts.app')

@section('main-content')

<style>



.dt-buttons{

    text-align:right;

}

.pull-right-add {

    left: 67% !important;

     width: 30%;

}

.alert-success {

    color: #0f0f0f;

    background-color: #79c879;

    border-color: #3c763d;

}

/*.content-wrapper{

    margin-top: 30px !important;

}*/



.btn-block {

    width: 61% !important;

}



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

</style>



<div class="main">

    <section class="content-header">

              <h1 class="panel-title">List of Forms<span style="float:right;">Add / View / Edit</span></h1>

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

                            <div class="table-responsive">

                                <table class="table table-hover table-bordered" id="exampleletter">

                                    <div class="col-md-3 pull-right-add">

                                            <a data-toggle="modal" data-target="#addForm" class="btn btn-primary btn-block add_new_emp">Add Form</a>

                                    </div>

                                    <thead>

                                        <tr>

                                            <th width="5%">No</th>

                                            <th>Type</th>

                                            <th>Form Name</th>

                                            <th width="5%">File</th>

                                            <th width="8%">Action</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($forms as $form)

                                        <tr>

                                            <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

                                            <td>{{$form->usertype}}</td>

                                            <td>{{$form->name}}</td>

                                            <td class="text-center" style="text-align:center"><a target="_blank" href="{{url('forms/'.$form->file_name)}}"><img height="20px" src="{{s3_public_url('admincss/img/icon_pdf.png')}}"></a></td>

                                            <td style="width:120px;" class="text-center">

                                            <a class="btn-action btn-view-edit" id="EditFormLink" style="background:transparent" href="javascript:void(0)" data-action="{{ route('forms.update', $form->id)}}" onclick="getForm({{ $form->id }})" data-id="{{ $form->id }}"><i class="fa fa-edit" style="color:#0f4cc5 !important"></i></a> 

                                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                                            {event.preventDefault();document.getElementById('delete-id-{{$form->id}}').submit();} else{event.preventDefault();}" href="{{route('forms.destroy',$form->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                                                <form action="{{ route('forms.destroy',$form->id) }}" method="post" style="display:none" id="delete-id-{{$form->id}}">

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



<div class="modal fade" id="addForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"

            aria-hidden="true">

            <div class="modal-dialog" role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title" id="exampleModalLabel">Add Form<button type="button"

                                class="close" data-dismiss="modal" aria-label="Close">

                                <span aria-hidden="true">&times;</span>

                            </button></h5>



                    </div>

                    <div class="modal-body" style="width: 100%;">

                        <form action="{{ route('forms.store') }}" method="post" name="formAdd" id="formAdd" enctype="multipart/form-data">

                            {{ csrf_field() }}

                            <!--<div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Form No <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <input type="text" class="form-control" id="form_no" name="form_no" required placeholder="Enter Form No">

                                </div>

                            </div>-->
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Type <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                        <select class="form-control" id="aggtypes" name="aggtypes">
                                        <option value="">Select</option>
                                        <option value="Agreement">Agreement</option>
                                        <option value="Form">Form</option>
                                        <option value="Client Letter">Client Letter</option>
                                        <option value="FSC Letter">FSC Letter</option>
                                      </select>

                                </div>

                            </div>
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">User Type <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                        <select class="form-control" id="usertype" name="usertype">
                                      <option value="">Select</option>
                                      <option value="All">All</option>
                                      <option value="Employee">Employee</option>
                                      <option value="Client">Client</option>
                                      <option value="Client Employee">Client Employee</option>
                                    </select>

                                </div>

                            </div>
                                 <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype"><span class="changename">Agreement</span> Name : <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                          <input type="text" class="form-control" name="name" id="name" required>

                                </div>

                            </div> 
                             <div class="form-group">

                                <div class="col-sm-4">

                                    <label for="productname">Upload Form <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <label for="form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                    Browse For File...

                                </label>    

                                <span id="photo_file2"></span>           

                                    <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="form_file" name="form_file" onchange="pressedfed_file1()">

                                </div>

                            </div>
                             <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Description:</label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                          <textarea name="description" id="description" class=" form-control" ></textarea>
                                             
                                                                        </div>

                            </div> 
                             <!--<div class="form-group" style="margin-top:5px;" required>

                                <div class="col-sm-4">

                                    <label for="industry_name">Form Name <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <input type="text" class="form-control" id="form_name" name="form_name" required placeholder="Enter Form Name">

                                </div>

                            </div>-->



                           

                            <div class="form-group">

                                <div class="col-sm-12 col-sm-offset-4" style="margin-top:5px;display:flex;margin-left:42.333333%">

                                    <button type="submit" id="addFormInfo" class="btn primary1 btn_new_save" style="width: 78px !important; padding:0px !important; height:26px !important">Save</button>

                                    <a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important; height:26px !important; padding:0px !important"> Cancel </a>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>



        <div class="modal fade" id="editForm" tabindex="-1" role="dialog"

            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title" id="exampleModalLabel">Edit Form<button type="button"

                                class="close" data-dismiss="modal" aria-label="Close">

                                <span aria-hidden="true">&times;</span>

                            </button></h5>



                    </div>

                    <div class="modal-body" style="width: 100%;">

                        <form action="{{ route('formUpdate') }}" name="formEdit" method="post"

                            id="formEdit" enctype="multipart/form-data">

                            {{ csrf_field() }}

                            {{method_field('PATCH')}}

                            <input type="hidden" name="form_id" id="form_id" value="">

                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Type <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                        <select class="form-control" id="aggtypesedit" name="editaggtypes">
                                        <option value="">Select</option>
                                        <option value="Agreement">Agreement</option>
                                        <option value="Form">Form</option>
                                        <option value="Client Letter">Client Letter</option>
                                        <option value="FSC Letter">FSC Letter</option>
                                      </select>

                                </div>

                            </div>
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">User Type <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                        <select class="form-control" id="usertypeedit" name="editusertype">
                                      <option value="">Select</option>
                                      <option value="All">All</option>
                                      <option value="Employee">Employee</option>
                                      <option value="Client">Client</option>
                                      <option value="Client Employee">Client Employee</option>
                                    </select>

                                </div>

                            </div>
                                 <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype"><span class="changename"></span> Name : <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                          <input type="text" class="form-control" name="edit_form_name" id="edit_form_name" required>

                                </div>

                            </div> 


                            <div class="form-group">

                                <div class="col-sm-4">

                                    <label for="productname">Upload Form</label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <label for="edit_form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                    Browse For File...

                                </label>  

                                <span id="photo_file1"></span>             

                                <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="edit_form_file" name="edit_form_file" onchange="pressedfed_file()">

                                <a href="" target="_blank" id="FormFile" style="display:none;"><img style="margin-left:20px;height:40px;" src="{{s3_public_url('admincss/img/icon_pdf.png')}}"></a>

                                </div>

                            </div>
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Description:</label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                          <textarea name="description" id="descriptionedit" class=" form-control" ></textarea>
                                             
                                                                        </div>

                            </div> 
                            <div class="form-group">

                                <div class="col-sm-12 col-sm-offset-4" style="margin-top:5px;display:flex;margin-left:43.333333%">

                                    <button type="submit" id="updateForm" class="btn primary1 btn_new_save updateForm" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Update</button>

                                    <a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;width: 17%;padding: 0px !important;width: 78px !important;height: 26px !important;"> Cancel </a>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>

    <script>



function getForm(id) {

    var action = $('#EditFormLink').attr('data-action');

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            $.ajax({

                type: "post",

                url: "{{ route('editFormInfo') }}",

                data: {

                    id: id

                },

                success: function(data) {

                    var url = "{{url('forms')}}"+'/'+data.file_name;

                    $('#edit_form_no').val(data['form_no']);

                    $('#edit_form_name').val(data['name']);

                     $('#aggtypesedit').val(data['aggtypes']);

                     $('#usertypeedit').val(data['usertype']);

                     $('#descriptionedit').val(data['description']);

                     $('.changename').html(data['aggtypes']);

                    $('#form_id').val(data['id']);

                    $('#FormFile').attr('href',url);

                    $('#FormFile').show();

                    $('#formEdit').attr('action',action);

                    $('#editForm').modal('show');

                }

            });

        }

        window.pressedfed_file = function(){

        var b = document.getElementById('edit_form_file');

        if(b.value == "")

        {

            tax_fed_file12.innerHTML = "Choose file";

            $("#photo_file1").html('Choose file');

        }

        else

        {

            var theSplit = b.value.split('\\');

            $("#photo_file1").html(theSplit[theSplit.length-1]);

        }

    };

    window.pressedfed_file1 = function(){

        var b = document.getElementById('form_file');

        if(b.value == "")

        {

            tax_fed_file12.innerHTML = "Choose file";

            $("#photo_file2").html('Choose file');

        }

        else

        {

            var theSplit = b.value.split('\\');

            $("#photo_file2").html(theSplit[theSplit.length-1]);

        }

    };

        $(document).ready(function() {

            $('#formAdd').validate({

            rules: {

                aggtypes: {

                    required: true

                },
                usertype: {

                    required: true

                },
                form_name: { 

                    required: true

                },

                form_file: { 

                    required: true

                }

            },

            messages: {

                aggtypes: {

                    required: "This field is required."

                },
                usertype: {

                    required: "This field is required."

                },
                form_name: { 

                    required: "This field is required."

                },

                form_file: { 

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

            $('#formEdit').validate({

            rules: {

                editaggtypes: {

                    required: true

                },

                editusertype: { 

                    required: true

                },
                edit_form_name: { 

                    required: true

                }

            },

            messages: {

                editaggtypes: {

                    required: "This field is required."

                },
                 editusertype: {

                    required: "This field is required."

                },
                edit_form_name: { 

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

                    "targets": [0,3,4]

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

    </script>
    <script>
    $('.js-example-tags').select2({
      tags: true,
      tokenSeparators: [",", " "]
    });
    $('.aggrementtype').hide();
    $('.aggrementname').hide();
    $('#aggtypes').change(function(){
     var aggtypes = $('#aggtypes').val();
     $('.changename').html(aggtypes);
     if(aggtypes=='Agreement'){
      $('.aggrementtype').show();
      $('.aggrementname').show();
    }
    else{
      $('.aggrementtype').hide();
      $('.aggrementname').hide();
    }
  });
</script>
 
    @endsection()