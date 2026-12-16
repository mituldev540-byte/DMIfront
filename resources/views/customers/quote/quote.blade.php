@extends('customers.layouts.app')

@section('main-content')

<!-- MAIN -->

<style>



div.dataTables_wrapper div.dataTables_info {

    padding-top: 0px;

    margin-left: 550px;

    white-space: nowrap;

}



div.dataTables_wrapper div.dataTables_filter label{display: flex; align-items: center;}



a i.fa.fa-edit, button i.fa.fa-edit {

    color: #3db0e1 !important;

    border: 2px solid #3db0e1 !important;

    height: 27px;

    width: 27px;

    line-height: 1.4;

    transition: all 0.2s;

    border-radius: 3px;

    display: flex

;

    justify-content: center;

    align-items: center;

    cursor: pointer;

}

td .btn-view-edit > i {

    border: 1px solid #3db0e1;

    color: #3db0e1;

    height: 27px;

    width: 27px;

    line-height: 1.5;

    transition: all 0.2s;

    border-radius: 3px;

    text-align: center;

    margin: 0;

    background: none;

    /* vertical-align: middle; */

}



a i.fa.fa-trash, button i.fa.fa-trash {

    color: #d00b0b !important;

    border: 1px solid #d00b0b !important;

    height: 27px;

    width: 27px;

    line-height: 1.4;

    transition: all 0.2s;

    border-radius: 3px;

    display: flex

;

    justify-content: center;

    align-items: center;

    cursor: pointer;

}

td .btn-delete > i {

    border: 1px solid #da0206;

    color: #da0206;

    height: 27px;

    width: 27px;

    line-height: 1.4;

    transition: all 0.2s;

    border-radius: 3px;

    text-align: center;

    margin: 0;

    background: none;

}



.btn-delete {

    background: #fffefe;

}





td .btn-view-edit, td .view-btn, td .btn-delete {

    /* background: none !important; */

    display: inline-block;

}



    @media (max-width: 600px) {

    .add-btns {

        width: 100%;

        display: flex;

        justify-content: flex-end;

        margin-top: 10px;

    }

    .add-btns a {

        max-width: 150px;

    }

}



div.dataTables_wrapper div.dataTables_paginate{

    margin:6px;

}



.dt-buttons {

    position: relative;

    z-index: 1;

    margin-bottom: 0px;

    margin-right: 126px;

}





.dt-buttons {
    float: right;
    margin-bottom: 10px;
    text-align: right;
    margin-top: 0px;
}


.pull-right-add {

    left: 87% !important;

    padding-right: 84px;

}



.btn_edit {

    background: #00ff2a;

    color: black !important;

}

.btn_editt {

    background:rgb(185, 13, 7);

    color: white;

}





.btn-block {

    width: 62% !important;

}

.btn-block {

    width: 100% !important;

}



.pull-right-add{

    left: 81%;

}

.btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.buttons-copy{

    display:none;

}

.fa-edit{

    color: #0f4cc5!important;

}

.fa-trash{

    color: #ef1010!important;


}
.dt-button {
    width: auto !important;
    border: none !important;
    background: none !important;
}
.add-btns {
    position: absolute;
    z-index: 9;
    right: 6px;
        top: -2px;
}

.dataTables_length {
    width: 16%;
}

.dataTables_info {
    margin: 0px !important;
    text-align: center;
    position: absolute;
    bottom: 5px;
    left: 34%;
}
.dataTables_paginate {
    position: absolute;
    bottom: 2px;
    right: 23px;
}
.dataTables_wrapper{
    position: relative;
}
.dt-buttons img {
    width: 22px;
}
.btn-view-edit {
    background: unset !important;
}
.table {
    white-space: nowrap;
}

</style>

