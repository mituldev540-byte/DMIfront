@extends('employee.employeelayouts.app')
@section('main-content')

<!-- MAIN -->
<style>
.btn-action i{
    padding: 0px 4px;
}
.dt-buttons{
    text-align:right;
}
.pull-right-add {
    left: 70% !important;
}


.pull-right-add{
    left: 83%;
}
.btnDone {
  width: 100%;
  font-weight: bold;
  text-align: center;
  color: black;
  background-color: #3ffc00 !important;
  border:1px solid #3ffc00 !important;
}
.btn-primary {
    padding: 5px 12px!important;
    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);
    border: 1px solid #e2a616 ;
    color: #000!important;
    font-weight: bold;
}
.buttons-copy{
    display:none;
}
.btn-view-edit,.btn-delete {
    background: transparent;
}
/* .fa-edit{
    color: #0f4cc5!important;
} */
.fa-trash{
    color: #ef1010!important;
}
/* .modal-header {
    display: flex;
    background: #ffff99 !important;
    text-align: center;
    border-bottom: 2px solid #369d03 !important;
} */
.howtodopopup .form-group {
    margin-bottom: 10px!important;
    display: block!important;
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
div#sampleTable4_filter {
    margin-bottom: 5px;
}


  /* ====== */

  .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
  table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

  .add-btns {position: absolute;right: 15px;top: 12px;}
  div.dataTables_wrapper div.dataTables_paginate{margin-top: 10px;}
  .dt-buttons {position: relative;z-index: 1;margin-bottom: 5px;     margin-right: 100px;}
  .table-responsive{width: 100%;}
  div.dataTables_wrapper div.dataTables_filter input{width: 100% !important;}
  div.dataTables_wrapper div.dataTables_filter label{display: flex; align-items: center;}

  @media (max-width: 1130px) {
    .table-responsive{overflow-x: hidden;}
    .table-responsive .table{display: block;overflow-x: auto;}
  }

  @media (max-width:1024px) {
    .add-btns {position: unset;float: right;margin-right: 15px;margin-bottom: 10px;}
    .table-box {margin-top: 10px;}
  }

  @media (max-width: 991px) {
    .modal .row.form-group > .col-md-2.col-xs-12.text-right {text-align: left;}
  }

  @media (max-width: 600px) {
    .add-btns {position: unset;float: none;margin-right: 15px;display: flex;justify-content: end;width: 100%;padding-top: 10px;}
    .add-btns > a{display: inline-block; max-width: 150px ;}
    .col-lg-2.col-md-3.col-xs-4.cs1, .col-lg-2.col-md-3.col-xs-3.cs3 {width: calc(50% - 30px);}
    div.dataTables_wrapper div.dataTables_filter{width: auto;}
  }

  @media (max-width: 450px) {
    .col-lg-2.col-md-3.col-xs-4.cs1, .col-lg-2.col-md-3.col-xs-3.cs3 {width: 100%;padding-left: 15px !important;padding-right: 15px !important;}
    .add-btns > a {margin-right: 15px !important;}
    .col-lg-2.col-md-3.col-xs-3.cs3 > table{margin: 0 !important;}
  }

  div.dataTables_wrapper div.dataTables_info{
        margin-bottom: 20px !important;
  }

</style>
 <?php
  $segments = request()->segments();
   $employeeID = Auth::user()->id;
  $emp=DB::table('employees')->where('id',$employeeID)->first();
