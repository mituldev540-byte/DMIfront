@extends('customers.layouts.app')

@section('main-content')

<style>

/*.content-wrapper{

    margin-top: 30px !important;

}*/

.add-btn {	float: right;	margin-bottom: -32px;	position: relative;	z-index: 1;}

  .add-btn > a {min-width: 120px;}



    @media (max-width:650px) {

      .add-btn {margin-bottom: 10px;}

  }



  .add-btns {

    position: absolute;

    top: 4px;

    right: 30px;

    z-index: 1;

}



#sampleTable4_info {

    padding-top: 0px;

    margin-left: 439px;

    margin-bottom: 0 !important;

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





.dt-buttons{

    text-align:right;

}

.pull-right-add {

    left: 87% !important;

}

.btn-block {

    width: 62% !important;

}

.btn-block {

    width: 72% !important;

}



/* .dt-button img {

    width: 100% !important;

} */



.dt-buttons {

    float: right;

    margin-bottom: 20px;

    margin-right: 90px;

    width: 25%;

    margin-top: 5px;

}



.btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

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

</style>

<style>

   .bregular {

      background-color:#fef99b;

   }

   .burgent {

      background-color:#fd9800;

   }

   .bvurgent {

      background-color:#f55d1e;

   }

   .error {

      color:red;

   }

   
.dt-button {
    width: auto !important;
    border: none;
    background: none;
}
.dt-button img {
    width: 27px;
}

.add-btns {
    position: absolute;
    top: -10px;
    right: 7px;
    z-index: 1;
}

.table {
    white-space: nowrap;
}
.dt-buttons{

    position: absolute;
    right: 0px;
    margin-right: 129px;
    top: -16px;

}

   </style>