<div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

              <h1> List of Quote<span style="float:right;">Add / View / Edit</span></h1>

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


                        <div class="add-btns">

                            <a href="{{ route('memberquote.create') }}" class="btn btn-primary">New Quote</a>

                        </div>

                    </div>

                </div>

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4">

                      <thead>

                        <tr>

                            <th style="text-align:center;">No</th>

                            <th style="text-align:center;">Creation Date</th>

                            <th style="text-align:center;">Quote No</th>

                            <th style="text-align:center;">Company Name</th>

                            <th style="text-align:center;">Type of Quote</th>

                            <th style="text-align:center;width:15%;">Telephone</th>

                            <th style="text-align:center;width:8%;">Status</th>

                            <th style="text-align:center;width:8%;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      <tbody>

                       @foreach($bond as $bo)

                        <tr>

                              <td style="text-align:center;"></td>

                              <td style="text-align:center">{{date('m/d/Y',strtotime($bo->created_at))}}</td>

                              <td><a class="" href="{{route('memberquote.edit',$bo->id)}}" class="btn-action">{{$bo->quot_id}}</a></td>

                              <td><a class="" href="{{route('memberquote.edit',$bo->id)}}" class="btn-action">{{$bo->company_name}}</a></td>

                              <td>{{$bo->type}}</td>

                              <td style="text-align:center">{{$bo->cont_telephone_number1}}</td>

                              <td style="text-align:center;">@if($bo->status==1)<a class="action_btn btn_edit" href="">Active</a> @else <a class="action_btn btn_editt" href="">Inactive</a> @endif</td>



                              <td style="text-align:center;">

                              <a class="btn-action btn-view-edit" href="{{route('memberquote.edit',$bo->id)}}">

                                <i class="fa fa-edit"></i></a>

                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$bo->id}}').submit();} else{event.preventDefault();}" href="{{route('memberquote.destroy',$bo->id)}}"><i class="fa fa-trash"></i></a>

                                <form action="{{ route('memberquote.destroy',$bo->id) }}" method="post" style="display:none" id="delete-id-{{$bo->id}}">

                                        {{csrf_field()}} {{method_field('DELETE')}}

                                <!-- Delete Link -->

                                <a class="" onclick="confirmDelete({{ $bo->id }})" href="#"><i class="fa fa-trash"></i></a>

                                <!-- JavaScript Function to Confirm Delete -->

                                <script>

                                    function confirmDelete(id) {

                                        if (confirm('Are you sure you want to delete this record?')) {

                                            // If the user confirms, submit the associated form

                                            document.getElementById('delete-form-' + id).submit();

                                        }

                                    }

                                </script>

                                <!-- Form for Deleting Records -->

                                <form id="delete-form-{{ $bo->id }}" action="{{ route('memberquote.destroy', $bo->id) }}" method="post" style="display: none;">

                                    @csrf

                                    @method('DELETE')

                                </form></form>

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

<script>

$(document).ready(function() {



  var table = $('#sampleTable4').DataTable( {



        dom: 'Bfrtlip',



        "oLanguage": { "sSearch": "Search" },



        "columnDefs": [ {



            "searchable": true,



            "orderable": true,



            "targets": [1,2,3,4,5]



        },



        {



            "searchable": false,



            "orderable": false,



            "targets": [0,6,7]



        }



     ],



        "order": [[ 1, 'desc' ]],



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







    } );

    $('input.global_filter').on( 'keyup click', function () {

            filterGlobal();

        });

 

    $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    });

     table.on( 'order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    }).draw();

    

     table

        .columns(7)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

     table

        .columns(7)

        .search('^(?:(?!Approval).)*$\r?\n?', true, false)

        .draw();  

    $("#choice").on("change",function(){

    var _val = $(this).val();//alert(_val);

    

    if(_val == 'In-Active'){   

            table.columns(7).search(_val).draw();

    }

    else if(_val == 'Active'){  //alert();

         table.columns(7).search(_val).draw();

          table

        .columns(7)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

        table.columns(7).search(_val).draw();

          table

        .columns(7)

    }

    else if(_val == 'Approval'){  //alert();

         table.columns(7).search(_val).draw();

          table

        .columns(7)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

        table

        .columns(7)

        .search('^(?:(?!Active).)*$\r?\n?', true, false)

        .draw();

    }

    else{

            table

            .columns()

            .search('')

            .draw(); 

    }

    })

});





function filterGlobal () {

    $('#example').DataTable().search(

        $('#global_filter').val(),

        $('#global_regex').prop('checked'),

        $('#global_smart').prop('checked')

    ).draw();

}

 

function filterColumn ( i ) {

    $('#example').DataTable().column( i ).search(

        $('#col'+i+'_filter').val(),

        $('#col'+i+'_regex').prop('checked'),

        $('#col'+i+'_smart').prop('checked')

    ).draw();

}





$( "#types" ).on('change',function() {

  // For unique choice

  var selVal = $( "#types option:selected" ).val(); 

   if(selVal=='Type')  

  {

      $('#filter_global').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col7').hide();

      $('#filter_col2').show();

  }

  else if(selVal=='EE / User ID')  

  {

        $('#filter_col7').hide();

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col3').show();

  }

    else if(selVal=='Employee Name')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col4').show();  

      $('#filter_col7').hide();

  }

   else if(selVal=='Email ID')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();  

      $('#filter_col7').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col6').hide();

      $('#filter_col5').show();

  }

  else if(selVal=='Tel. Number')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();  

      $('#filter_col7').hide();

      $('#filter_col6').show();

  }

  else if(selVal=='Tel. Number')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();  

      $('#filter_col6').hide();

      $('#filter_col7').show();

  }

  else{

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

@endsection()



