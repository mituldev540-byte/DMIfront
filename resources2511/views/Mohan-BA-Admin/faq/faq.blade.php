@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')

<!-- MAIN -->
<style>
  #sampleTable4_filter {
    margin-bottom: 10px;
  }
  .btn-action i {
    padding: 0px 4px;
  }

  .dt-buttons {
    text-align: right;
  }

  .pull-right-add {
    left: 70% !important;
  }


  .pull-right-add {
    left: 83%;
  }

  .btnDone {
    width: 100%;
    font-weight: bold;
    text-align: center;
    color: black;
    background-color: #3ffc00 !important;
    border: 1px solid #3ffc00 !important;
  }

  .btn-primary {
    padding: 5px 12px !important;
    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);
    border: 1px solid #e2a616;
    color: #000 !important;
    font-weight: bold;
  }

  .buttons-copy {
    display: none;
  }

  .btn-view-edit,
  .btn-delete {
    background: transparent;
  }

  .fa-edit {
    color: #0f4cc5 !important;
  }

  .fa-trash {
    color: #ef1010 !important;
  }

  .modal-header {
    display: flex;
    background: #ffff99 !important;
    text-align: center;
    border-bottom: 2px solid #369d03 !important;
  }

  .howtodopopup .form-group {
    margin-bottom: 10px !important;
    display: block !important;
  }

  .howtodopopup .form-group .form-control {
    width: 100%;
  }

  .modal-header button {
    float: right !important;
  }

  .modal-title {
    line-height: normal !important;
    font-weight: bold !important;
    width: 100%;
  }
  #sampleTable4_wrapper > .dt-buttons {
    margin-right: 110px;
  }
  .content-header {
    position: relative;
    padding: 10px 15px 9px 15px;
  }
  td {
	white-space: nowrap;
}
  /* ========== */

  .table>thead>tr>th {padding-right: 25px !important;}
  table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after,  table.dataTable thead .sorting_desc::after,  table.dataTable thead .sorting_asc_disabled::after,  table.dataTable thead .sorting_desc_disabled::after {    bottom: 5px;    right: 5px;  }
  div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center; }
  .add-btn {position: absolute;right: 15px;top: 0; z-index: 1;}
  .dt-buttons img {	width: 25px;}
  div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}

  @media (max-width:520px) {
    /* .add-btn {position: unset;width: 170px;float: right;} */
    .dataTables_filter {width: 100%;}
  }

  @media (max-width:767px) {
    .dt-buttons {
      margin-bottom: 10px;
    }
  }
  .panel {
	padding-bottom: 0px !important;
	padding-top: 5px;
}


