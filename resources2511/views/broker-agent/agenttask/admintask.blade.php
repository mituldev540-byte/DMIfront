@extends('broker-agent.brokerlayouts.app')

@section('main-content')

<style>

    /*.content-wrapper{

        margin-top: 30px !important;

    }*/

    .dt-buttons{

        text-align:right;

    }




    .pull-right-add {

        left: 70% !important;

    }


    .dt-button img {

        width: 25px !important;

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

</style>

<style>

  .btn-renew {

    display: block;

    width: 100%;

    color: #444;

    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);

    border: 1px solid #e2a616;

    padding: 8px 0px !important;

    font-size: 14px !important;

    margin-bottom: 0;

  }

  .btn-renew:hover {

    color: #444;

    background: linear-gradient(180deg, #ffe4a3 50%, #f5c34d 50%);

    border: 1px solid #1px solid #e2a616 !important;

    padding: 8px 0px !important;

    font-size: 14px !important;

  }

    .business_juris {

        width: 26%;

    }

    .add-btn {

        float: right;

        padding-right: 15px;

        margin-bottom: -32px;

        position: relative;

        z-index: 1;

    }

    div.dataTables_wrapper div.dataTables_paginate {

        margin-top: 10px;

        white-space: nowrap;

        text-align: right;

    }

    td .btn-view-edit > i {

        border: 1px solid #367fa9;

        color: #3db0e1;

        height: 27px;

        width: 27px;

        line-height: 1.4;

        transition: all 0.2s;

        border-radius: 3px;

        text-align: center;

        margin: 0;

        background: none;

        display: flex;

        justify-content: center;

        align-items: center;

    }

    .fa-edit {

        color: #0f4cc5 !important;

        padding: 5px;

    }

    .fa-edit {

        color: #0f4cc5 !important;

        padding: 5px;

    }

    td .btn-view-edit, td .view-btn, td .btn-delete, td .btn-view-print {

        background: none !important;

        display: inline-block;

        cursor: pointer;

    }

    a:hover, a:focus {

        color: #3b98c8;

        text-decoration: none;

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

        display: flex;

        justify-content: center;

        align-items: center;

    }

    .fa-trash {

        color: #ef1010 !important;

        padding: 5px !important;

        margin: 0px !important;

    }

    .table > tbody > tr > td, .table > tfoot > tr > td, .table > thead > tr > td {

        vertical-align: middle;

    }

    .dt-buttons {

        float: right;

        margin-bottom: 10px;

           margin-right: 100px;


    }

    .w-10 {

        width: 32%;

    }

    .new_set {

        float: left;

        width: 68% !important;

        margin-left: 16% !important;

        margin-right: 20% !important;

    }

    .col-xs-6.col-md-3 > .row > .control-label, .col-xs-6.col-md-2 > .control-label, .col-xs-6.col-md-3 > .control-label, .business_tab.business_juris > .control-label, .business_tab.business_city > .control-label, .business_tab.business_county > .control-label, .business_tab.business_license > .control-label, .business_tab.business_expire > .control-label, .insu_tab.insu_state > label, .insu_tab.insu_type_l > label, .insu_tab.insu_licen_id > label, .insu_tab.insu_expire > label, .insu_tab.insu_notes > label, .insu_tab .insu_license > label {

        text-align: left !important;

        width: 100%;

    }

    .business_tab label {

        font-size: 16px;

        font-weight: normal;

    }

    .new_set {

        float: left;

        width: 68% !important;

        margin-left: 16% !important;

        margin-right: 20% !important;

    }

    .content-header {

        background: #fafbfc !important;

        color: #6c757d !important;

        padding-top: 8px !important;

        padding-bottom: 9px !important;

        text-align: center !important;

    }

    /* section.content-header {

        display: inline-block;

        background: #fafbfc !important;

        color: #6c757d !important;

        border: 2px solid #222 !important;

        text-align: center;

        width: 100%;

    } */

    .dashbaordheader {

        padding: 5px 11px 5px !important;

        background: #d2ebf5 !important;

    }

    .dashbaordheader h1 {

        width: 100% !important;

    }

    .content-header > h1 {

        margin: 0;

        font-size: 24px;

    }

    .dashbaordheader h1 {

        margin: 0px !important;

        text-align: center;

        width: 72%;

    }

    .help-block strong { color:#bd2626; }

    .help-block { color:#bd2626; }

    .modal-dialog .modal-content {

        width: 100% !important;

        max-width: 800px;

        margin: auto;

    }

    #table3_length, #table7_length {

        width: 50%;

        text-align: left !important;

        float: left;

    }

    #table3_info, #table7_info {

        width: 50%;

        /* text-align: right !important; */

    }

    .close-btn {

	    position: absolute;

        top: 50%;

        right: 5px !important;

        transform: translateY(-50%);

        color: #000 !important;

        opacity: 1 !important;

        font-size: 25px;

        /* border: 1px solid #000 !important; */

        width: 25px;

        height: 25px;

        display: flex;

        justify-content: center;

        align-items: center;

        border-radius: 5px;

        cursor: pointer;

        margin-top: 0 !important;

    }

    button.close {

        -webkit-appearance: none;

        padding: 0;

        cursor: pointer;

        background: 0 0;

        border: 0;

    }

    .panel .panel-heading .panel-title {

        background: #4cabe2c2;

        margin: 0;

        color: #fff !important;

        font-weight: 500;

        padding: 5px;

        font-size: 27px;

        text-align: center;

    }

    .panel {

        background-color: white !important;

        margin-top: 10px;

    }

    .container-fluid {

        padding-right: 15px !important;

        padding-left: 15px !important;

        margin-right: auto ;

        margin-left: auto;

    }

    .panel-group .panel {

        margin-top: 0;

        padding: 10px 10px;

        margin: 10px 0;

    }

    .panel-group .panel {

        margin-top: 5px !important;

    }

    .panel-group .panel {

        margin-top: 5px !important;

    }

    #accordion .panel .panel-heading .panel-title {

        border-top: 3px solid #4cabe2c2 !important;

        box-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);

        background-color: #fff;

        background-clip: border-box;

        border: 0 solid rgba(0, 0, 0, .125);

        border-radius: 0.25rem;

    }

    .panel .panel-heading .panel-title {

        padding: 0px;

    }

    .panel-title > a {

        display: block;

        font-size: 15px;

        color: #075387;

        padding: 15px;

        text-decoration: none;

    }

    .panel-title > a {

        text-align: left;

    }

    .panel-title > a.collapsed::before {

        float: right !important;

        content: "\f067";

    }

    .panel-title > a::before {

        padding-right: 30px;

    }

    .panel-title > a::before {

        float: right !important;

        font-family: FontAwesome;

        content: "\f068";

        padding-right: 5px;

    }

    .panel-title > a {

        font-size: 15px;

        color: #075387;

    }

	.panel .panel-body {

		padding: 15px !important;

	}

	.btn-box > ul {

		display: flex;

		justify-content: center;

		padding: 0;

		list-style: none;

		width: 100%;

		column-gap: var(--col-gap) !important;

	}

	.btn_new_save, .btn_new_cancel {

		padding: 0px !important;

		width: 78px !important;

		height: 26px !important;

		border-radius: 7px !important;

	}

	ol, ul {

		margin-top: 0;

		margin-bottom: 10px;

		list-style: none;

	}

	.btn_new_cancel {

		cursor: pointer;

		margin: 0 !important;

		margin-left: 15px !important;

	}

	.dataTables_wrapper .dataTables_filter {

		float: left !important;

		text-align: right !important;

		margin-bottom: 5px;

	}

    @media (max-width: 400px) {

            #exampleModal .table-responsive  {overflow-x: hidden;}

            #exampleModal .table-responsive table{ display: block; overflow-x: auto !important;}

        }

    .table > tbody > tr > td{

        /* padding: 6px 8px 6px 8px !important; */

        vertical-align: middle;

    }

    .dataTables_length, .dataTables_info,.dataTables_paginate {display: inline-block;vertical-align: middle;padding-top: 0px;}

    .dataTables_length, .dataTables_info {width: 25%;}

    div.dataTables_wrapper div.dataTables_info {text-align: right !important; padding-top: 0; float: unset;}

    .dataTables_paginate{width: 50%;}

    @media (max-width:1199px) {

        .dataTables_length,.dataTables_info {width: 50% !important;}

        .dataTables_paginate.paging_input {width: 100% !important;margin-top: 10px !important;text-align: right !important;}

        .dataTables_paginate{width: 100%;}

    }

    @media (max-width:991px) {

        .box-tools > form {

            display: block;

            justify-content: center;

            flex-wrap: wrap;

        }

    }

    .table-responsive:has(#sampleTable4) {

        overflow-y: hidden;

    }

    @media (max-width:1105px) {

        .table-responsive:has(#sampleTable4) {

            overflow-x: hidden !important;

        }



        .table-responsive:has(#sampleTable4) table {

            display: block !important;

            overflow-x: auto !important;

        }

    }

    @media (max-width: 450px) {

        .dataTables_length, .dataTables_info {width: 100% !important;}

        .m-10 {

            margin-top: 30px;

        }

    }

    @media (max-width: 400px) {

        .dataTables_paginate.paging_input{white-space: wrap !important;}

        .dataTables_paginate.paging_input > span {margin-bottom: 10px;display: inline-block;}

    }

    @media screen and (max-width: 767px) {

        .dataTables_paginate{width: 100%; text-align:right;}

        div.dataTables_wrapper div.dataTables_paginate{width: 100%; text-align:right;}

        div.dataTables_wrapper div.dataTables_length{text-align:left;}

    }

    @media screen and (max-width: 767px) {

        .table-responsive {

        width: 100%;

        margin-bottom: 15px;

        overflow-y: hidden;

        -ms-overflow-style: -ms-autohiding-scrollbar;

        border: none;

        }

    }

    @media (max-width:450px) {

        div.dataTables_wrapper div.dataTables_length {

        text-align: right;

        }}

        @media only screen and (min-width: 421px) and (max-width: 768px) {

    .panel-body {

        margin-top: 0px !important;

    }

    }

    @media (max-width: 1299px) {

        .nav-tabs > li {

            width: 25% !important;

            float: left !important;

            margin-bottom: 5px;

        }

    }

    @media (max-width:991px) {

        .form-tab label {

            padding: 5px 15px !important;

        }

    }

    @media (max-width: 600px) {

        .nav-tabs > li {

            width: 100% !important;

            margin-bottom: 5px;

            float: left !important;

        }

    }

    @media only screen and (min-width: 421px) and (max-width: 768px) {

        .panel-body {

            margin-top: 0px !important;

        }

    }

    @media only screen and (max-width: 420px) {

        .panel-body {

            margin-top: 0px !important;

        }

    }

    @media (max-width: 480px) {

        .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-8 {

            width: 100%;

        }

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

              <div class="">

                 @if( session()->has('success') )

                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                @endif

                <div class="col-md-12">

                  <div class="row">

                    <div class="add-btn" style="">

                      <a href="{{route('agenttask.create')}}" class="btn btn-primary btn-block">Add New</a>

                    </div>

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

									<td style="text-align: center;">@if($com->created_at!='') {!! date('m-d-Y',strtotime($com->created_at)) !!} <br> {{$com->time}}@endif</td>



									

                                    <td style="background-color:{{$class}};">{{$com->priority}}</td>

 

 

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

									<td>

                                        <div style="display: flex; justify-content: center; gap: 5px;">

                                            <a class="btn-action btn-view-edit" href="{{route('agenttask.edit',$com->id)}}"><i class="fa fa-edit"></i></a>

                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                                            {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>

                                            <form action="{{ route('agenttask.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">

                                            {{csrf_field()}} {{method_field('DELETE')}}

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

    <div class="modal fade" id="myworktasksubjectModal" role="dialog">



   <div class="modal-dialog" style="width:20%;">



      <!-- Modal content-->



      <div class="modal-content">



         <div class="modal-header">



         



            <h4 class="modal-title">

            <span class="pull-center">

                  </span>

                  Task Subject

                     <span class="pull-right" style="margin-right: 15px;">

                     

                  </span></h4>

            <button type="button" class="close" data-dismiss="modal">&times;</button>

            



         </div>



         <div class="modal-body">



            <div class="row">



               <div class="col-md-12 showworktasksubject" style="text-align:center;">



               </div>







            </div>







         </div>



         <div class="modal-footer" style="text-align: center !important;">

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

                    "targets": 0

                }],

        "order": [[ 0, 'asc' ]],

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



