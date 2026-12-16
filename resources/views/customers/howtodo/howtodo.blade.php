@extends('customers.layouts.app')

@section('main-content')



<!-- MAIN -->

<style>



#sampleTable4_info {

    padding-top: 0px;

    margin-left: 439px;

}



div.dataTables_wrapper div.dataTables_paginate {

    margin: 0px;

    white-space: nowrap;

    text-align: right;

    margin-top: 10px;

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



    .add-btns {

        position: absolute;

        right: 40px;

        top: 2px;}



    @media (max-width: 600px) {

        .add-btns {position: unset;float: none;margin-right: 15px;display: flex;justify-content: end;width: 100%;padding-top: 10px;}

        .add-btns > a{display: inline-block; max-width: 150px ;}

    }





.dt-buttons {

    float: right;

    margin-bottom: 8px;

    margin-right: 150px;

    width: 25%;

}



.btn-action i{

    padding: 0px 4px;

}

.dt-buttons{

    text-align:right;

}

.pull-right-add {

    left: 70% !important;

}

.dt-button {
    width: 11% !important;
    border: none;
    background: none;
}

.dt-button img {

    width: 100% !important;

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

.modal-header {

    display: flex;

    background: #ffff99 !important;

    text-align: center;

    border-bottom: 2px solid #369d03 !important;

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



.panel .panel-body-form{position: relative;}

.panel .panel-body-form .add-btn {position: absolute;right: 23px;width: 135px;z-index: 1;}

div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}

.table > thead > tr > th {padding-right: 25px !important;white-space: nowrap;}

div.dataTables_wrapper div.dataTables_filter label {	display: flex;align-items: center;}



@media (max-width: 991px) {

  .table-responsive{overflow: hidden;}

  .table-responsive table{display: block; overflow-x: auto;}

}



@media (max-width:767px) {

  .table-responsive{border: none; }

}



@media (max-width: 575px) {

  .dataTables_filter {width: 80%;}

}

div#sampleTable4_filter label{
        width: 20% !important;
}
[id^="myModal_"] label {
    text-align: right !important;
    width: 100%;
    padding-top: 2px;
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

              <div class="panel-body-form">

                @if ( session()->has('success') )

                <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                @endif

                @if ( session()->has('error') )

                <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                @endif 

               

                <div class="add-btn">

                  <a href="{{route('memberhowtodo.create')}}" class="btn btn-primary btn-block">Add How To Do</a>

                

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

                          <th style="width: 180px;min-width: 180px;">Website</th>

                          <th style="width: 60px;min-width: 60px;">Telephone</th>

                          <th style="width: 111px;min-width: 50px;" class="noExport">Action</th>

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

                          <td  style="text-align:center"><a href="{{route('memberhowtodo.edit', $sli->id)}}">{!!$sli->howtodoid!!}</a></td>

                          <td><a href="{{route('memberhowtodo.edit',$sli->id)}}">{!!$sli->subject!!}</a></td>

                          <td>{!!$sli->software!!}</td>

                          <td>{!!$sli->website!!}</td>

                          <td style="text-align:center;">{!!$sli->telephone!!}</td>

                         

                          <td style="display: flex; justify-content: center; margin-bottom: 13px;">

                          @if (!empty($howtodos->photo))

                          <a class="btn-action btn-view-pdf" data-toggle="modal" num="{{ $howtodos->photo ?? '' }}" href="{{ s3_private_url('adminupload/') }}/{{ $howtodos->photo ?? '' }}" target="_blank"><i class="fas fa-file-pdf"></i></a>

                          @else

                          @endif

                              <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#myModal_<?php echo $sli->id;?>"><i class="fa fa-eye" style=""></i></a>

                              <a class="btn-action btn-view-edit" href="{{route('memberhowtodo.edit',$sli->id)}}"><i class="fa fa-edit"></i></a>

                            <?php

                            if ($backupused > 0) {

                            ?>

                                <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModaldelete">

                                    <i class="fa fa-trash" style="margin-left: 6px !important;"></i>

                                </a>

                            <?php

                            } else { 

                            if ($sli->finalstep == "1") { ?>

                                <a class="deleteNone" href="#" style="width: 35px; display: inline-block;"></a>

                            <?php } else { ?>



                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                {event.preventDefault();document.getElementById('delete-id-{{$sli->id}}').submit();} else{event.preventDefault();}" href="{{route('memberhowtodo.destroy',$sli->id)}}"><i class="fa fa-trash"></i></a>

                                <form action="{{ route('memberhowtodo.destroy',$sli->id) }}" method="post" style="display:none" id="delete-id-{{$sli->id}}">

                                {{csrf_field()}} {{method_field('DELETE')}}

                                </form>



                            <?php } } ?>

            				

            				<div id="myModal_<?php echo $sli->id;?>" class="modal fade howtodopopup" role="dialog">

                                <div class="modal-dialog" style="width:70%;">



    <!-- Modal content-->

    <div class="modal-content">

      <div class="modal-header">

        

        <h4 class="modal-title text-center" style="font-size: 22px;line-height:1.9">

        <img src="{{ s3_public_url('admincss/img/logo.png')}}" class="pull-left" style="width:70px;"/> 

        <span style="vertical-align: sub; font-weight: bold;">How To Do - <?php echo $sli->subject;?></span> </h4>

        <button type="button" class="close" data-dismiss="modal">&times;</button>

      </div>

      <div class="modal-body col-md-12" style="overflow:auto">

       <div class="row form-group">

           <div class="col-md-2 text-left">

               <label class="control-label">Subject :</label>

           </div>

           <div class="col-md-9">

               <input type="text" class="form-control" style="background-color: #2fa6f2 !important;text-align: center;color: #ffffff;font-weight: bold;font-size: 19px !important;" value="<?php echo $sli->subject;?>" readonly/>

           </div>

       </div>

       <?php if($sli->website!=''){ ?>

                <div class="row form-group">

                   <div class="col-md-2 text-left">

                       <label class="control-label">Website :</label>

                   </div>

                   <div class="col-md-9">

                    <a style="display:block;" href="{{$sli->website}}" target="_blank" class="btn_new btn-renew">{{$sli->website}}</a>

                </div>

            </div>

        <?php } if($sli->software!=''){ ?>

            <div class="row form-group">

               <div class="col-md-2 text-left">

                   <label class="control-label">Software :</label>

               </div>

               <div class="col-md-9">

                   <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $sli->software;?>" readonly/>

               </div>

           </div>

       <?php }

       if($sli->telephone!=''){ ?>

        <div class="row form-group">

           <div class="col-md-2 text-left">

               <label class="control-label">Telephone :</label>

           </div>

           <div class="col-md-9">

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

            <div class="col-md-2  text-left">

                <label class="control-label">Step <?php echo $l; $l++;?> : </label>

            </div>

            <div class="col-md-9">

            <p style="text-align: left;    border-radius: 3px;border: 2px solid #ccd4d9;font-size: 16px !important;outline: 0;color: #000; padding: 6px 6px; background-color: #f1f1f1;"> <?php echo nl2br(stripslashes($how->steps));?></p>

            </div>

            <?php $ext = pathinfo($how->photo, PATHINFO_EXTENSION); ?>

            <?php if($how->photo !='' && $ext == 'pdf') { ?>

              <div class="col-md-1"><a href="{{ s3_private_url('adminupload/' . $how->photo)}}" target="_blank"><i class="fa fa-file-pdf-o" style="font-size:23px!important;color:red;margin-top: 8px!important"></i></a></div>

              <?php }else if($how->photo !='' && $ext == 'docx'){ ?>

                <div class="col-md-1"><a href="{{ s3_private_url('adminupload/' . $how->photo)}}" target="_blank"><i class="fa fa-file-word-o" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>

              <?php }else if($how->photo !='' && ($ext == 'xlsx' || $ext == 'csv')){ ?>

                <div class="col-md-1"><a href="{{ s3_private_url('adminupload/' . $how->photo)}}" target="_blank"><i class="fa fa-file-excel-o" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>

              <?php }else if($how->photo !=''){ ?>

              <!-- <div class="col-md-2"></div>

              <div class="col-md-9">	<img width="80px" height="80px" id="preview_image_5" src="{{asset('public/adminupload/')}}/{{$how->photo}}" /> <i id="loading5" class="fa fa-spinner fa-spin fa-3x fa-fw" style="position: absolute;left: 10%;top:10%;display: none"></i>

              </div> -->

              <div class="col-md-1"><a href="{{ s3_private_url('adminupload/' . $how->photo)}}" target="_blank"><i class="fa fa-image" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>

            <?php } ?>

      </div>

      <?}?>

       @foreach($howtodo1 as $notes1)

														 @if($notes1->noteid==$how->id)

													

													<div class="form-group col-md-12">

													     <div class="col-md-2  text-left">

															<label class="control-label">Step <?php echo $l; $l++;?> :</label>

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

                          <button type="button" class="btn btn-danger btn_new_cancel commonbtn" data-dismiss="modal" style="padding: 0px !important;width: 78px !important;height: 26px !important;border-radius:7px !important;float: left;margin-left: 320px;">Close</button>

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

    <script>

      $(document).ready(function() {

        var table = $('#sampleTable4').DataTable( {



      dom: 'Bfrtlip',



      "oLanguage": { "sSearch": "Search" },



      "columnDefs": [ {



          "searchable": true,



          "orderable": true,



          "targets": [1,2,3,4]



      },



      {



          "searchable": false,



          "orderable": false,



          "targets": [0,5]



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

      });

    </script>  

@endsection()