<!-- MAIN -->

    <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

            <h1>List of Task<span style="float:right;">View / Edit</span></h1>

      </section>

      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

            <div class="panel-body">

              <div class="panel-body-form">

                 @if(session()->has('success') )

                    <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                 @endif

                <div class="col-md-12 position-relative">

                    <div class="add-btns">

                        <a href="{{ route('membertask.create') }}" class="btn btn-primary">Add New</a>

                    </div>

                </div>



                

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4">

                      <thead>

                        <tr>

                        <th style="width: 26.0625px;">No</th>



                        <th style="width: 66.8438px;">Creation Date</th>



                        <th style="width: 66.8438px;">Priority</th>



                        <th style="width: 71.9375px;">Employee / User</th>



                        <th style="width: 71.9375px;">For Whom</th>



                        <th style="width: 114.438px;">Subject</th>



                        <th style="width: 95.375px;">Send By</th>



                        <th style="width: 107.609px;">Status</th>



                        <th style="width: 179.906px;">Due Date</th>



                        <th style="width: 77.0781px;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      

                      <tbody>

                            @foreach($task as $com)

                                <?php 

                                $color = DB::table('general_settings')->first();

                                $class = '';

                                if($com->priority == "Regular") {

                                    $class = $color->Regular;

                                } else if($com->priority == "Very Urgent") {

                                    $class = $color->veryurgent;

                                } else if($com->priority == "Urgent") {

                                    $class = $color->Urgent;

                                }?>

								<tr>

									<td style="text-align:center;">{{$loop->index+1}}</td>

									<td style="text-align: center;">@if($com->created_at!='') {!! date('m/d/Y',strtotime($com->created_at)) !!} <br> {{$com->time}}@endif</td>



									<td style="background-color:{{$class}};">{!! $com->priority !!}</td>



                                        <td>



                                            @foreach($emp as $com1) @if($com->employeeid==$com1->id) {{ucwords($com1->fname.' '.$com1->mname.' '.$com1->lname)}} @endif @endforeach</td>

                                            <?php $insurancecompany = DB::table('insurancecompany')->where('id', $com->insurance_company)->first();

                                            $agent = DB::table('agents')->where('id', $com->insurance_company)->first();

                                            $member = DB::table('customers')->where('id', $com->insurance_company)->first(); ?>

                                        <td>

                                            @if ($com->whone == 'Insurance Company') 



                                                @if (!is_null($insurancecompany))

                                                

                                                    {{ $insurancecompany->insuranceid ?? '' }} <br> Insurance Company  

                                                    ({{ $insurancecompany->company_name ?? '' }})

                                            @endif



                                            @elseif ($com->whone == 'Agent / Agency')

                                                @if (!is_null($agent))

                                                {{$agent->agent_id ?? ''}} <br> Agent

                                                ({{$agent->fname ?? ''}} {{$agent->lname ?? ''}})

                                                @endif



                                                @elseif ($com->whone == 'Member')

                                                @if (!is_null($member))

                                                {{$member->filename ?? ''}} <br> Member

                                                ({{$member->fname ?? ''}} {{$member->lname ?? ''}})

                                                @endif



                                                @else

                                                Other

                                                ({{$com->insurance_company ?? ''}})



                                                @endif

                                      

                                            </td>

                                           

                                        <td style="text-align:center;">

                                        <a href="#" class="worktasksubject" data-id="{{$com->title}}"><i class="fa fa-eye" style="color: #2869e0;height: 26px;width: 27px;line-height: 1.4;border: 1px solid #2869e0;border-radius: 3px;background: transparent;background-color: transparent;"></i></a>

                                        </td>

                                        <?php $employee = DB::table('employees')->where('id', $com->employeeid)->first(); ?>

                                          

                                        <td>

                                        @if($com->admin_id)

                                            @if($com->admin_id==Auth::user()->id) {{Auth::user()->first_name.' '.Auth::user()->last_name}} @endif

                                            @else

                                            {{ $employee->nametype ?? '' }} {{ $employee->fname ?? '' }} {{ $employee->lname ?? ''}}

                                            @endif



                                            @foreach($emp as $com1)

                                                  @if(isset($com1->name)){{ ucwords($com1->name) }}@endif

                                                

                                            @endforeach

                                            </td>



                                        @php

                                            $color = DB::table('general_settings')->first();



                                                $todaywork = DB::table('todays_work')->where('emp_id',$com->employeeid)->where('clientid',$com->insurance_company)->where('type',$com->title)->orderby('id','desc')->first();



                                                $status = "";



                                                if(isset($todaywork)) {

                                                if($todaywork->work_status == null) {

                                                $status = "Work Started";

                                                    $colorcode = ' #FFFF00 !important;';

                                                }else if($todaywork->work_status == 'Work Under Process') {

                                                    $status = "Work Under Process";

                                                    $colorcode = '#5b67a4 !important;';

                                                }elseif($todaywork->work_status == 'Work Hold') {

                                                    $status = "Work Hold";

                                                    $colorcode = '#5b67a4 !important;';

                                                }  elseif($todaywork->work_status == 'Discussion') {

                                                    $status = "Discussion";

                                                    $colorcode = '#5b67a4 !important;';

                                                }elseif($todaywork->work_status == 'Ready for Cheked') {

                                                    $status = "Done";

                                                    $colorcode = $color->Work_Status_done;

                                                }else{

                                                    $status = '';

                                                    $colorcode='';

                                                }

                                                        

                                                } else {

                                                    if($com->status == 1) {

                                                        $status = "Send";

                                                        $colorcode = $color->Work_Status_ColorPlaningsend;

                                                    } elseif($com->status == 2) {

                                                        $status = "Received";

                                                        $colorcode = $color->Work_Status_ColorPlaningsend;

                                                    } elseif($com->status == 3) {

                                                        $status = "On Hold";

                                                        $colorcode = $color->Work_Status_ColorWork_Hold;

                                                    } elseif($com->status == 4) {

                                                        $status = "Under Process";

                                                        $colorcode = $color->Work_Status_ColorWork_U_P;

                                                    } elseif($com->status == 5) {

                                                        $status = "Waiting";

                                                        $colorcode = $color->Work_Status_ColorPlaningwaiting;

                                                    } elseif($com->status == 6) {

                                                        $status = "Done";

                                                        $colorcode = $color->Work_Status_done;

                                                    }else{

                                                        $colorcode='';

                                                    }

                                                }

                                            @endphp





                                        <td style='background:{{$colorcode}} !important;border:1px solid !important;'>{{$status}}</td>



                                        <td style="text-align: center; width: 10%">@if($com->duedate!='') {!! date('m/d/Y',strtotime($com->duedate)) !!}@endif</td>

									<td style="display: flex; justify-content: center; margin-bottom: 10px;">

										<a class="btn-action btn-view-edit" href="{{route('membertask.edit',$com->id)}}"><i class="fa fa-edit"></i></a>

										<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                                            {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>

                                        <form action="{{ route('membertask.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">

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

<div class="modal fade" id="myworktasksubjectModal" role="dialog">



   <div class="modal-dialog" style="    width: auto !important;">



      <!-- Modal content-->



      <div class="modal-content">



         <div class="modal-header">



         



            <h4 class="modal-title">

            <span class="pull-center">

                  </span>

                  Task Subject

                     <span class="pull-right" style="margin-right: 15px;">

                     

                  </span></h4>

            <button type="button" class="close" data-dismiss="modal" style="position: absolute;right: 15px;top: 10px;">&times;</button>

            



         </div>



         <div class="modal-body">



            <div class="row">



               <div class="col-md-12 showworktasksubject" style="text-align:center;">



               </div>







            </div>







         </div>



         <div class="modal-footer">

            <div class="button-box">

               <ul style="margin-top: 0;">

                    <button type="button" class="btn btn-default btn_new_cancel" style="margin-bottom:0;padding: 0;" data-dismiss="modal">Cancel</button>

               </ul>

            </div>

         </div>



      </div>



   </div>



</div>

<script>

  $(".worktasksubject").click(function () {



    var ids = $(this).attr('data-id');



    $('.showworktasksubject').html(ids);



    $('#myworktasksubjectModal').modal('show');



  });

  $(document).ready(function() {

    var table = $('#sampleTable4').DataTable({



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



$('input.global_filter').on( 'keyup click', function () {

        filterGlobal();

    } );

 

    $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );

table.on( 'order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();

    

     table

        .columns(7)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

      table

        .columns(7)

        .search('^(?:(?!Approval).)*$\r?\n?', true, false)

        .draw();

  });

  </script>

@endsection()



