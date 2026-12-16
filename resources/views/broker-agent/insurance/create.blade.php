@extends('broker-agent.brokerlayouts.app')
@section('main-content')

<!-- MAIN -->
<style type="text/css">
   .has-error .form-control {
      border-color: #fb3b37;
   }

   #wholesaler-container{
      padding:0;
   }

   #state-container{
      padding-right:0;
   }

   .has-error .help-block {
      color: #fb3b37;
   }

   .error {
      color: #fb3b37;
   }

   .select2-container {
      width: 100% !important;
   }

   .Req_S {
      color: red;
   }
</style>
<style>
   .form-control:active,
   .form-control:focus,
   .form-control:focus:active {
      background-color: rgb(255, 250, 205) !important;
   }



   .col-md-offset-3 {

      margin-left: 27% !important;

   }

   .tab-pane {
      padding: 15px 15px 10px 15px;
   }

   .error {

      color: #fb3b37 !important;

      font-weight: 700 !important;

      text-align: left !important;

   }

   .error.form-control {

      border-color: #fb3b37;

   }

   .form-tab label {

      font-size: 13.5px;

   }

   input[type=checkbox] {

      height: 15px;

      width: 15px;

   }

   .checkbox-inline,
   .radio-inline {

      margin-right: 20px !important;

   }

   .Req_S {

      color: red;

   }

   #saveInsurance label.col-md-3 {

      width: 27%;

   }

   .Green {

      background-color: #00ff2a;

   }

   .White {

      background-color: white;

   }

   .Red {

      background-color: #ff0000;

   }

   .Cream {

      background-color: #fef99b;

   }

   .LYellow {

      background-color: #ffff00;

   }

   .LOrange {

      background-color: #ffc600;

   }

   .Yellow {

      background-color: #c6ff00;

   }

   .Orange {

      background-color: #fd9800;

   }

   .Aqua {

      background-color: #00ffff;

   }

   .Through {
      background-color: #e6b6ff;
   }

   /* ==== */

   .btn_new_save,
   .btn_new_cancel {
      margin: 0 10px !important;
   }

   .button-box {
      display: flex;
      align-items: center;
   }

   .role-box {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      row-gap: 5px;
   }

   .role-box label {
      white-space: nowrap;
   }

   .role-box .radio-box:not(:last-child) {
      margin-right: 10px;
   }

   .row.city-box {
      display: flex;
   }

   .row.city-box .col-md-11 .col-md-4:nth-child(1) {
      padding-left: 0;
   }

   .row.city-box .col-md-11 .col-md-4:nth-child(3) {
      padding-right: 0;
   }

   .form-tab.f-box .col-md-11 ul {
      list-style: none;
      padding-left: 0;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 0;
   }

   .form-tab.f-box .col-md-11 ul li:not(:last-child) {
      margin-right: 15px;
   }

   @media (max-width:991px) {
      #saveInsurance label.col-md-3 {
         width: 100%;
         text-align: left;
      }

      #saveInsurance .col-md-7 .row {
         display: flex;
         /* align-items: center; */
      }

      #saveInsurance .col-md-7 .row .col-md-8 {
         padding-left: 0;
         width: 100%;
      }

      .f-box {
         display: flex !important;
      }

      .f-box .col-md-3 {
         width: auto !important;
         margin-right: 10px;
         white-space: nowrap;
      }

      .col-md-7 .col-md-11 {
         width: 97%;
         padding-left: 0;
      }

      .row.city-box .col-md-11 .col-md-4 {
         padding: 0;
      }

      .row.city-box .col-md-11 .col-md-4:not(:last-child) {
         margin-bottom: 10px;
      }

      .f-box .col-md-7 {
         width: 100%;
      }

      .col-md-1 {
         width: auto !important;
      }
   }

   @media (max-width: 479px) {
      .form-horizontal .form-group {
         margin-right: 0px;
         margin-left: 0px;
      }

      .f-box {
         flex-wrap: wrap;
      }

      .form-tab label {
         padding: 5px;
         padding-left: 0;
      }

      .role-box label {
         white-space: wrap;
      }

      .col-md-7 .col-md-11 {
         width: 94%;
      }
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
        margin-right:210px;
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
   .select2-container--default.select2-container--focus .select2-selection--multiple {
      border: 2px solid #29abe2 !important;
      outline: 0;
   }
   .select2-container--default .select2-selection--multiple {
      background-color: white;
      border: 2px solid #29abe2 !important;
      border-radius: 0;
      cursor: text;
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


<div class="main">



   <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('/broker-agent/agentcompany')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">New Insurance Company</h3>
            </div>
        </div>
    </section>

   <div class="main-content">

      <div class="container-fluid">

         <div class="panel">

            <div class="panel-body">

               <div class="">

                  <form role="form" method="post" id="saveInsurance" class="form-horizontal" name="content" action="{{route('agentcompany.store')}}" enctype="multipart/form-data">

                     <!-- {{csrf_field()}} -->

                     @csrf

                     <div class="form-group">

                        <input type="hidden" class="form-control" name="random" value="{{time().'-'.rand(9999,1000)}}">

                        <div class="tab-pane active" id="1">

                           <div class="form-tab {{ $errors->has('agent_id') ? ' has-error' : '' }} f-box">

                              <label class="col-md-3">Role : <span class="star-required">&nbsp;&nbsp;</span></label>

                              <!--<div class="col-md-7">

                                 <div class="role-box" style="margin-left:2px;">

                                    <div class="radio-box">

                                       <label class="fancy-radio">

                                          <input name="type" value="Insurance Company" checked name="type" type="radio">

                                          <span><i></i>Insurance Company</span>

                                       </label>

                                    </div>

                                    <div class="radio-box">
                                       <label class="fancy-radio">
                                          <input name="type" value="Insurance Company Wholesaler" name="type" type="radio">
                                          <span><i></i>Insurance Company Wholesaler(Aggregator)</span>
                                       </label>
                                    </div>
                                    <div class="radio-box">
                                       <label class="fancy-radio">
                                          <input name="type" value="Insurance Company Broker" name="type" type="radio">
                                          <span><i></i>Insurance Company Broker</span>
                                       </label>
                                    </div>
                                 </div>
                              </div>--><div class="col-lg-7 col-md-8">
                                 <div class="row">
                                    <div class="col-md-11 col-xs-12">
                                       <select id="rolenameid" name="type" class="form-control  bfh-states1">
                                             <option value="">Select</option>
                                             <option value="Insurance Company">Insurance Company</option>
                                             <option value="Insurance Company Wholesaler">Insurance Company Wholesaler(Aggregator)</option>
                                             <option value="Insurance Company Broker">Insurance Company Broker</option>
                                       </select>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-tab f-box">
                              <label class="col-md-3">Type :</label>
                              <div class="col-md-7">
                                 <div class="row">
                                    <div class="col-md-11">
                                       <ul>
                                          <li>
                                             <input type="checkbox" id="typecommercial" name="typecommercial" value="commercial" checked>
                                             <label for="vehicle1">Commercial</label>
                                          </li>
                                          <li>
                                             <input type="checkbox" id="typepersonal" name="typepersonal" value="personal">
                                             <label for="vehicle2">Personal</label>
                                          </li>
                                       </ul>
                                    </div>
                                 </div>
                              </div>
                           </div>

                           <script type="">
                              

                              $(document).ready(function() { 
                              $('#sub_type_of_insurance_company_healthlife').show();
                                          $('#sub_type_of_insurance_company_healthlife').on('change',function() {
                                             if($("select#sub_type_of_insurance_company_healthlife").val()=='Life & Health')
                                             {
                                                 
                                                  $('ul.select2-results__options li').addClass('added-to-multiple-select');
                                                 
                                                $('.LandH added-to-multiple-select').hide();
                                               // $('#select2-sub_type_of_insurance_company_healthlife-result-oq7g-Life Only').hide();
                                             }
                                          });
                                       });
                                       
                                        $(function () {


                                             
                                          $('.business_through').hide();

                                          $('#type_of_insurance_company').on('change',function() {

                                             var type = $(this).val();
                                       
                                             var data = $("input[name='type']:checked").val();
                                             
                                             if(type == 'Life-Health')

                                             {
                                                $(document).ready(function() {                                 
                                                   var spanElement = $("select#sub_type_of_insurance_company_healthlife").next(".select2");                               
                                                   spanElement.addClass("sub_type_of_insurance_company_healthlife");
                                                   });


                                             $("#sub_type_of_insurance_company_healthlife").select2({
                                                 placeholder: "Type of Insurance Company",
                                                 tags: true
                                             }); 

                                              $("#sub_type_of_insurance_company_property").hide();
                                              $("#sub_type_of_insurance_company_Bond").hide();
                                              $("#sub_type_of_insurance_company_Annuity").hide();
                                              $("#sub_type_of_insurance_company_all").hide();

                                              $(".sub_type_of_insurance_company_property").hide();
                                              $(".sub_type_of_insurance_company_Bond").hide();
                                              $(".sub_type_of_insurance_company_Annuity").hide();
                                              $(".sub_type_of_insurance_company_all").hide();
                                             
                                                                                             
                                                $('#sub_type_of_insurance_company_healthlife').show();

                                                $('#sub_type_of_insurance_company_property-error').remove();

                                                $('#sub_type_of_insurance_company_healthlife').attr('required','required');

                                                $('#sub_type_of_insurance_company_property').hide();
                                                $('.sub_type_of_insurance_company_property').hide();

                                                $('#sub_type_of_insurance_company_property').removeAttr('required');

                                                $('#sub_type_of_insurance_company_property').removeClass('error');

                                                $('#sub_type_of_insurance_company_Bond').hide();
                                                $('.sub_type_of_insurance_company_Bond').hide();
                                              

                                                $('#sub_type_of_insurance_company_Bond').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Bond').removeClass('error');

                                                $('#sub_type_of_insurance_company_Annuity').hide();
                                                $('.sub_type_of_insurance_company_Annuity').hide()

                                                $('#sub_type_of_insurance_company_Annuity').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Annuity').removeClass('error');

                                             }else if(type == 'Bond')
                                             {
                                             
                                                $(document).ready(function() {
                                                var spanElement1 = $("select#sub_type_of_insurance_company_Bond").next(".select2");                                         
                                             spanElement1.addClass("sub_type_of_insurance_company_Bond");
                                             console.log(spanElement1);
                                          });
                                                $('#sub_type_of_insurance_company_healthlife').hide();   
                                                $('.sub_type_of_insurance_company_healthlife').hide();                                             
                                              
                                                $('#sub_type_of_insurance_company_healthlife').removeAttr('required');

                                                $('#sub_type_of_insurance_company_healthlife').removeClass('error');


                                                $('#sub_type_of_insurance_company_property').hide();
                                                $('.sub_type_of_insurance_company_property').hide();
                                                $('#sub_type_of_insurance_company_property').removeAttr('required');

                                                $('#sub_type_of_insurance_company_property').removeClass('error');


                                                 $('#sub_type_of_insurance_company_Bond').show();

                                                  $('#sub_type_of_insurance_company_Bond').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Bond-error').remove();

                                                $('#sub_type_of_insurance_company_Annuity').hide();
                                                $('.sub_type_of_insurance_company_Annuity').hide();

                                                $('#sub_type_of_insurance_company_Annuity').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Annuity').removeClass('error');



                                              

                                                $("#sub_type_of_insurance_company_Bond").select2({
                                                    placeholder: "Type of Insurance Company",
                                                    tags: true,
                                                    
                                                });

                                               $("#sub_type_of_insurance_company_property").hide();
                                              $("#sub_type_of_insurance_company_healthlife").hide();
                                              $("#sub_type_of_insurance_company_Annuity").hide();
                                              $("#sub_type_of_insurance_company_all").hide();

                                              $(".sub_type_of_insurance_company_property").hide();
                                              $(".sub_type_of_insurance_company_healthlife").hide();
                                              $(".sub_type_of_insurance_company_Annuity").hide();
                                              $(".sub_type_of_insurance_company_all").hide();


                                             }
                                             else if(type == 'Annuity')
                                             {
                                                $(document).ready(function() {
                                                var spanElement2 = $("select#sub_type_of_insurance_company_Annuity").next(".select2");                                   
                                                spanElement2.addClass("sub_type_of_insurance_company_Annuity");
                                             });
                                                $('#sub_type_of_insurance_company_healthlife').hide();
                                                $('.sub_type_of_insurance_company_healthlife').hide();
                                               
                                                $('#sub_type_of_insurance_company_healthlife').removeAttr('required');

                                                $('#sub_type_of_insurance_company_healthlife').removeClass('error');


                                                $('#sub_type_of_insurance_company_property').hide();
                                                $('.sub_type_of_insurance_company_property').hide();

                                                $('#sub_type_of_insurance_company_property').removeAttr('required');

                                                $('#sub_type_of_insurance_company_property').removeClass('error');


                                                $('#sub_type_of_insurance_company_Bond').hide();
                                                $('.sub_type_of_insurance_company_Bond').hide();
                                              
                                                $('#sub_type_of_insurance_company_Bond').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Bond').removeClass('error');


                                                 $('#sub_type_of_insurance_company_Annuity').show();
                                                

                                                 $('#sub_type_of_insurance_company_Annuity').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Annuity-error').remove();

                                               

                                                $("#sub_type_of_insurance_company_Annuity").select2({
                                                    placeholder: "Type of Insurance Company",
                                                    tags: true
                                                });

                                               $("#sub_type_of_insurance_company_property").hide();
                                               $("#sub_type_of_insurance_company_healthlife").hide();
                                               $("#sub_type_of_insurance_company_Bond").hide();
                                               $("#sub_type_of_insurance_company_all").hide();

                                               $(".sub_type_of_insurance_company_property").hide();
                                               $(".sub_type_of_insurance_company_healthlife").hide();
                                               $(".sub_type_of_insurance_company_Bond").hide();
                                               $(".sub_type_of_insurance_company_all").hide();


                                             }else if(type =='Property-Casualty')
                                             {
                                             
                                                $(document).ready(function() {
                                                var spanElement3 = $("select#sub_type_of_insurance_company_property").next(".select2");                       
                                                 spanElement3.addClass("sub_type_of_insurance_company_property");
                                                });
                                                $("#sub_type_of_insurance_company_property").select2({
                                                    placeholder: "Type of Insurance Company",
                                                    tags: true
                                                });

                                                $('#sub_type_of_insurance_company_healthlife').hide();
                                                $('.sub_type_of_insurance_company_healthlife').hide();

                                                $('#sub_type_of_insurance_company_healthlife-error').remove();

                                                $('#sub_type_of_insurance_company_healthlife').removeClass('error');

                                                $('#sub_type_of_insurance_company_healthlife').removeAttr('required');

                                                $('#sub_type_of_insurance_company_property').show();

                                                $('#sub_type_of_insurance_company_property').attr('required','required');

                                                $('#sub_type_of_insurance_company_Bond').hide();
                                                $('.sub_type_of_insurance_company_Bond').hide();
                                               

                                                $('#sub_type_of_insurance_company_Bond').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Bond').removeClass('error');

                                                $('#sub_type_of_insurance_company_Annuity').hide();
                                                $('.sub_type_of_insurance_company_Annuity').hide();
                                             
                                               
                                                $('#sub_type_of_insurance_company_Annuity').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Annuity').removeClass('error');


                                             
                                                 

                                               $("#sub_type_of_insurance_company_Annuity").hide();
                                               $("#sub_type_of_insurance_company_healthlife").hide();
                                               $("#sub_type_of_insurance_company_Bond").hide();
                                               $("#sub_type_of_insurance_company_all").hide();   
                                               
                                               $(".sub_type_of_insurance_company_Annuity").hide();
                                               $(".sub_type_of_insurance_company_healthlife").hide();
                                               $(".sub_type_of_insurance_company_Bond").hide();
                                               $(".sub_type_of_insurance_company_all").hide();   

                                             } else if(type =='Life-Health,Property-Casualty')
                                             {
                                                

                                                $(document).ready(function() {
                                                var spanElement4 = $("select#sub_type_of_insurance_company_all").next(".select2");
                                                spanElement4.addClass("sub_type_of_insurance_company_all");
                                                });
                                                //alert('4');
                                                 $('#sub_type_of_insurance_company_healthlifeproperty').show();

                                                $('#sub_type_of_insurance_company_healthlifeproperty').attr('required','required');

                                                $("#sub_type_of_insurance_company_healthlifeproperty").select2({
                                                    placeholder: "Type of Insurance Company",
                                                    tags: true
                                                });

                                                $("#sub_type_of_insurance_company_Annuity").hide();
                                               
                                               $("#sub_type_of_insurance_company_healthlife").hide();
                                               
                                               $("#sub_type_of_insurance_company_Bond").hide();
                                               
                                               $("#sub_type_of_insurance_company_property").hide();  

                                               $(".sub_type_of_insurance_company_Annuity").hide();
                                               
                                               $(".sub_type_of_insurance_company_healthlife").hide();
                                               
                                               $(".sub_type_of_insurance_company_Bond").hide();
                                               
                                               $(".sub_type_of_insurance_company_property").hide();  
                                            


                                               $("#sub_type_of_insurance_company_Annuity").select2("val", "");
                                               $("#sub_type_of_insurance_company_healthlife").select2("val", "");
                                               $("#sub_type_of_insurance_company_Bond").select2("val", "");
                                               $("#sub_type_of_insurance_company_property").select2("val", "");

                                                $('#sub_type_of_insurance_company_healthlife').hide();
                                                $('.sub_type_of_insurance_company_healthlife').hide();

                                                $('#sub_type_of_insurance_company_healthlife-error').remove();

                                                $('#sub_type_of_insurance_company_healthlife').removeClass('error');

                                                $('#sub_type_of_insurance_company_healthlife').removeAttr('required');


                                                $('#sub_type_of_insurance_company_property').hide();
                                                $('.sub_type_of_insurance_company_property').hide();

                                                $('#sub_type_of_insurance_company_property').removeAttr('required');

                                                $('#sub_type_of_insurance_company_property').removeClass('error');


                                                $('#sub_type_of_insurance_company_Bond').hide();
                                                $('.sub_type_of_insurance_company_Bond').hide();
                                                

                                                $('#sub_type_of_insurance_company_Bond').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Bond').removeClass('error');

                                                $('#sub_type_of_insurance_company_Annuity').hide();
                                                $('.sub_type_of_insurance_company_Annuity').hide();
                                              

                                                $('#sub_type_of_insurance_company_Annuity').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Annuity').removeClass('error');
                                               
                                             }else if(type =='Life-Health,Property-Casualty,Annuity')
                                             {
                                                

                                                $(document).ready(function() {
                                                var spanElement4 = $("select#sub_type_of_insurance_company_all").next(".select2");
                                                spanElement4.addClass("sub_type_of_insurance_company_all");
                                                });
                                                //alert('4');
                                                 $('#sub_type_of_insurance_company_healthlifeproperty').hide();

                                                $('#sub_type_of_insurance_company_healthlifeproperty').removeClass('required','required');


                                                $("#sub_type_of_insurance_company_Annuity").hide();
                                               
                                               $("#sub_type_of_insurance_company_healthlife").hide();
                                               
                                               $("#sub_type_of_insurance_company_Bond").hide();
                                               
                                               $("#sub_type_of_insurance_company_property").hide();  

                                               $(".sub_type_of_insurance_company_Annuity").hide();
                                               
                                               $(".sub_type_of_insurance_company_healthlife").hide();
                                               
                                               $(".sub_type_of_insurance_company_Bond").hide();
                                               
                                               $(".sub_type_of_insurance_company_property").hide();  
                                            


                                               $("#sub_type_of_insurance_company_Annuity").select2("val", "");
                                               $("#sub_type_of_insurance_company_healthlife").select2("val", "");
                                               $("#sub_type_of_insurance_company_Bond").select2("val", "");
                                               $("#sub_type_of_insurance_company_property").select2("val", "");

                                                $('#sub_type_of_insurance_company_healthlife').hide();
                                                $('.sub_type_of_insurance_company_healthlife').hide();

                                                $('#sub_type_of_insurance_company_healthlife-error').remove();

                                                $('#sub_type_of_insurance_company_healthlife').removeClass('error');

                                                $('#sub_type_of_insurance_company_healthlife').removeAttr('required');


                                                $('#sub_type_of_insurance_company_property').hide();
                                                $('.sub_type_of_insurance_company_property').hide();

                                                $('#sub_type_of_insurance_company_property').removeAttr('required');

                                                $('#sub_type_of_insurance_company_property').removeClass('error');


                                                $('#sub_type_of_insurance_company_Bond').hide();
                                                $('.sub_type_of_insurance_company_Bond').hide();
                                                

                                                $('#sub_type_of_insurance_company_Bond').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Bond').removeClass('error');

                                                $('#sub_type_of_insurance_company_Annuity').hide();
                                                $('.sub_type_of_insurance_company_Annuity').hide();
                                              

                                                $('#sub_type_of_insurance_company_Annuity').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Annuity').removeClass('error');
                                               
                                             }else 
                                             {
                                                

                                                $(document).ready(function() {
                                                var spanElement4 = $("select#sub_type_of_insurance_company_all").next(".select2");
                                                spanElement4.addClass("sub_type_of_insurance_company_all");
                                                });
                                                //alert('4');

                                                 $('#sub_type_of_insurance_company_all').show();

                                                $('#sub_type_of_insurance_company_all').attr('required','required');

                                                $("#sub_type_of_insurance_company_all").select2({
                                                    placeholder: "Type of Insurance Company",
                                                    tags: true
                                                });

                                                
                                                $('#sub_type_of_insurance_company_healthlifeproperty').hide();

                                                $('#sub_type_of_insurance_company_healthlifeproperty').removeClass('required','required');


                                                $("#sub_type_of_insurance_company_Annuity").hide();
                                               
                                               $("#sub_type_of_insurance_company_healthlife").hide();
                                               
                                               $("#sub_type_of_insurance_company_Bond").hide();
                                               
                                               $("#sub_type_of_insurance_company_property").hide();  

                                               $(".sub_type_of_insurance_company_Annuity").hide();
                                               
                                               $(".sub_type_of_insurance_company_healthlife").hide();
                                               
                                               $(".sub_type_of_insurance_company_Bond").hide();
                                               
                                               $(".sub_type_of_insurance_company_property").hide();  

                                               $('.sub_type_of_insurance_company_healthlifeproperty').hide();
                                            


                                               $("#sub_type_of_insurance_company_Annuity").select2("val", "");
                                               $("#sub_type_of_insurance_company_healthlife").select2("val", "");
                                               $("#sub_type_of_insurance_company_Bond").select2("val", "");
                                               $("#sub_type_of_insurance_company_property").select2("val", "");
                                               $('#sub_type_of_insurance_company_healthlifeproperty').select2("val", "");

                                                $('#sub_type_of_insurance_company_healthlife').hide();
                                                $('.sub_type_of_insurance_company_healthlife').hide();

                                                $('#sub_type_of_insurance_company_healthlife-error').remove();

                                                $('#sub_type_of_insurance_company_healthlife').removeClass('error');

                                                $('#sub_type_of_insurance_company_healthlife').removeAttr('required');

                                                $('#sub_type_of_insurance_company_healthlifeproperty').hide();
                                                $('.sub_type_of_insurance_company_healthlifeproperty').hide();

                                                $('#sub_type_of_insurance_company_healthlifeproperty-error').remove();

                                                $('#sub_type_of_insurance_company_healthlifeproperty').removeClass('error');

                                                $('#sub_type_of_insurance_company_healthlifeproperty').removeAttr('required');


                                                $('#sub_type_of_insurance_company_property').hide();
                                                $('.sub_type_of_insurance_company_property').hide();

                                                $('#sub_type_of_insurance_company_property').removeAttr('required');

                                                $('#sub_type_of_insurance_company_property').removeClass('error');


                                                $('#sub_type_of_insurance_company_Bond').hide();
                                                $('.sub_type_of_insurance_company_Bond').hide();
                                                

                                                $('#sub_type_of_insurance_company_Bond').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Bond').removeClass('error');

                                                $('#sub_type_of_insurance_company_Annuity').hide();
                                                $('.sub_type_of_insurance_company_Annuity').hide();
                                              

                                                $('#sub_type_of_insurance_company_Annuity').removeAttr('required');

                                                $('#sub_type_of_insurance_company_Annuity').removeClass('error');
                                               
                                             }

                                          });

                                            $('#rolenameid').change(function () {

                                             var status = this.value;
                                             var data = status;

                                                $('.changecompanyname').html(data);

                                                if(data == "Insurance Company"){

                                                   //set dropdown for type of insurance company

                                                   var opt_html = '<option value="">Select</option><option value="Life-Health">Life & Health</option>';

                                                   opt_html += '<option value="Property-Casualty">Property & Casualty</option>';

                                                   opt_html += '<option value="Annuity">Annuity</option>';

                                                   opt_html += '<option value="Bond">Bond</option>';

                                                   // var opt_html = '<option selected="selected" value="Captive">Captive</option>';

                                                   // opt_html += '<option value="Non-Captive">Non Captive</option>';

                                                   $("#type_of_insurance_company")

                                                   .empty()

                                                   .append(opt_html);

                                                   $('.business_through').hide();

                                                   // $('.sub_type_of_insurance_company').show();

                                                }

                                                if(data == "Insurance Company Wholesaler" || data == 'Insurance Company Broker'){

                                                   //set dropdown for type of insurance company Wholesaler / Broker

                                                   var opt_html = '<option value="">Select</option><option value="Life-Health">Life & Health</option>';

                                                   opt_html += '<option value="Property-Casualty">Property & Casualty</option>';

                                                   opt_html += '<option value="Annuity">Annuity</option>';

                                                   opt_html += '<option value="Bond">Bond</option>';

                                                   // var opt_html = '<option selected="selected" value="General-Only">General Only</option>';

                                                   // opt_html += '<option value="Exclusive-Only">Exclusive Only</option>';

                                                   // opt_html += '<option value="General-Exclusive">General & Exclusive</option>';

                                                   $("#type_of_insurance_company")

                                                   .empty()

                                                   .append(opt_html);

                                                   if(data == "Insurance Company Wholesaler")

                                                   {

                                                      $('#business_through').val("Wholesaler Only");

                                                   }

                                                   else

                                                   {

                                                      $('#business_through').val("Broker");

                                                   }

                                                   $('.business_through').show();

                                                }

                                            });

                                        });

                                        // add custom class on select span tag
                                          $(document).ready(function() {                                 
                                             var spanElement = $("select#sub_type_of_insurance_company_healthlife").next(".select2");                               
                                             spanElement.addClass("sub_type_of_insurance_company_healthlife");

                                          });

                                          
                                       </script>



                           <div class="form-tab {{ $errors->has('type_of_insurance_company') ? ' has-error' : '' }}">

                              <label class="col-md-3">Type of <span class="changecompanyname">Insurance Company</span>:</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-11">

                                       <select name="type_of_insurance_company[]" multiple id="type_of_insurance_company" class="form-control fsc-input select2" required>

                                          <option value=''>Select</option>

                                          <option value='Life-Health'>Life & Health</option>

                                          <option value='Property-Casualty'>Property & Casualty</option>

                                          <option value='Annuity'>Annuity</option>

                                          <option value='Bond'>Bond</option>

                                       </select>

                                       @if ($errors->has('type_of_insurance_company'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('type_of_insurance_company') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                 </div>

                              </div>

                           </div>


                           <div class="form-tab  sub_type_of_insurance_company {{ $errors->has('sub_type_of_insurance_company') ? ' has-error' : '' }}">

                              <label class="col-md-3">Sub Type of <span class="changecompanyname">Insurance Company</span>:</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-11">

                                    <select name="sub_type_of_insurance_company_property" multiple id="sub_type_of_insurance_company_healthlife" class="form-control sub_type_of_insurance_company_healthlife" style="display:none;">

                                          <option value=''>Select</option>

                                          <option value='Health Only' class="H">Health Only (H)</option>

                                          <option value='Life Only' class="L">Life Only (L)</option>

                                          <option value='Life & Health' class="LandH">Life & Health (L / H)</option>

                                       </select> 

                                       <select name="sub_type_of_insurance_company_property" multiple id="sub_type_of_insurance_company_property" class="form-control sub_type_of_insurance_company_property" style="display:none;">

                                          <option value=''>Select</option>
                                          <option value='Commercial Line' class="Commercial">Commercial Line (CL)</option>
                                          <option value='Personal Line' class="Personal">Personal Line (PL)</option>
                                          <option value='Commercial & Personal' class="Commercialpersonal">Commercial & Personal (CL / PL)</option>

                                       </select>

                                       <select name="sub_type_of_insurance_company_property" multiple id="sub_type_of_insurance_company_Bond" class="form-control sub_type_of_insurance_company_Bond" style="display:none;">

                                          <option value=''>Select</option>
                                          <option value='Bond Commercial Line'>Bond Commercial Line (BCL)</option>
                                          <option value='Bond Personal Line'>Bond Personal Line (BPL)</option>
                                          <option value='Bond Commercial & Persona'>Bond Commercial & Personal (BCL / BPL)</option>

                                       </select>

                                       <select name="sub_type_of_insurance_company_property" multiple id="sub_type_of_insurance_company_Annuity" class="form-control " style="display:none;">
                                          <option value=''>Select</option>
                                          <option value='An'>An</option>

                                       </select>

                                       <select name="sub_type_of_insurance_company_property" multiple id="sub_type_of_insurance_company_healthlifeproperty" class="form-control " style="display:none;">

                                          <option value=''>Select</option>

                                          <option value='Health Only' class="H">Health Only (H)</option>

                                          <option value='Life Only' class="L">Life Only (L)</option>

                                          <option value='Life & Health' class="LandH">Life & Health (L / H)</option>

                                    

                                          <option value='Commercial Line' class="Commercial">Commercial Line (CL)</option>
                                          <option value='Personal Line' class="Personal">Personal Line (PL)</option>
                                          <option value='Commercial & Personal' class="Commercialpersonal">Commercial & Personal (CL / PL)</option>

                                       </select>

                                       <select name="sub_type_of_insurance_company_property_all[]" multiple id="sub_type_of_insurance_company_all" class="form-control" style="display:none;">
                                          <option value=''>Select</option>
                                          <option value='Commercial Line' class="p">Commercial Line (CL)</option>
                                          <option value='Personal Line' class="P">Personal Line (PL)</option>
                                          <option value='Commercial & Personal' class="candp">Commercial & Personal (CL / PL)</option>
                                          <option value='Health Only'>Health Only (H)</option>
                                          <option value='Life Only'>Life Only (L)</option>
                                          <option value='Life & Health'>Life & Health (L / H)</option>
                                          <option value='Bond Commercial Line'>Bond Commercial Line (BCL)</option>
                                          <option value='Bond Personal Line'>Bond Personal Line (BPL)</option>
                                          <option value='Bond Commercial & Personal'>Bond Commercial & Personal (BCL / BPL)</option>
                                          <option value='An'>An</option>
                                       </select>
                                       @if ($errors->has('sub_type_of_insurance_company'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('sub_type_of_insurance_company') }}</strong>
                                       </span>
                                       @endif
                                    </div>
                                 </div>
                              </div>
                           </div>

                           <div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}">
                              <label class="col-md-3"><span class="changecompanyname">Insurance Company</span> Name :</label>
                              <div class="col-md-7">
                                 <div class="row">
                                    <div class="col-md-11">
                                       <input type="text" class="form-control" name="company_name" placeholder="">
                                       @if ($errors->has('company_name'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('company_name') }}</strong>
                                       </span>
                                       @endif

                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                 </div>
                              </div>


                           </div>



                           <div class="form-tab {{ $errors->has('address') ? ' has-error' : '' }}">

                              <label class="col-md-3">Address 1 :

                              </label>

                              <div class="col-md-7">
                                 <div class="row">
                                    <div class="col-md-11">
                                       <input type="text" class="form-control" name="address" placeholder="Address" value="{{ $errors->first('address') }}">
                                       <!--<textarea class="form-control" rows="1" name="address" placeholder="Address"></textarea>-->

                                       @if ($errors->has('address'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('address') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                 </div>
                              </div>
                           </div>



                           <div class="form-tab {{ $errors->has('address2') ? ' has-error' : '' }}">

                              <label class="col-md-3">Address 2 :

                              </label>

                              <div class="col-md-7">
                                 <div class="row">
                                    <div class="col-md-11">
                                       <input type="text" class="form-control" name="address2" placeholder="Address 2" value="{{ $errors->first('address2') }}">
                                       <!--<textarea class="form-control" rows="1" name="address2" placeholder="Address"></textarea>-->

                                       @if ($errors->has('address2'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('address2') }}</strong>

                                       </span>

                                       @endif

                                    </div>
                                    <div class="col-md-1" style="padding:0px;"></div>
                                 </div>
                              </div>

                           </div>

                           <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">

                              <label class="col-md-3">Country :</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-11">

                                       <select name="country" id="countries_states1" data-country="USA" class="form-control bfh-countries countryId" placeholder="State">



                                       </select>

                                       @if ($errors->has('country'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('country') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                    <!-- <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->

                                 </div>

                              </div>

                           </div>



                           <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">

                              <label class="col-md-3">City / State / Zip :

                              </label>

                              <div class="col-md-7">

                                 <div class="row city-box">
                                    <div class="col-md-11">

                                       <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">

                                          <input type="text" name="city" id="city" class="form-control" placeholder="City">

                                          @if ($errors->has('city'))

                                          <span class="help-block">

                                             <strong>{{ $errors->first('city') }}</strong>

                                          </span>

                                          @endif

                                       </div>

                                       <div class="col-md-4">
                                          <?php
                                          $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                          ?>
                                          <select id="stateold" name="state" class="form-control  bfh-states1" data-country="countries_states1" data-state="">
                                             <option value="">Select</option>
                                             @foreach($allstate as $allstlist)
                                             <option value="{{$allstlist->code}}">{{$allstlist->code}}</option>
                                             @endforeach
                                          </select>

                                          <select id="state" name="state" class="form-control bfh-stateshello" data-country="countries_states1" placeholder="State" style="display:none;">

                                          </select>

                                          @if ($errors->has('state'))

                                          <span class="help-block">

                                             <strong>{{ $errors->first('state') }}</strong>

                                          </span>

                                          @endif

                                       </div>

                                       <div class="col-md-4 {{ $errors->has('zip') ? ' has-error' : '' }}">

                                          <input type="text" id="zip" name='zip' class="form-control" placeholder="Zip">

                                          @if ($errors->has('zip'))

                                          <span class="help-block">

                                             <strong>{{ $errors->first('zip') }}</strong>

                                          </span>

                                          @endif

                                       </div>
                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                 </div>

                              </div>


                           </div>







                           <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">

                              <label class="col-md-3">Telephone 1 :</label>

                              <div class="col-md-7">

                                 <div class="row  city-box">
                                    <div class="col-md-11">

                                       <div class="col-md-4">

                                          <input type="tel" class="form-control fsc-input telephone1" id="telephone1" name="telephone1" maxlength="15" onkeypress="return isNumberKey(event)">

                                          @if ($errors->has('telephone1'))

                                          <span class="help-block">

                                             <strong>{{ $errors->first('telephone1') }}</strong>

                                          </span>

                                          @endif

                                          <div class="telError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                       </div>

                                       <div class="col-md-4">

                                          <select name="telephone_type1" id="telephone_type1" class="form-control">

                                             <option value=''>Select</option>

                                             <option value='Mobile'>Mobile</option>

                                             <option value='Home'>Home</option>

                                             <option value='Work'>Work</option>

                                             <option value='Office'>Office</option>

                                             <option value='Other'>Other</option>

                                             <option value='Other'>Contact</option>
                                             <option value='Other'>Cust. Ser. Rep.</option>
                                             <option value='Other'>Inquiry</option>
                                             <option value='Other'>Agent Line</option>
                                             <option value='Other'>Head Office</option>
                                          </select>

                                          @if ($errors->has('telephone_type1'))

                                          <span class="help-block">

                                             <strong>{{ $errors->first('telephone_type1') }}</strong>

                                          </span>

                                          @endif

                                       </div>

                                       <div class="col-md-4">

                                          <input type="text" class="form-control" id="ext1" readOnly maxlength="5" name='ext1' placeholder="Extension">

                                       </div>

                                    </div>
                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                 </div>

                              </div>


                           </div>



                           <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">

                              <label class="col-md-3">Telephone 2 : </label>

                              <div class="col-md-7">

                                 <div class="row city-box">
                                    <div class="col-md-11">

                                       <div class="col-md-4">

                                          <input type="tel" class="form-control fsc-input" id="telephone2" name="telephone2" maxlength="15" onkeypress="return isNumberKey(event)">

                                          @if ($errors->has('telephone2'))

                                          <span class="help-block">

                                             <strong>{{ $errors->first('telephone2') }}</strong>

                                          </span>

                                          @endif

                                       </div>

                                       <div class="col-md-4">

                                          <select name="telephone_type2" id="telephone_type2" class="form-control">

                                             <option value=''>Select</option>

                                             <option value='Mobile'>Mobile</option>

                                             <option value='Home'>Home</option>

                                             <option value='Work'>Work</option>

                                             <option value='Office'>Office</option>

                                             <option value='Other'>Other</option>
                                             <option value='Other'>Contact</option>
                                             <option value='Other'>Cust. Ser. Rep.</option>
                                             <option value='Other'>Inquiry</option>
                                             <option value='Other'>Agent Line</option>
                                             <option value='Other'>Head Office</option>

                                          </select>

                                          @if ($errors->has('telephone_type2'))

                                          <span class="help-block">

                                             <strong>{{ $errors->first('telephone_type2') }}</strong>

                                          </span>

                                          @endif

                                       </div>

                                       <div class="col-md-4">

                                          <input type="text" class="form-control" id="ext2" readOnly name='ext2' placeholder="Extension">

                                       </div>
                                       <div class="col-md-1" style="padding:0px;"><span class="Req_S"></span></div>


                                    </div>
                                 </div>

                              </div>

                           </div>



                           <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }} {{ $errors->has('fax') ? ' has-error' : '' }} ">

                              <label class="col-md-3">Fax : </label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-11">

                                       <input type="text" class="form-control" data-country="countries_states1" name="fax" id="fax" placeholder="Fax">

                                       @if ($errors->has('fax'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('fax') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                 </div>

                              </div>

                           </div>



                           <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">

                              <label class="col-md-3">Email : </label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-11">

                                       <input type="text" class="form-control" id="email" name="email" placeholder="Email">

                                       @if ($errors->has('email'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('email') }}</strong>

                                       </span>

                                       @endif

                                       <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                    </div>

                                 </div>

                              </div>

                           </div>



                           <div class="form-tab {{ $errors->has('website') ? ' has-error' : '' }}">

                              <label class="col-md-3">Website :</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-11">

                                       <input type="text" class="form-control ibacor_fi" data-prefix="https://" id="website" name="website" placeholder="Website">

                                       @if ($errors->has('website'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('website') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                    <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                 </div>

                              </div>

                           </div>



                           <div class="form-tab {{ $errors->has('itype') ? ' has-error' : '' }} White ">

                              <label class="col-md-3">Status :</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-11">

                                       <select name="itype" id="itype" class="form-control" placeholder="Select Type">

                                          <option value="">Select Status</option>

                                          <option value="database" class="White" selected>Database</option>

                                          <option value="To Apply" class="Aqua">To Apply</option>

                                          <option value="Application under process" class="Orange">Application under process</option>

                                          <option value="Submitted" class="LYellow">Submitted</option>

                                          <option value="Waiting for Reply" class="LOrange">Waiting for Reply</option>

                                          <option value="Hold By DMI" class="Cream">Hold By DMI</option>

                                          <option value="Hold by Ins Co" class="Yellow">Hold by Ins Co</option>

                                          <option value="Accepted" class="Green">Appointed</option>

                                          <option value="Denied" class="Red">Denied</option>

                                          <option value="Only Through Wholesaler " class="Through">Only Through Wholesaler </option>


                                       </select>

                                       @if ($errors->has('itype'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('itype') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                 </div>

                              </div>

                           </div>

                           <div class="form-tab" id="method-of-appointment" style="display: none;" {{ $errors->has('itype') ? ' has-error' : '' }} White">

                              <label class="col-lg-4 col-md-3">Method of Appointment :</label>

                              <div class="col-lg-6 col-md-8">

                              <div class="radio-box">
                              <label>
                                 <input type="radio" name="thru" id="direct" checked="checked" value="direct"> Appointment Direct
                              </label>
                           </div>

                           <div class="radio-box">
                              <label>
                                 <input type="radio" name="thru" id="thru" value="thru"> Appointment Thru
                              </label>
                           </div>


                           @if ($errors->has('itype'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('itype') }}</strong>
                              </span>
                           @endif

                              </div>
                           </div> 

                        <div class="form-tab" id="wholesaler" style="display: none;" {{ $errors->has('itype') ? ' has-error' : '' }} White">

                              <label class="col-lg-4 col-md-3">Insurance Company Wholesaler :</label>

                              <div class="col-lg-6 col-md-8">

                              <div class="row">
                                 <div class="col-md-12 col-xs-12">
                                    <?php $datas = DB::table('insurancecompany')->where('type','Insurance Company Wholesaler')->get(); ?>
                                    <div id="wholesaler-container" class="col-md-12 col-xs-12">
                                          <select name="wholesaler" class="form-control">
                                             <option value="">Select Wholesaler</option>
                                             @foreach($datas as $data)
                                             <option value="{{ $data->id }}">{{ $data->company_name }}</option>
                                             @endforeach
                                          </select>
                                       </div> 

                                          <div id="state-container" class="col-md-6 col-xs-12" style="display: none;">
                                             <select id="wholesalerstate" name="statewh" class="form-control bfh-states1">
                                                   <option value="">Select State</option>
                                                   @foreach($allstate as $allstlist)
                                                   <option value="{{ $allstlist->code }}">{{ $allstlist->code }}</option>
                                                   @endforeach
                                             </select>
                                          </div>


                                          <script>
                                             $(document).ready(function () {
                                                // Show the state dropdown when a wholesaler is selected
                                                $('#thru').change(function () {
                                                      if ($(this).val() !== '') {
                                                         // Adjust column sizes and show the state select box
                                                         $('#wholesaler-container').removeClass('col-md-12').addClass('col-md-6');
                                                         $('#state-container').show();
                                                      } else {
                                                         // Reset to default state
                                                         $('#wholesaler-container').removeClass('col-md-6').addClass('col-md-12');
                                                         $('#state-container').hide();
                                                      }
                                                });
                                             });
                                          </script>

                                    @if ($errors->has('itype'))
                                    <span class="help-block">
                                          <strong>{{ $errors->first('itype') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                              </div>
                              </div>

                           <!--<div class="form-tab {{ $errors->has('producer_no') ? ' has-error' : '' }}">

                                          <label class="col-md-3">Producer # :</label>

                                          <div class="col-md-7">

                                             <div class="row">

                                                <div class="col-md-4">

                                                   <input type="text" class="form-control" id="producer_no" name="producer_no"  placeholder="Producer #" >

                                                   @if ($errors->has('producer_no'))

                                                   <span class="help-block">

                                                   <strong>{{ $errors->first('producer_no') }}</strong>

                                                   </span>

                                                   @endif

                                                </div>

                                             </div>

                                          </div>

                                       </div>-->


                           <div class="form-tab {{ $errors->has('business_through') ? ' has-error' : '' }} business_through">

                              <label class="col-md-3">Business Through :</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-4">

                                       <select name="business_through" id="business_through" class="form-control" placeholder="Select Business Through">

                                          <option value="Wholesaler Only">Wholesaler Only</option>

                                          <option value="Broker">Broker</option>

                                          <option value="Wholesaler & Broker">Wholesaler & Broker</option>

                                       </select>

                                       @if ($errors->has('business_through'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('business_through') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                 </div>

                              </div>

                           </div>
                           <div class="form-tab {{ $errors->has('homepagedisplay') ? ' has-error' : '' }} f-box">

                              <label class="col-md-3">Home Page Display :</label>
                              <div class="col-md-7" style="margin-top: 8px;">
                                 <div class="row">
                                    <div class="col-md-4">
                                       <input type="checkbox" name="homepagedisplay" value="1">
                                    </div>
                                 </div>
                              </div>

                           </div>
                           <div class="form-tab {{ $errors->has('insuranceCompanylogo') ? ' has-error' : '' }}">

                              <label class="col-md-3">Insurance Company logo :</label>
                              <div class="col-md-4" style="margin-top: 8px;">
                                 <div class="row">
                                    <div class="col-md-4">
                                       <input type="file" name="insuranceCompanylogo" value="" onchange="loadFile(event)">
                                    </div>
                                 </div>
                              </div>

                           </div>

                           <div class="form-tab {{ $errors->has('insuranceCompanylogo') ? ' has-error' : '' }} insuranceCompanylogo">
                              <label class="col-md-3"></label>
                              <div class="col-md-4" style="margin-top: 8px;">
                                 <div class="row">
                                    <div class="col-md-4">
                                       <div><img src="" id="output" style="height: 50px;"></div>
                                    </div>
                                 </div>
                              </div>
                           </div>


                           <div class="form-tab reason_denied" style="display:none;">

                              <label class="col-md-3">Reason :</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-8">

                                       <input type="text" class="form-control" name="reason_denied" id="reason_denied">

                                    </div>

                                 </div>

                              </div>

                           </div>



                        </div>



                        <div class="tab-pane" id="2">



                           <div class="form-tab">

                              <label class="col-md-3">Name :</label>

                              <div class="col-md-7  {{ $errors->has('fname') ? ' has-error' : '' }}{{ $errors->has('lname') ? ' has-error' : '' }}">

                                 <div class="row">

                                    <div class="col-md-2">



                                       <select name="typename" id="typename" class="form-control">

                                          <option value="mr">Mr.</option>

                                          <option value="mrs">Mrs.</option>

                                          <option value="miss">Miss.</option>

                                       </select>



                                    </div>

                                    <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">

                                       <input type="text" id="fname" name="fname" class="form-control" placeholder="First Name">

                                       @if ($errors->has('fname'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('fname') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                    <div class="col-md-2 ">

                                       <input type="text" id="mname" name="mname" class="form-control" placeholder="M" maxlength="1">



                                    </div>

                                    <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">

                                       <input type="text" id="lname" name="lname" class="form-control" placeholder="Last Name">

                                       @if ($errors->has('lname'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('lname') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                 </div>

                              </div>

                           </div>



                           <div class="form-tab {{ $errors->has('cont_telephone_number1') ? ' has-error' : '' }} {{ $errors->has('cont_telephone_type1') ? ' has-error' : '' }}">

                              <label class="col-md-3">Telephone Number Work :</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-4">

                                       <input type="text" class="form-control" name="cont_telephone_number1" id="cont_telephone_number1" placeholder="Telephone No">

                                       @if ($errors->has('cont_telephone_number1'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('cont_telephone_number1') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                    <div class="col-md-4">

                                       <select name="cont_telephone_type1" id="cont_telephone_type1" class="form-control" placeholder="">

                                          <option value='Mobile'>Mobile</option>

                                          <option value='Home'>Home</option>

                                          <option value='Work'>Work</option>

                                          <option value='Office'>Office</option>

                                          <option value='Other'>Other</option>

                                       </select>

                                       @if ($errors->has('cont_telephone_type1'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('cont_telephone_type1') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                    <div class="col-md-4">

                                       <input type="text" class="form-control" id="cont_telephone_ext1" readOnly name='cont_telephone_ext1' placeholder="Extension">

                                    </div>

                                 </div>

                              </div>

                           </div>



                           <div class="form-tab {{ $errors->has('cont_telephone_number2') ? ' has-error' : '' }} {{ $errors->has('cont_telephone_type2') ? ' has-error' : '' }}">

                              <label class="col-md-3">Telephone Number Cell :</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-4">

                                       <input type="text" class="form-control" name="cont_telephone_number2" id="cont_telephone_number2" placeholder="Telephone No">

                                       @if ($errors->has('cont_telephone_number2'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('cont_telephone_number2') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                    <div class="col-md-4">

                                       <select name="cont_telephone_type2" id="cont_telephone_type2" class="form-control" placeholder="">

                                          <option value='Mobile'>Mobile</option>

                                          <option value='Home'>Home</option>

                                          <option value='Work'>Work</option>

                                          <option value='Office'>Office</option>

                                          <option value='Other'>Other</option>

                                       </select>

                                       @if ($errors->has('cont_telephone_type2'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('cont_telephone_type2') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                    <div class="col-md-4">

                                       <input type="text" class="form-control" id="cont_telephone_ext2" readOnly name='cont_telephone_ext2' placeholder="Extension">

                                    </div>

                                 </div>

                              </div>

                           </div>



                           <div class="form-tab {{ $errors->has('cont_email') ? ' has-error' : '' }}">

                              <label class="col-md-3">Email :</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-11">

                                       <input type="text" class="form-control" id="cont_email" name="cont_email" placeholder="Email">

                                       @if ($errors->has('cont_email'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('cont_email') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                 </div>

                              </div>

                           </div>




                           <div class="form-tab {{ $errors->has('cont_department') ? ' has-error' : '' }}">

                              <label class="col-md-3">Department :</label>

                              <div class="col-md-7">

                                 <div class="row">

                                    <div class="col-md-8">

                                       <input type="text" class="form-control" id="cont_department" name="cont_department" placeholder="Department">

                                       @if ($errors->has('cont_department'))

                                       <span class="help-block">

                                          <strong>{{ $errors->first('cont_department') }}</strong>

                                       </span>

                                       @endif

                                    </div>

                                 </div>

                              </div>

                           </div>




                        </div>



                        <div class="tab-pane" id="3">

                           <div class="panel-group" id="accordion" role="tablist" style="padding: 5px;border: 1px solid #b7b7b7;background: #f7f7f7;" aria-multiselectable="true">



                              <!--<div class="panel panel-default">-->

                              <div class="bs-example" id="bs-example" style="text-align:center;">


                                 <label for="Health"> Health</label><br>

                                 <b style="    margin-right: 20px!important;">Select :&nbsp;&nbsp;&nbsp;</b>

                                 <label for="Commercial" class="checkbox-inline" style="font-weight: 700;">

                                    <input type="checkbox" id="Commercial" name="product_type[]" value="Commercial" class="product_type">&nbsp;&nbsp;&nbsp;Commercial (Business)

                                 </label>

                                 <label for="personal" class="checkbox-inline" style="font-weight: 700;">

                                    <input type="checkbox" id="personal" name="product_type[]" value="Personal" class="product_type">&nbsp;&nbsp;&nbsp;Personal

                                 </label>

                                 <label for="Life" class="checkbox-inline" style="font-weight: 700;">

                                    <input type="checkbox" id="Life" name="product_type[]" value="Life" class="product_type">&nbsp;&nbsp;&nbsp;Life

                                 </label>

                                 <label for="Health" class="checkbox-inline" style="font-weight: 700;">

                                    <input type="checkbox" id="Health" name="product_type[]" value="Health" class="product_type">&nbsp;&nbsp;&nbsp;Health

                                 </label>

                                 <label for="Annuity" class="checkbox-inline" style="font-weight: 700;">

                                    <input type="checkbox" id="Annuity" name="product_type[]" value="Annuity" class="product_type">&nbsp;&nbsp;&nbsp;Annuity

                                 </label>

                              </div>
                           </div><!-- panel-group -->
                        </div>

                        <div class="tab-pane" id="4">
                           <h3>Step 4</h3>
                           <p>This is step 4</p>
                        </div>
                        <div class="clearfix"></div>
                     </div>



                     <!-- <div class="form-tab-button">
                        <label class="col-md-3"></label>
                        <div class="col-md-4" style="margin-top: 8px; padding: 0;">
                           <div class="row">
                              <div class="col-12">
                                 <div class="button-box">
                                    <button type="submit" class="primary1 btn-primary1 btn_new_save" id="primary1" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>

                                    <a href='{{url('/broker-agent/agentcompany')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height: 26px !important;"> Cancel </a>

                                 </div>
                              </div>
                           </div>
                        </div>

                     </div> -->

                  </form>
               </div>


               <div class="modal-footer">

                  <div class="btn-box">
                     <ul>
                        <li><input class="btn_new_save " id="primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                        <li><a class="btn_new_cancel" href='{{url('/broker-agent/agentcompany')}}' style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                     </ul>
                  </div>
               
               </div>

            </div>



         </div>

      </div>

   </div>



</div>

</div>

</div>

<script src="{{URL::asset('public/admincss/js/')}}/jquery.prefix-input.js"></script>



<script>
   $(document).ready(function() {



      $("select#itype").change(function() {



         var selectedCountry = $(this).children("option:selected").val();



         var color = $("option:selected", this).attr("class");

         // alert(color);

         $("#itype").attr("class", "form-control " + color);

         //   $("#itype").blur(); 

      });



   });
</script>

<script>
   $("#telephone1").mask("(999) 999-9999");

   $("#telephone2").mask("(999) 999-9999");

   $("#fax").mask("(999)-999-9999");

   $("#zip").mask("99999");

   $("#cont_telephone_number1").mask("(999) 999-9999");

   $("#cont_telephone_number2").mask("(999) 999-9999");

   $("#cont_telephone_ext1").mask("99999");

   $("#cont_telephone_ext2").mask("99999");
</script>



<script>
   $(document).ready(function()

      {
         $('#itype').on('change', function() {

            var val = $(this).val();

            if (val == 'Denied')

            {

               $('.reason_denied').show();

            } else

            {

               $('.reason_denied').hide();

            }

         });



         $(document).on('change', '.countryId', function()

            {

               var id = $(this).val();

               if (id == 'USA')

               {

                  $(".phone").mask("(999)-999-9999");



                  $("#telephone1").mask("(999)-999-9999");

                  $("#telephone2").mask("(999)-999-9999");

                  $("#fax").mask("(999)-999-9999");

                  $("#zip").mask("99999");





               } else if (id == 'IND')

               {

                  $("#telephone1").mask("99999 99999");

                  $("#telephone2").mask("99999 99999");

                  $("#fax").mask("99999 99999");

                  $("#zip").mask("999999");

               }

            });

      });

   var dat2 = $('#ext1').val();

   $('#telephone_type1').on('change', function() {

      if (this.value == 'Office')

      {

         document.getElementById('ext1').removeAttribute('readonly');

         $('#ext1').val();

      } else

      {

         document.getElementById('ext1').readOnly = true;

         $('#ext1').val('');

      }

   });
</script>

<script>
   var dat2 = $('#ext2').val();

   $('#telephone_type2').on('change', function()

      {

         if (this.value == 'Office')

         {

            document.getElementById('ext2').removeAttribute('readonly');

            $('#ext2').val();

         } else

         {

            document.getElementById('ext2').readOnly = true;

            $('#ext2').val('');

         }

      });
</script>



<script>
   var dat2 = $('#cont_telephone_ext1').val();

   $('#cont_telephone_type1').on('change', function()

      {

         if (this.value == 'Office')

         {
            document.getElementById('cont_telephone_ext1').removeAttribute('readonly');
            $('#cont_telephone_ext1').val();
         } else {
            document.getElementById('cont_telephone_ext1').readOnly = true;
            $('#cont_telephone_ext1').val('');
         }
      });
</script>

<script>
   var dat2 = $('#cont_telephone_ext2').val();

   $('#cont_telephone_type2').on('change', function()

      {

         if (this.value == 'Office')

         {

            document.getElementById('cont_telephone_ext2').removeAttribute('readonly');

            $('#cont_telephone_ext2').val();

         } else

         {

            document.getElementById('cont_telephone_ext2').readOnly = true;

            $('#cont_telephone_ext2').val('');

         }

      });
</script>



<script type="text/javascript">
   $(document).ready(function() {

      var maxField = 5;

      //Input fields increment limitation

      var addButton = $('#add_row1');

      //Add button selector

      var wrapper = $('.comm_tabs_main');

      //Input field wrapper

      var fieldHTML = "<div class='comm_tabs'><div class='comm_tab comm_state_main'><label>State</label><select name='bond_state[]' id='bond_state2' class='form-control' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='comm_tab comm_type'><label>Type of Bond</label><input type='text' name='type_of_bond[]' id='type_of_bond2' class='form-control-insu' placeholder='Type of Bond'></div><div class='comm_tab comm_obilgee_name'><label>Obilgee Name</label><input type='text' name='obilgee_name[]' id='obilgee_name2' class='form-control-insu' placeholder='Obilgee Name'></div><div class='comm_tab comm_commission'><label>Commission Rate</label><input type='text' class='form-control-insu'  name='commission_rate[]' id='commission_rate2' placeholder='Commission Rate'></div><div class='comm_remove'><input name='insid[] value='' type='hidden' placeholder='' id='insid' class='textonly form-control' /><button type='button' id='delete_row1' class='comm_removebtn btn-danger'>Remove</button></div>";

      //New input field html 

      var x = 1;

      //Initial field counter is 1

      $(addButton).click(function() {

            //Once add button is clicked

            if (x < maxField) {

               //Check maximum number of input fields

               x++;

               //Increment field counter

               $(wrapper).append(fieldHTML);

               // Add field html

            }

         }

      );

      $(wrapper).on('click', '#delete_row1', function(e) {

            //Once remove button is clicked

            e.preventDefault();

            $(this).parent().parent('div').remove();

            //Remove field html

            // $(this).parent().parent('div').remove();

            x--;

            //Decrement field counter

         }

      );

   });
</script>

<script type="text/javascript">
   $(document).ready(function() {

      var maxField = 5;

      //Input fields increment limitation

      var addButton = $('#add_row');

      //Add button selector

      var wrapper = $('.insu_tabs');

      //Input field wrapper

      var fieldHTML = "<div class='insu_tabs'><div class='insu_tab insu_state'><label>State :</label><select name='' id='' class='form-control-insu' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='insu_tab insu_type_l'><label>Type of License :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Life</option><option value=''>Health</option><option value=''>Life & Health</option><option value=''>Property & Casualty</option></select></div><div class='insu_tab insu_licen_id'><label>License # :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_license'><label>License ?? :</label><select type='text' class='form-control-insu'><option value=''>Select</option><option value=''>Agent</option><option value=''>Broker</option></select></div><div class='insu_tab insu_expire'><label>Expire Date :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_notes'><label>Notes :</label><input type='text' class='form-control-insu' placeholder='' ></div><div class='insu_tab insu_remove'><button id='delete_row' type='button' class='removebtn btn-danger'>Remove</button></div>";

      //New input field html 

      var x = 1;

      //Initial field counter is 1

      $(addButton).click(function() {

            //Once add button is clicked

            if (x < maxField) {

               //Check maximum number of input fields

               x++;

               //Increment field counter

               $(wrapper).append(fieldHTML);

               // Add field html

            }

         }

      );

      $(wrapper).on('click', '#delete_row', function(e) {

            //Once remove button is clicked

            e.preventDefault();

            $(this).parent().parent('div').remove();

            //Remove field html

            // $(this).parent().parent('div').remove();

            x--;

            //Decrement field counter

         }

      );

   });
</script>











<script>
   $('select').on('change', function() {

      $('#text1').val(this.value);

   });

   jQuery(function($) {

      var input = $('input,textarea,select');

      input.on('keydown', function() {

         var key = event.keyCode || event.charCode || event.which;



         if (key == 8 || key == 46) {

            $('#text1').val(key);

         } else {

            $('#text1').val(key);

         }

      });

   });

   $(document).ready(function() {

      $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {

         var currentTab = $(e.target).text(); // get current tab

         var vf = $('#text1').val(); //alert(vf);

         var current_tab = e.target;

         var previousTab = $(e.relatedTarget).text();

         var target = $(e.relatedTarget).attr("href");

         $('.no-button').eq(0).attr('href', target);

         var href = $('.no-button').attr('href');



         if (target == href) {

            if (vf)

            { // alert('2');

               $("#alerts").modal({

                  //		show: true,

               });



            } else

            {



            }

         } else

         {

         }



      });

   });



   $(function() {

      $('#login-form-link').click(function(e) {

         $("#login-form").delay(100).fadeIn(100);

         $("#register-form").fadeOut(100);

         $('#register-form-link').removeClass('active');

         $(this).addClass('active');

         e.preventDefault();

      });

      $('#register-form-link').click(function(e) {

         $("#register-form").delay(100).fadeIn(100);

         $("#login-form").fadeOut(100);

         $('#login-form-link').removeClass('active');

         $(this).addClass('active');

         e.preventDefault();

      });



   });

   $(document).on('click', '.no-button', function() {

      var href = $(this).attr('href');

      var $link = $('li.active a[data-toggle="tab"]');

      $link.parent().removeClass('active');

      var tabLink = $link.attr('href'); //alert(tabLink);

      $('#alerts').modal('hide');

      $('#exTab2 a[href="' + href + '"]').tab('show');



   });
</script>



<script>
   $(function() {

      $('.primary1').click(function() { //alert(newopt);

         $.ajax({

            type: "post",

            url: "{{route('insurance.store')}}",

            dataType: "json",

            data: $('#adminform').serialize(),

            success: function(data) {

               $('#alerts').modal('hide');

               //            $('#alertss').modal('show');

               var vf = $('#text1').val('');

               // $("#adminform").load(" #adminform > *");

            },

            error: function(data) {

               $('#alerts').modal('hide');

               //            $('#alertss1').modal('show');

            }

         });



         //$('#myModal2').modal('hide');

      });

   });
</script>

<script type="text/javascript">
   $(document).ready(function() {

      $("#button").click(function() {

         location.reload(true);

      });

   });

   $("input[name='telephone1']").keyup(function() {

      $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

   });

   $("input[name='telephone2']").keyup(function() {

      $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

   });

   $("input[name='fax']").keyup(function() {

      $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

   });
</script>



<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>



<script type="text/javascript">
   $(document).ready(function()

      {

         $('input').on('keyup', function() {

            var input = $(this).val();

            var name = $(this).attr('name');

            if (input)

            {

               if (name == 'city' || name == 'zip')

               {

                  var city = $('#city').val();

                  var state = $('#state').val();

                  var zip = $('#zip').val();

                  if (city !== '' && state !== '' && zip !== '')

                  {

                     $(this).parent().parent().parent().parent().find('.Req_S').hide();

                  } else

                  {

                     $(this).parent().parent().parent().parent().find('.Req_S').show();

                  }

               } else if (name == 'telephone1')

               {

                  var telephone1 = $('#telephone1').val();

                  var telephone_type1 = $('#telephone_type1').val();

                  if (telephone_type1 == 'Office')

                  {

                     if (telephone1 !== '' && telephone_type1 !== '')

                     {

                        $(this).parent().parent().parent().parent().find('.Req_S').hide();

                     } else

                     {

                        $(this).parent().parent().parent().parent().find('.Req_S').show();

                     }

                  } else

                  {

                     if (telephone1 !== '' && telephone_type1 !== '')

                     {

                        $(this).parent().parent().parent().parent().find('.Req_S').hide();

                     } else

                     {

                        $(this).parent().parent().parent().parent().find('.Req_S').show();

                     }

                  }

               } else

               {

                  $(this).parent().parent().find('.Req_S').hide();

               }

            } else

            {

               if (name == 'city' || name == 'zip' || name == 'telephone1')

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').show();

               } else

               {

                  $(this).parent().parent().find('.Req_S').show();

               }

            }

         });

         $('textarea').on('keyup', function() {

            var input = $(this).val();

            if (input)

            {

               $(this).parent().parent().find('.Req_S').hide();

            } else

            {

               $(this).parent().parent().find('.Req_S').show();

            }

         });

         $('select').on('change', function() {

            var input = $(this).val();

            var name = $(this).attr('name');

            if (input)

            {

               if (name == 'state')

               {

                  var city = $('#city').val();

                  var state = $('#state').val();

                  var zip = $('#zip').val();

                  if (city !== '' && state !== '' && zip !== '')

                  {

                     $(this).parent().parent().parent().parent().find('.Req_S').hide();

                  }

               } else if (name == 'telephone_type1')

               {

                  var telephone1 = $('#telephone1').val();

                  var telephone_type1 = $('#telephone_type1').val();

                  // alert(telephone_type1);

                  if (telephone_type1 == 'Office')

                  {

                     if (telephone1 !== '' && telephone_type1 !== '')

                     {

                        $(this).parent().parent().parent().parent().find('.Req_S').hide();

                     } else

                     {

                        $(this).parent().parent().parent().parent().find('.Req_S').show();

                     }

                  } else

                  {

                     if (telephone1 !== '' && telephone_type1 !== '')

                     {

                        $(this).parent().parent().parent().parent().find('.Req_S').hide();

                     } else

                     {

                        $(this).parent().parent().parent().parent().find('.Req_S').show();

                     }

                  }

               } else

               {

                  $(this).parent().parent().find('.Req_S').hide();

               }

            } else

            {

               if (name == 'state' || name == 'telephone_type1')

               {

                  $(this).parent().parent().parent().parent().find('.Req_S').show();

               } else

               {

                  $(this).parent().parent().find('.Req_S').show();

               }

            }

         });

         $('#saveInsurance').validate({ // initialize the plugin

            rules: {

               itype: {

                  required: true

               },

               company_name: {

                  required: true,

               },

               type_of_insurance_company: {

                  required: true,

               },

               sub_type_of_insurance_company_healthlife: {

                  required: function() {

                     // return true or false depending on whether it's required or not

                     return ($('#type_of_insurance_company').val() == 'Health-Life' || $('#type_of_insurance_company').val() == '');

                  }

               },

               sub_type_of_insurance_company_property: {

                  required: function() {

                     // return true or false depending on whether it's required or not

                     return $('#type_of_insurance_company').val() == 'Property-Casualty';

                  }

               },

               address: {

                  required: true,

               },

               city: {

                  required: true,

               },

               state: {

                  required: true,

               },

               zip: {

                  required: true,

               },

               telephone1: {

                  required: true,

                  pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

               },

               ext1: {

                  number: true

               },

               ext2: {

                  number: true

               },

               country: {

                  required: true,

               },

               telephone_type1: {

                  required: true,

               },

               email: {

                  email: true,

                  remote: function() {

                     var email = $('#email').val();

                     if (email != '') {

                        $.ajaxSetup({

                           headers: {

                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                           }

                        });

                        $.ajax({

                           type: "POST",

                           url: "{{route('insurance.emailValidation')}}",

                           data: {

                              email: email,

                           },

                           dataType: "json",

                           success: function(result, status, xhr) {

                              if (result['email'] === email) {

                                 $('.emailError').text('The email has already been taken.').show();

                                 $(':button[type="submit"]').prop('disabled', true);

                              } else {

                                 $('.emailError').text('').hide();

                                 $(':button[type="submit"]').prop('disabled', false);

                              }



                           },

                        });

                     }

                  },

               },

               website: {

                  required: true,

                  url: true

               },

            },

            messages: {

               itype: {

                  required: "The type field is required"

               },

               company_name: {

                  required: "This field is required.",

               },

               type_of_insurance_company: {

                  required: "This field is required.",

               },

               sub_type_of_insurance_company_healthlife: {

                  required: "This field is required.",

               },

               sub_type_of_insurance_company_property: {

                  required: "This field is required.",

               },

               address: {

                  required: "This field is required.",

               },

               city: {

                  required: "This field is required.",

               },

               state: {

                  required: "This field is required.",

               },

               zip: {

                  required: "This field is required.",

               },

               telephone1: {

                  required: "This field is required.",

                  pattern: "Please enter numbers only",

               },

               ext1: {

                  number: "Please enter numbers only"

               },

               ext2: {

                  number: "Please enter numbers only"

               },

               country: {

                  required: "This field is required.",

               },

               telephone_type1: {

                  required: "This field is required.",

               },

               email: {

                  required: "This field is required.",

               },

               website: {

                  required: "This field is required.",

                  url: "Please enter valid url"

               }

            },

            errorPlacement: function(error, element) {

               if (element.hasClass('select2') && element.next('.select2-container').length) {

                  error.insertAfter(element.next('.select2-container'));

               } else if (element.parent('.input-group').length) {

                  error.insertAfter(element.parent());

               } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

                  error.insertAfter(element.parent().parent());

               } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

                  error.appendTo(element.parent().parent());

               } else {

                  error.insertAfter(element);

               }

               $(element).parent().parent().find('.Req_S').show();

            }

         });

      });

   var s2 = $("#type_of_insurance_company").select2({
      placeholder: "Type of Insurance Company",
      tags: true
   });

   $("#sub_type_of_insurance_company_healthlife").select2({
      placeholder: "Type of Insurance Company",
      tags: true
   });
   $(document).ready(function() {
      $('#countries_states1').on('change', function() {
         var countcode = $('#countries_states1').find(":selected").text();
         $.ajaxSetup({
            headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
         });
         $.ajax({
            type: "post",
            url: "{{ route('statulist') }}",
            data: {
               countcode: countcode
            },
            success: function(response) {
               $('#stateold').hide();
               $('#state').show();
               $('#state').html(response.result);
            }
         });
      });
   });
</script>
<style type="text/css">
   li.select2-selection__choice {
      color: black !important;
      font-size: 14px !important;
   }

   li.select2-selection__choice {
      background-color: #4cabe2 !important;
   }

   span.select2-selection__choice__remove {
      color: white !important;
   }

   .select2 select2-container select2-container--default select2-container--focus {
      display: none !important;
   }
</style>
<script>
   var loadFile = function(event) {
      var output = document.getElementById('output');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
         URL.revokeObjectURL(output.src) // free memory
      }
   };
</script>
<script>
$(document).ready(function() {
    // Initialize Select2 for both dropdowns
   
    // Event listener for the first dropdown
    $('#type_of_insurance_company').on('change', function() {
        var selectedValues = $(this).val();

        // Show/hide sub-type dropdowns based on selection
        
        if (selectedValues.includes('Life-Health')) {
            // Show Health & Life dropdown and hide Property & Casualty dropdown
            $('.sub_type_of_insurance_company_healthlife').show();
            $('.sub_type_of_insurance_company_property').hide();
        } else if (selectedValues.includes('Property-Casualty')) {
            // Show Property & Casualty dropdown and hide Health & Life dropdown
            $('.sub_type_of_insurance_company_property').show();
            $('.sub_type_of_insurance_company_healthlife').hide();
        } else {
            // Hide both dropdowns if no valid selection
            $('.sub_type_of_insurance_company_healthlife').hide();
            $('.sub_type_of_insurance_company_property').hide();
        }
    });

    // Handle change event for the "Life & Health" dropdown
    $('#sub_type_of_insurance_company_healthlife').on('change', function() {
        var selectedValues = $(this).val();
        var $select = $('#sub_type_of_insurance_company_healthlife');
        
        // Array of all options
        const healthLifeOptions = [
            {id: 'Health Only', text: 'Health Only (H)'},
            {id: 'Life Only', text: 'Life Only (L)'},
            {id: 'Life & Health', text: 'Life & Health (L / H)'}
        ];

        // Filtered options based on selected values
        let filteredOptions = [];
        if (selectedValues.includes('Health Only')) {
            filteredOptions = [
                {id: 'Health Only', text: 'Health Only (H)'},
                {id: 'Life Only', text: 'Life Only (L)'}
            ];
        } else if (selectedValues.includes('Life Only')) {
            filteredOptions = [
                {id: 'Life Only', text: 'Life Only (L)'},
                {id: 'Health Only', text: 'Health Only (H)'}
            ];
        } else if (selectedValues.includes('Life & Health')) {
            filteredOptions = [
                {id: 'Life & Health', text: 'Life & Health (L / H)'}
            ];
        } else {
            filteredOptions = healthLifeOptions;
        }

        // Clear and re-add the filtered options
        $select.empty();
        filteredOptions.forEach(function(option) {
            var newOption = new Option(option.text, option.id, false, selectedValues.includes(option.id));
            $select.append(newOption);
        });

        // Re-initialize Select2 with updated options
        $select.trigger('change.select2');
    });

    // Handle change event for the "Property & Casualty" dropdown
    $('#sub_type_of_insurance_company_property').on('change', function() {
        var selectedValues = $(this).val();
        var $select = $('#sub_type_of_insurance_company_property');
        
        // Array of all options
        const healthLifeOptions = [
            {id: 'Commercial Line', text: 'Commercial Line (CL)'},
            {id: 'Personal Line', text: 'Personal Line (PL)'},
            {id: 'Commercial & Personal', text: 'Commercial & Personal (CL / PL)'}
        ];

        // Filtered options based on selected values
        let filteredOptions = [];
        if (selectedValues.includes('Commercial Line')) {
            filteredOptions = [
                {id: 'Commercial Line', text: 'Commercial Line (CL)'},
                {id: 'Personal Line', text: 'Personal Line (PL)'}
            ];
        } else if (selectedValues.includes('Personal Line')) {
            filteredOptions = [
                {id: 'Personal Line', text: 'Personal Line (PL)'},
                {id: 'Commercial Line', text: 'Commercial Line (CL)'}
            ];
        } else if (selectedValues.includes('Commercial & Personal')) {
            filteredOptions = [
                {id: 'Commercial & Personal', text: 'Commercial & Personal (CL / PL)'}
            ];
        } else {
            filteredOptions = healthLifeOptions;
        }

        // Clear and re-add the filtered options
        $select.empty();
        filteredOptions.forEach(function(option) {
            var newOption = new Option(option.text, option.id, false, selectedValues.includes(option.id));
            $select.append(newOption);
        });

        // Re-initialize Select2 with updated options
        $select.trigger('change.select2');
    });

    $('#sub_type_of_insurance_company_Bond').on('change', function() {
        var selectedValues = $(this).val();
        var $select = $('#sub_type_of_insurance_company_Bond');
        
        // Array of all options
        const healthLifeOptions = [
            {id: 'Bond Commercial Line', text: 'Bond Commercial Line (BCL)'},
            {id: 'Bond Personal Line', text: 'Bond Personal Line (BPL)'},
            {id: 'Bond Commercial & Personal', text: 'Bond Commercial & Personal (BCL / BPL)'}
        ];

        // Filtered options based on selected values
        let filteredOptions = [];
        if (selectedValues.includes('Bond Commercial Line')) {
            filteredOptions = [
                {id: 'Bond Commercial Line', text: 'Bond Commercial Line (BCL)'},
                {id: 'Bond Personal Line', text: 'Bond Personal Line (BPL)'}
            ];
        } else if (selectedValues.includes('Bond Personal Line')) {
            filteredOptions = [
                {id: 'Bond Personal Line', text: 'Bond Personal Line (BPL)'},
                {id: 'Bond Commercial Line', text: 'Bond Commercial Line (BCL))'}
            ];
        } else if (selectedValues.includes('Bond Commercial & Personal')) {
            filteredOptions = [
                {id: 'Bond Commercial & Personal', text: 'Bond Commercial & Personal (BCL / BPL)'}
            ];
        } else {
            filteredOptions = healthLifeOptions;
        }

        // Clear and re-add the filtered options
        $select.empty();
        filteredOptions.forEach(function(option) {
            var newOption = new Option(option.text, option.id, false, selectedValues.includes(option.id));
            $select.append(newOption);
        });

        // Re-initialize Select2 with updated options
        $select.trigger('change.select2');
    });
});
</script>
<script>
// When the page loads, check the current selection of 'itype'
$(document).ready(function () {
    toggleMethodOfAppointment($('#itype').val());

    // Listen for changes in the 'itype' dropdown
    $('#itype').on('change', function () {
        toggleMethodOfAppointment($(this).val());
    });

});

function toggleMethodOfAppointment(status) {
   const selectedType = $('input[name="type"]:checked').val();

   if (selectedType == 'Insurance Company' && status == 'Accepted') { 

      $('#method-of-appointment').show();
        
    } else {
        $('#method-of-appointment').hide();
    }
}
   </script>
   <script>
$(document).ready(function () {
    // Hide wholesaler by default if 'thru' is not selected
    if ($("input[name='thru']:checked").val() !== 'thru') {
        $('#wholesaler').hide();
    }

    // Listen for changes on the radio buttons
    $('input:radio[name=thru]').change(function () {
        // Show or hide wholesaler based on the selected value
        if ($(this).val() === 'thru') {
            $('#wholesaler').show();
        } else {
            $('#wholesaler').hide();
        }
    });
});

function toggleMethodOfAppointment(status) {
   const selectedType = $('#rolenameid').val();

   if (selectedType == 'Insurance Company' && status == 'Accepted') { 

      $('#method-of-appointment').show();
      
   } else {
      $('#method-of-appointment').hide();
   }
}

</script>
@endsection()