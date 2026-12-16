@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp

<!-- MAIN -->
<style>
  td{white-space: nowrap; }
  .content-header {
	position: relative;
	padding: 10px 15px 9px 15px;
}
.panel {
	padding-bottom: 5px !important;
	padding-top: 0px;
}
  .dataTables_length, .dataTables_info {
    width: 26% !important;
    display: inline-block;
}
  .modal-footer {
    text-align: center;
  }
/* .btn-action i{
    padding: 0px 4px;
} */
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
.fa-edit{
    color: #0f4cc5!important;
}
.fa-trash{
    color: #ef1010!important;
}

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


/* ================ */

.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-buttons img {width: 22px;}
.add-btns {float: right;margin-bottom: -32px;padding-right: 15px;position: relative;z-index: 1;}
.dt-buttons {
	margin-right: 155px;
	margin-bottom: 10px;
	/* margin-top: -5px; */
}
@media (max-width:1023px) {
  .table-responsive:has(#sampleTable4) {
        overflow-x: hidden !important;
    }

    .table-responsive:has(#sampleTable4) table {
        display: block !important;
        overflow-x: auto !important;
    }
}


@media (max-width:550px) {
  .dataTables_filter {width: 100%;}
}

</style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1> How To Do<span style="float:right;">View / Edit</span></h1>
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
               
                <div class="add-btns">
                  <a href="{{route('howtodo.create')}}" class="btn btn-primary btn-block">Add How To Do</a>
                
                </div>
               
                
                <div class="col-md-12">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="sampleTable4">
                      <thead>
                        <tr>
                          <th style="text-align: center;width: 10px;min-width: 10px;">No </th>
                          <th style="width: 40px;min-width: 40px;">How To Do #</th>
                          <th style="width: 200px;min-width: 200px;">Subject</th>
                          <th style="width: 50px;min-width: 50px;">Software</th>
                          <th style="width: 200px;">Website</th>
                          <th style="width: 60px;min-width: 60px;">Telephone</th>
                          <th style="width: 50px;min-width: 50px;" class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $index = 1;
                        ?>
                     @foreach($homecontent as $sli)
                        <?php
                          $backupused = DB::table('tab_backup')->where('how_to_do','=',$sli->howtodoid)->get()->count(); 
                          $howtodos = DB::table('howtodos_steps')->where('howtodo_id','=',$sli->id)->first(); 
                        ?> 
                        <tr>
                          <td style="text-align:center;">{{$index}}</td>
                          <td  style="text-align:center"><a href="{{route('howtodo.edit', $sli->id)}}">{!!$sli->howtodoid!!}</a></td>
                          <td><a href="{{route('howtodo.edit',$sli->id)}}">{!!$sli->subject!!}</a></td>
                          <td>{!!$sli->software!!}</td>
                          
                          <td>{!! nl2br(wordwrap($sli->website, 40, "\n", true)) !!}</td>
                          <td style="text-align:center;white-space: nowrap;">{!!$sli->telephone!!}</td>
                         
                          <td style="text-align:center;">
                          @if (!empty($howtodos->photo))
                          <a class="btn-action btn-view-pdf" data-toggle="modal" num="{{ $howtodos->photo ?? '' }}" href="{{ s3_private_url('adminupload/' . ($howtodos->photo ?? ''), 10) }}" target="_blank" style=""> <i class="fas fa-file-pdf"></i> </a>
                          @else
                          @endif
                          <a class="btn-action btn-view-eye" href="#" data-toggle="modal" data-target="#myModal_<?php echo $sli->id;?>"><i class="fa fa-eye" ></i></a>
                              <a class="btn-action btn-view-edit" href="{{route('howtodo.edit',$sli->id)}}" style="margin: 0;"><i class="fa fa-edit" style="margin-left: 0 !important;"></i></a>
                              <form action="{{ route('howtodo.destroy',$sli->id) }}" method="post" style="display:none" id="delete-id-{{$sli->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                              </form>
                              <?php
                                if ($backupused > 0) {
                                ?>
                                     <a class="btn-action btn-delete" style="margin: 0;" href="#" data-toggle="modal" data-target="#UserrightsModaldelete">
                                            <i class="fa fa-trash" style="margin-left: 6px !important;"></i>
                                        </a>
                                <?php
                                } else {
                                    if ($sli->finalstep == "1") { ?>
                                    <a class="deleteNone" href="#" style="width: 35px; display: inline-block;"></a>
                                    <?php } else {
                                ?>
                                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))
                                        {event.preventDefault();document.getElementById('delete-id-{{$sli->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$sli->id)}}">
                                            <i class="fa fa-trash" style="margin-left: 6px !important;"></i>
                                        </a>
                                <?php
                                    }
                                ?>
                                  
                                <?php
                                }
                                ?>
            				
            				<div id="myModal_<?php echo $sli->id;?>" class="modal fade howtodopopup" role="dialog">
                                <div class="modal-dialog" style="width:70%;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        
        <h4 class="modal-title text-center" style="">
          <img src="{{ s3_public_url('admincss/img/logo.png') }}" class="pull-left" style="width:70px;"/> 
          <span style="vertical-align: sub; font-weight: bold;">How To Do - <?php echo $sli->subject;?></span>
          <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
        </h4>
          
      </div>
      <div class="modal-body" style="overflow:auto;width: 100%;padding-bottom: 0;">
       <div class="row form-group">
           <div class="col-md-3 text-right">
               <label class="control-label">Subject:</label>
           </div>
           <div class="col-md-8">
               <input type="text" class="form-control" style="background-color: #2fa6f2 !important;text-align: center;color: #ffffff;font-weight: bold;font-size: 19px !important;" value="<?php echo $sli->subject;?>" readonly/>
           </div>
       </div>
       <?php if($sli->website!=''){ ?>
                <div class="row form-group">
                   <div class="col-md-3 text-right">
                       <label class="control-label">Website:</label>
                   </div>
                   <div class="col-md-8">
                    <a style="display:block;margin-bottom: 0;" href="{{$sli->website}}" target="_blank" class="btn_new btn-renew">{{$sli->website}}</a>
                </div>
            </div>
        <?php } if($sli->software!=''){ ?>
            <div class="row form-group">
               <div class="col-md-3 text-right">
                   <label class="control-label">Software:</label>
               </div>
               <div class="col-md-8">
                   <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $sli->software;?>" readonly/>
               </div>
           </div>
       <?php }
       if($sli->telephone!=''){ ?>
        <div class="row form-group">
           <div class="col-md-3 text-right">
               <label class="control-label">Telephone:</label>
           </div>
           <div class="col-md-8">
               <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $sli->telephone;?>" readonly/>
           </div>
       </div>
   <?php } ?>
      <?php $l=1; 
       $notecon = count($howtodo);?>
		@if($notecon != NULL)
       	@foreach($howtodo as $how)  
       	@if($sli->id == $how->howtodo_id)
       	<?php //echo $how->id;?>
        <?php if($how->steps!=''){?>
        <div class="row form-group">
            <div class="col-md-3  text-right">
                <label class="control-label">Step <?php echo $l; $l++;?>: </label>
            </div>
            <div class="col-md-8">
            <p style="text-align: left;border-radius: 0px;border: 2px solid #29abe2;font-size: 16px !important;outline: 0;color: #000;padding: 8px 6px;background-color: #f1f1f1;"> <?php echo nl2br(stripslashes($how->steps));?></p>
            </div>
            <?php $ext = pathinfo($how->photo, PATHINFO_EXTENSION); ?>
            <?php if($how->photo !='' && $ext == 'pdf') { ?>
              <div class="col-md-1"><a href="{{ s3_private_url('adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-file-pdf-o" style="font-size:23px!important;color:red;margin-top: 8px!important"></i></a></div>
              <?php }else if($how->photo !='' && $ext == 'docx'){ ?>
                <div class="col-md-1"><a href="{{ s3_private_url('adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-file-word-o" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>
              <?php }else if($how->photo !='' && ($ext == 'xlsx' || $ext == 'csv')){ ?>
                <div class="col-md-1"><a href="{{ s3_private_url('adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-file-excel-o" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>
              <?php }else if($how->photo !=''){ ?>
              
              <div class="col-md-1"><a href="{{ s3_private_url('adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-image" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>
            <?php } ?>
      </div>
      <?}?>
       @foreach($howtodo1 as $notes1)
          @if($notes1->noteid==$how->id)
      
      <div class="form-group col-md-12">
            <div class="col-md-2  text-left">
          <label class="control-label">Step <?php echo $l; $l++;?>:</label>
            </div>
          <div class="col-md-9" style="text-align:left;">
      <input type="text" class="form-control" value="<?php echo $notes1->steps;?>" readonly/>
        </div>  
        
        
        </div>
        <div><img src=""></div>
        @endif
          @endforeach
        @endif
       @endforeach
       @endif
       <?php if($sli->finalstep){ ?>
<div class="row form-group">
   <div class="col-md-2 text-right">
       <label class="control-label"></label>
   </div>
   <div class="col-md-9">
      <button type="button" class="btn btnDone">Done</button>
   </div>
</div>
<?php } ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn_new_cancel commonbtn" data-dismiss="modal" style="padding: 0px !important;width: 78px !important;height: 26px !important;border-radius:7px !important;">Close</button>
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
            var table = $('#sampleTable4').DataTable({
                dom: 'Bfrtlip', 
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
              
            
            buttons: [

{

    extend:    'excelHtml5',

    title: 'List of Ratings',

    text:      '<img src="{{s3_public_url('/admincss/img/icon_xlsx.png')}}">',

    titleAttr: 'Excel',

    exportOptions: {

        columns: "thead th:not(.noExport)"

    }

},

{

    extend:    'csvHtml5',

    title: 'List of Ratings',

    text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',

    titleAttr: 'CSV',

    exportOptions: {

        columns: "thead th:not(.noExport)"

    }

},

{

    extend:    'pdfHtml5',

    title: 'List of Ratings',

    text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

    titleAttr: 'PDF',

    exportOptions: {

        columns: "thead th:not(.noExport)"

    }

},

{

    extend:    'print',

    text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',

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