?>
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h3>Frequently Asked Question<span style="float:right;">View / Edit</span></h3>
      </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <div class="panel-body">
              <div class="">
                @if ( session()->has('success') )
                  <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                  @endif
                  @if ( session()->has('error') )
                  <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                  @endif 

                <!-- <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-2 pull-right-add">
                      <a href="{{route('empfaq.create')}}" class="btn btn-primary btn-block">Add Faq</a>
                    </div>
                  </div>
                 
                </div> -->

                <div class="col-md-12 top-box" style="position: relative;z-index:1;padding-top: 10px;">   
                  @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                  <div class="add-btns">
                    <a href="{{route('empfaq.create')}}" class="btn btn-primary btn-block">Add FAQ</a>
                  </div>
                  @else
                   @if($emp->add_faq == '1')
                    <div class="add-btns">
                    <a href="{{route('empfaq.create')}}" class="btn btn-primary btn-block">Add FAQ</a>
                  </div>
                   @else
                    <div class="add-btns">
                    <a href="" href="#" data-toggle="modal" data-target="#UserrightsModaldelete" class="btn btn-primary btn-block">Add FAQ</a>
                  </div>
                   @endif
                   @endif

                </div>
                
                <div class="col-md-12 table-box">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="sampleTable4">
                      <thead>
                        <tr>
                          <th style="text-align:center;">id </th>
                          <th style="text-align:center;">Question</th>
                          <th style="text-align:center;">Answer</th>
                          <th style="text-align:center;min-width: 90px;" class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $index = 1;
                        ?>
                     @foreach($faqs as $faq)
                        <tr>
                          <td style="text-align:center;">{{$index}}</td>
                          
                          <td>{!!$faq->question!!}</td>
                          <td>{!!$faq->answer!!}</td>
                          
                         
                          <td style="text-align:center;">
                           @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                              <a class="btn-action view-btn" href="#" data-toggle="modal" data-target="#myModal_<?php echo $faq->id;?>"><i class="fa fa-eye" ></i></a>
                              
                              @else
                              @if($emp->view_faq == '1')
                                 <a class="btn-action view-btn" href="#" data-toggle="modal" data-target="#myModal_<?php echo $faq->id;?>"><i class="fa fa-eye" ></i></a>
                                @else 
                                 <a class="btn-action view-btn" href="#"  data-toggle="modal" data-target="#UserrightsModaldelete"  ><i class="fa fa-eye" ></i></a> 
                              @endif
                              @endif
                               @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                              <a class="btn-action btn-view-edit" href="{{route('empfaq.edit',$faq->id)}}"><i class="fa fa-edit"></i></a>
                               @else
                               @if(isset($emp->edit_faq) && $emp->edit_faq=='1')
                                <a class="btn-action btn-view-edit" href="{{route('empfaq.edit',$faq->id)}}"><i class="fa fa-edit"></i></a>
                                @else
                                  <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModaldelete" ><i class="fa fa-edit"></i></a>
                                @endif
                                @endif
                                @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')

                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                {event.preventDefault();document.getElementById('delete-id-{{$faq->id}}').submit();} else{event.preventDefault();}" href="{{route('faq.destroy',$faq->id)}}"><i class="fa fa-trash"></i></a>
                                <form action="{{ route('empfaq.destroy',$faq->id) }}" method="post" style="display:none" id="delete-id-{{$faq->id}}">
                                {{csrf_field()}} {{method_field('DELETE')}}
                                </form>

                                @else
                                @if(isset($emp->delete_faq) && $emp->delete_faq=='1')
                                     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                {event.preventDefault();document.getElementById('delete-id-{{$faq->id}}').submit();} else{event.preventDefault();}" href="{{route('faq.destroy',$faq->id)}}"><i class="fa fa-trash"></i></a>
                                <form action="{{ route('empfaq.destroy',$faq->id) }}" method="post" style="display:none" id="delete-id-{{$faq->id}}">
                                {{csrf_field()}} {{method_field('DELETE')}}
                                </form>
                                @else
                                  <a class="btn-action btn-delete"  href="" data-toggle="modal" data-target="#UserrightsModaldelete" ><i class="fa fa-trash"></i></a>
                                @endif
                                @endif
            				
            				<div id="myModal_<?php echo $faq->id;?>" class="modal fade howtodopopup" role="dialog">
                                <div class="modal-dialog" style="max-width:600px;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        
        <h4 class="modal-title text-center" style="font-size: 22px;line-height:1.9">
        <img src="{{ asset('public/admincss/img/logo.png') }}" class="pull-left" style="width:70px;"/> 
        <span style="vertical-align: sub; font-weight: bold;">Frequently Asked Questions </span> </h4>
        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body col-md-12" style="width:100%;">
       <div class="row form-group">
           
           {{-- <div class="col-md-9">
               <input type="text" class="form-control" style="background-color: #2fa6f2 !important;text-align: center;color: #ffffff;font-weight: bold;font-size: 19px !important;" value="" readonly/>
           </div> --}}
       </div>
       <?php if($faq->question!=''){ ?>
            <div class="row form-group">
               <div class="col-md-2 col-xs-12 text-right">
                   <label class="control-label">Question :</label>
               </div>
               <div class="col-md-10 col-xs-12">
                   <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $faq->question;?>" readonly/>
               </div>
           </div>
       <?php }
       if($faq->answer!=''){ ?>
        <div class="row form-group">
           <div class="col-md-2 col-xs-12 text-right">
               <label class="control-label">Answer :</label>
           </div>
           <div class="col-md-10 col-xs-12">
               <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $faq->answer;?>" readonly/>
           </div>
       </div>
   <?php } ?>
      

      </div>
      <div class="modal-footer">
        <div class="col-xs-12">
          <div class="btn-box">
            <ul>
              <li><button type="button" class="btn_new_cancel commonbtn" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;">Cancel</button></li>
            </ul>
          </div>
        </div>
        
      </div>
    </div>

  </div>
                            </div>
            				
                          </td>
                        </tr>
                        <?php
                        $index++;
                        ?>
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
    $('#sampleTable4').DataTable( {
        dom: 'Bfrtip',
        "oLanguage": { "sSearch": "Search" },
        "autoWidth": false,
       "columns": [
                     { "width": '3%' },
                     { "width": '30%' },
                     { "width": '30%' },
                     { "width": '10%' }
                     
                     
                  ],
                  
        buttons: [
            {
                extend:    'copyHtml5',
                text:      '<img src="{{ asset('/public/admincss/img/icon_copy.png') }}">',
                titleAttr: 'Copy',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'excelHtml5',
                text:      '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'csvHtml5',
                text:      '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',
                titleAttr: 'CSV',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'pdfHtml5',
                text:      '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',
                titleAttr: 'PDF',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'print',
                text:      '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',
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