</style>
<div class="main">
  <!-- MAIN CONTENT -->
  <section class="content-header">
    <h1>Frequently Asked Question<span style="float:right;">View / Edit</span></h1>
  </section>
  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <div class="panel-body" style="padding-right: 0;padding-left: 0;">
          <div class="">
            @if ( session()->has('success') )
            <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>
            @endif
            @if ( session()->has('error') )
            <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
            @endif
            <div class="col-md-12">
              <div class="row">
                <div class="add-btn">
                  <a href="{{route('faq.create')}}" class="btn btn-primary btn-block">Add FAQ</a>
                  <br>
                </div>
              </div>

            </div>

            <div class="col-md-12">
              <div class="table-responsive">
                <table class="table table-bordered" id="sampleTable4">
                  <thead>
                    <tr>
                      <th style="text-align:center;">No</th>
                      <th style="text-align:center;">Question</th>
                      <th style="text-align:center;">Answer</th>
                      <th style="text-align: center; min-width: 55px; width: 7%; " class="noExport">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    <?php
                    $index = 1;
                    ?>
                 @foreach($faqs as $key => $faq)
                    <tr>
                      <td style="text-align:center;">{{$key+1}}</td>

                      <td>{!!$faq->question!!}</td>
                      <td>{!!$faq->answer!!}</td>

                      <td style="text-align:center;">
                        <a class="btn-action btn-view-edit" style="margin: 0;" href="#" data-toggle="modal" data-target="#myModal_<?php echo $faq->id; ?>"><i class="fa fa-eye" style=""></i></a>
                        <a class="btn-action btn-view-edit" style="margin: 0;" href="{{route('faq.edit',$faq->id)}}"><i class="fa fa-edit"></i></a>

                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))
            				{event.preventDefault();document.getElementById('delete-id-{{$faq->id}}').submit();} else{event.preventDefault();}" href="{{route('faq.destroy',$faq->id)}}"><i class="fa fa-trash"></i></a>
                        <form action="{{ route('faq.destroy',$faq->id) }}" method="post" style="display:none" id="delete-id-{{$faq->id}}">
                          {{csrf_field()}} {{method_field('DELETE')}}
                        </form>

                        <div id="myModal_<?php echo $faq->id; ?>" class="modal fade howtodopopup" role="dialog">
                          <div class="modal-dialog" style="width:70%;">

                            <!-- Modal content-->
                            <div class="modal-content">
                              <div class="modal-header">

                                <h4 class="modal-title text-center" style="font-size: 22px;line-height:1.9">
                                  <img src="{{ s3_public_url('admincss/img/logo.png')}}" class="pull-left" style="width:70px;" />
                                  <span style="vertical-align: sub; font-weight: bold;">Frequently Asked Question</span>
                                </h4>
                                <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                              </div>
                              <div class="modal-body " style="overflow:auto; width:100%;">
                                <div class="row form-group">

                                  {{-- <div class="col-md-9">
               <input type="text" class="form-control" style="background-color: #2fa6f2 !important;text-align: center;color: #ffffff;font-weight: bold;font-size: 19px !important;" value="" readonly/>
           </div> --}}
                                </div>
                                <?php if ($faq->question != '') { ?>
                                  <div class="row form-group">
                                    <div class="col-md-2 text-right">
                                      <label class="control-label">Question:</label>
                                    </div>
                                    <div class="col-md-9">
                                      <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $faq->question; ?>" readonly />
                                    </div>
                                  </div>
                                <?php }
                                if ($faq->answer != '') { ?>
                                  <div class="row form-group">
                                    <div class="col-md-2 text-right">
                                      <label class="control-label">Answer:</label>
                                    </div>
                                    <div class="col-md-9">
                                      <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $faq->answer; ?>" readonly />
                                    </div>
                                  </div>
                                <?php } ?>


                              </div>
                              <div class="modal-footer">
                                <div class="btn-box">
                                  <ul>
                                    <li><button type="button" class="btn btn-danger btn_new_cancel commonbtn" data-dismiss="modal" style="padding: 0px !important;width: 78px !important;height: 26px !important;border-radius:7px !important;float: left;margin-left: 320px;">Close</button></li>
                                  </ul>
                                </div>
                              </div>
                            </div>

                          </div>
                        </div>

                      </td>
                    </tr>
                    <?php $index++; ?>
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
    $('#sampleTable4').DataTable({
      dom: 'frtlip',
        
      "oLanguage": {
        "sSearch": "Search"
      },
      "autoWidth": false,
      "columns": [{
          "width": '3%'
        },
        {
          "width": '30%'
        },
        {
          "width": '30%'
        },
        {
          "width": '7%'
        }


      ],
      
      buttons: [{
          extend: 'copyHtml5',
          text: '<img src="{{ asset('admincss/img/icon_copy.png')}}">',
          titleAttr: 'Copy',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'excelHtml5',
          text: '<img src="{{ asset('admincss/img/icon_xlsx.png')}}">',
          titleAttr: 'Excel',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'csvHtml5',
          text: '<img src="{{ asset('admincss/img/icon_csv.png')}}">',
          titleAttr: 'CSV',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'pdfHtml5',
          text: '<img src="{{ asset('admincss/img/icon_pdf.png')}}">',
          titleAttr: 'PDF',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'print',
          text: '<img src="{{ asset('admincss/img/icon_print.png')}}">',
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