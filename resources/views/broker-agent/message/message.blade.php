@extends('broker-agent.brokerlayouts.app')
@section('main-content')

<style>
    .btn-success, .btn-primary {
        color: #444 !important;
        font-weight: 600 !important;
        background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;
        padding: 3px 6px !important;
        font-size: 13px !important;
        margin-bottom:0;
    }
    .btn {
        font-size: var(--font16) !important;
    }
    .btn-success {
        border-top: 1px solid #03876b !important;
        border-left: 1px solid #03876b !important;
        border-right: 1px solid #03876b !important;
        border-bottom: 1px solid #03876b !important;
    }
    label {
        display: inline-block;
        max-width: 100%;
        margin-bottom: 5px;
        font-weight: 700;
    }
    .nav-tabs > li > a:hover {
        border-color: #075387;
        color: #075387;
        background-color: #0cd1f1;
    }
    .schedule-date > ul li > input {
        width: 200px;
    }
    .schedule-date > ul {
        display: flex;
        align-items: center;
        list-style: none;
        justify-content: center;
        flex-wrap: wrap;
        row-gap: 10px;
        padding-left: 0;
    }
    .schedule-date > ul li {
        display: flex;
        align-items: center;
        margin-right: 10px;
    }
    .select2-container .select2-selection--single, .select2-selection.select2-selection--multiple {
        box-sizing: border-box;
        cursor: pointer;
        display: block;
        height: 35px;
        user-select: none;
        -webkit-user-select: none;
    }
    .panel .panel-heading {
        background: #fff !important;
        color: #6c757d !important;
        padding: 0 !important;
    }
    .select2-container--default .select2-selection--single, .select2-selection.select2-selection--multiple {
        background-color: #fff;
        border: 2px solid #29abe2;
        border-radius: 0px;
    }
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
        /* padding-right: 15px; */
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
        margin-right:10px;
    }
    .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th {
        line-height: 1.42857143;
    }
    .table > tbody > tr > td, .table > tfoot > tr > td, .table > thead > tr > td {
        line-height: 1.42857143 !important;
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
    section.content-header {
        display: inline-block;
        background: #fafbfc !important;
        color: #6c757d !important;
        border: 2px solid #222 !important;
        text-align: center;
        width: 100%;
    }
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
        padding: 6px 8px 6px 8px !important;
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
<style>
  #sampleTable4_filter {
    display:none;
  }
  .help-block strong {
            color: #bd2626;
        }

        .help-block {
            color: #bd2626;
        }

        .nav-tabs.nav-justified>li {
            display: inline-block;
            width: 20%;
        }
        .nav-justified{
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .form-tab label{
            padding: 0px 0px !important;
        }
        .input-symbol-percent {
            position: relative;
        }
        .input-symbol-percent input {
            padding-left:15px !important;
        }
        .input-symbol-percent:after {
            position: absolute;
            top: 3px;
            content:"$";
            left: 5px;
            font-size: 19px;
        }
        .pull-right-add {
          left: 60% !important;
        width: 20%;
        position:absolute;
            }
            .dt-button img {
        width: 23px !important;
    }
    .dt-buttons {
        float: right;
        margin-bottom: 10px;
        text-align: right;
        z-index: 11111;
    }
    .panel .panel-body-form {
        padding: 10px!important;
    }
    .buttons-copy {
        display: none;
    }
    div.dataTables_wrapper div.dataTables_filter
    {
      text-align:left;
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
    .btn1 {
        display: inline-block;
        padding: 6px 12px;
        margin-bottom: 0;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.42857143;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
        -ms-touch-action: manipulation;
        touch-action: manipulation;
        cursor: pointer;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        background-image: none;
        border: 1px solid transparent;
        border-radius: 4px;
    }
    .btn-danger {
        color: #fff;
        background-color: #dd4b39 !important;
        border-color: #d73925 !important;
        border-radius: 4px !important;
    }
</style>


    <div class="main">

      <section class="content-header" style=" ">
        <h1>Message In Logsheet</h1>
      </section>
      <!-- MAIN CONTENT -->
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <!-- <div class="panel-heading">
              <h3 class="panel-title">Message In Logsheet</h3>
            </div> -->
            <div class="panel-body">
              <div class="">
              
                <div class="col-md-12">
                  
                  <div class="row">
                     @if ( session()->has('success') )
                    <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                    @endif
                    @if ( session()->has('error') )
                    <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                    @endif  
                  </div>

                  <div class="">
                    <div class="col-md-9" style="position:absolute;z-index:11111;">
                      <div class="table-responsive">
                      <label class="control-label col-md-1"  style="width:50px;margin:0;padding:0">Filter :</label>
                        <div class="col-md-3 cs1">
                          <select name="choice" id="choice" class="form-control">
                            <option value="">All</option>
                            <option value="New" selected="">New</option>
                            <option value="On Hold">On Hold</option>
                            <option value="Under Progress">Under Progress</option>
                            <option value="Done">Done</option>
                          </select>
                        </div>
                        <div class="col-md-4 cs3" style="">

                        <table style="width: auto; margin: 0 auto 0 10px;" cellspacing="0" cellpadding="3" border="0">

                          <tbody>

                            <tr id="filter_global">

                              <td align="center"><input type="text" class="global_filter form-control" id="global_filter" placeholder="All Search"></td>

                            </tr>



                            <tr id="filter_col2" data-column="1" style="display:none">

                              <td align="center"><input type="text" class="column_filter form-control" id="col1_filter" placeholder="Type"><button class="search-btn"><i class="fa fa-search"></i></button></td>

                            </tr>

                            <tr id="filter_col3" data-column="2" style="display:none">

                              <td align="center"><input type="text" class="column_filter form-control" id="col2_filter" placeholder="EE / User Id"><button class="search-btn"><i class="fa fa-search"></i></button></td>

                            </tr>

                            <tr id="filter_col4" data-column="3" style="display:none">

                              <td align="center"><input type="text" class="column_filter form-control" id="col3_filter" placeholder="Employee Name"><button class="search-btn"><i class="fa fa-search"></i></button></td>

                            </tr>

                            <tr id="filter_col5" data-column="4" style="display:none">

                              <td align="center"><input type="text" class="column_filter form-control" id="col4_filter" placeholder="Email Id"><button class="search-btn"><i class="fa fa-search"></i></button></td>

                            </tr>

                            <tr id="filter_col6" data-column="5" style="display:none">

                              <td align="center"><input type="text" class="column_filter form-control" id="col5_filter" placeholder="Tel. Number"><button class="search-btn"><i class="fa fa-search"></i></button></td>

                            </tr>

                          </tbody>

                        </table>
                      </div>
                    </div>  
                  </div>
                  <div class="clearfix"></div>
                  
                </div>
                
                <div class="col-md-12">
                  <div class="table-responsive">
                  	<table class="table table-hover table-bordered" id="sampleTable4">
                    <div class="add-btn" style="z-index:11111;">
                      <a href='{{url('/broker-agent/messagess/create')}}' class="btn btn-primary btn-block add_new_emp">Add New Message</a>
                    </div>
							<thead>
								<tr>
                <th style="text-align:center;">No</th>
									<th style="text-align:center;">Priority</th>
                  <th style="text-align:center;">Date - Day - Time</th>
									<th style="text-align:center;">Message From</th>
									<th style="text-align:center;">Message To</th>
									<th style="text-align:center;">Subject</th>
									<th style="text-align:center;">Status</th>
									<th style="text-align:center;" class="noExport">Action</th>
								</tr>
							</thead>							
							<tbody>
                <?php 
                $i = 1;
                ?>
                  @foreach($messages as $msg) 
                  @if($msg->message_from == 'Admin') 
                  @php
                  $admin = DB::table('users')->where('id',$msg->admin_id)->first();
                  $sender_name = $admin->first_name.' '.$admin->last_name;
                  @endphp
                  @else
                  @php
                  $sender = DB::table('employees')->where('id',$msg->sender_id)->first();
                  if ($sender){
                    $sender_name = $sender->fname.' '.$sender->lname;
                  }else{
                    $sender_name= '';
                  }
                  
                  @endphp  
                  @endif    
                  <tr>
                    <td style="text-align:center;">{{$i}}</td>  
                    <td style="text-align:center;">{{ucfirst($msg->priority)}}</td>
                    <td style="text-align:center;">{{date('m/d/Y',strtotime($msg->date))}} - {{$msg->day}} - {{$msg->time}}</td>    
                   
                    <td><strong>{{$msg->message_from}}</strong>: {{$sender_name}} </td> 
                   
                    <td><strong>{{ucfirst($msg->message_to)}}</strong>: {{$msg->fname}} {{$msg->lname}}</td> 
                    
                    <td>{{ucfirst($msg->subject)}}</td>   
                    <td style="text-align:center;">@if($msg->status == 'New')<span style="padding:0 10px;margin:0;" class="btn btn-info"> @elseif($msg->status == 'Under Process') <span style="padding:0 10px;margin:0;" class="btn btn-warning"> @elseif($msg->status == 'On Hold') <span style="padding:0 10px;margin:0;" class="btn1 btn-danger"> @else <span style="padding:0 10px;margin:0;" class="btn btn-success"> @endif {{$msg->status}}</span></td>  
                    <td style="text-align:center;">
                    <a class="btn-action btn-view-edit" href="{{route('messagess.edit', $msg->id)}}"><i class="fa fa-edit"></i></a>
                  </td>  
                  </tr>
                  <?php
                    $i++;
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
        dom: 'Bfrtip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1,2,3,4,5,6]
        },
        {
            "searchable": false,
            "orderable": false,
            "targets": [0,7]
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

    table.on( 'order.dt search.dt', function () {

    table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {



    cell.innerHTML = i + 1;

    table.cell(cell).invalidate('dom'); 

    } );

    } ).draw();
    var _val = 'New';
    table.columns(6).search(_val).draw();
    $("#choice").on("change",function(){
         var _val = $(this).val();
         table.columns().search('').draw(); 

         if(_val == 'New'){ 
           table.columns(6).search(_val).draw();
         }

         else{
           table.columns(6).search(_val).draw();  
         }
       }) ;
       $('input.global_filter').on( 'keyup click', function () {

        filterGlobal();

        } );
      });

      function filterGlobal () {

$('#sampleTable4').DataTable().search(

  $('#global_filter').val(),
  ).draw();

}
    </script> 
@endsection()