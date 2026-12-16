@extends('fscemployee.layouts.app')

@section('title', 'Dashboard')

@section('main-content') 
    <!-- Include DataTables Buttons CSS and JS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
    <!-- Include PDFMake and HTML5 export buttons JS -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pdfmake/build/pdfmake.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pdfmake/build/vfs_fonts.js"></script>
    
<style>

@font-face {
    font-family: 'Roboto';
    src: url('/font/Roboto/Roboto-Regular.ttf') format('truetype');
    /* You can specify other weights and styles here */
}
#accordion222 .card-title.card-header {
	width: 100%;
	display: block;
}
.hover-effect:hover {
    color: #dd4b39 !important;
}
.box1 h3, .box2 h3 {
	font-size: 16px !important;
}
.modal-header .modal-title {
	text-align: center !important;
	padding: 0 10px;
}
.hover-effect {
    color: #dd4b39 !important;
}
.afternone:after{display: none !important}
div#sos_table_filter {
   margin-top: -34px !important;
   margin-left: 1000px !important;
   
}
#sos_reminder_table_filter {
	/* display: none !important; */
	padding-top: 0;
	padding-left: 0;
	float: right;
	position: unset !important;
	margin-top: -35px;
	margin-left: 0 !important;
	margin-right: 85px;
}
/* .dataTables_filter{

    position: absolute!important;

    margin-top: -50PX!important;

    margin-left: -90%!important;

 } */
 #sos_notifivation_table_filter.dataTables_filter {
	padding-top: 0 !important;
	padding-left: 0 !important;
	float: right;
	position: unset !important;
	margin-top: -35px !important;
	margin-left: 0 !important;
	margin-right: 85px;
}
    .warningmonth {background: #0b83f4;  line-height: 33px;  padding: 2px 11px;  border-radius: 6px;  color: #fff !important;}
      .warningAnnually {    background: #0d4680;    line-height: 33px;  padding: 2px 11px;  border-radius: 6px; color: #fff !important;}
    #fat-menu {background: #0380c9 !important;
}
.modal-header .close {
	margin-top: 0% !important;
	float: right;
	opacity: 1;
}
.reponsive form {
	display: flex;
	flex-direction: row;
	justify-content: space-between;
}
.reponsive form #employeeid {
	max-width: 220px;
	margin-right: 5px;
}
.reponsive form .btn.btn-primary.fsc-form-submit {
	padding: 4px !important;
}
#sos_notifivation_table_info {
	text-align: left !important;
}
.accordion__answer{

    background:#fff;

}

.box1 h3{

    font-size: 16px !important;

}



    .alphabet {

        background: #269ef3;

        color: #fff;

        padding: 2px 7px;

        font-weight: bold;

    }

    .gif{width: 50px;position: absolute;top: -14px;left: 7px;}

    .modal-body{width: 100%;}



    #mytask1 .panel.panel-default .panel-heading h4 {

        font-size: 16px!important;

        padding: 5px 5px 3px 5px !important;

        border: 2px solid #269ef3!important;

        background: #ffffff;

        color: #005ed2;

    }

    .ac_name_first {

        width: 100% !important;

        padding: 8px 10px;

        font-weight: bold;

    }

    #mytask1 i.more-less {

        float: right;

        padding: 8px;

        color: #005ed2;

    }

    .countbox {

        background: none!important;

        border: 1px solid #ffffff!important;

        /* float: left!important; */

        color: #ffffff !important;

    }
    .d-flexAll {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        align-items: center;
    }
    div.dataTables_wrapper div.dataTables_filter input {
        margin-left: 7px;
        display: inline-block;
        width: 80%;
    }
    div.dt-buttons {
        float: right;
    }
    #example39_filter.dataTables_filter,
    #sos_table_filter.dataTables_filter {
        padding-top: 0 !important;
        padding-left: 0 !important;
        float: right;
        position: unset !important;
        margin-top: -35px !important;
        margin-left: 0 !important;
        margin-right: 85px;
    }
    #sos_table_info {
        text-align: left !important;
        display: inline-block;
    }
    #example39_info {
        display: inline-block;
    }
    #sos_reminder_table_info {
        display: inline-block;
    }
    div.dataTables_wrapper div.dataTables_paginate {
        float: right;
    }
    .panel-title a.collapsed .glyphicon-minus {

        display: none;

    }

    .panel-title a .glyphicon-minus {

        display: block;

    }

    .panel-title a.collapsed .glyphicon-plus {

        display: block;

    }

    .panel-title a .glyphicon-plus {

        display: none;

    }

    .Branch {width: 100%;margin: 0px 0 20px 0;text-align: center;background: #428bca;border-top-left-radius: 5px;border-top-right-radius: 5px;padding: 5px;}

    .Branch h1{padding: 0px;margin: 0px 0 0 0;color: #fff;font-size: 24px;}



    @charset "utf-8";

    .lunch-clock-time-head {width: 100%;float: left;background: #286DB5;}   

    .btn.focus, .btn:focus, .btn:hover {color: #1a1a1a;text-decoration: none;transition: 0.3s;}

    .lunch-clock-time {

       width: 100%;

       float: left;

       background: #4a95e4;

       padding: 10px 10px;

       text-align: center;

   }

   .btn-danger{

       border:1px solid #222;

   }

   .btn-success{

    border:1px solid #222;

}
.col-md-1.cs1 label {
	margin-right: 0 !important;
}
center {
	display: flex;
	justify-content: center;
	flex-wrap: wrap;
}
.input-group {

    position: relative;

    display: inline;

    border-collapse: separate;

}

.page-title{

 box-shadow: 0 1px 2px rgba(0,0,0,.1) !important;

}

.lunch-clock-time-head h2 {

   font-size: 18px;

   color: #fff;

   box-shadow: -1px 4px 8px rgba(0, 0, 0, 0.1);

   margin: 0;

   padding: 12px 0;

   text-align: center;

}

.lunch-clock-time-text {

   width: 100%;

   float: left;

}

.lunch-clock-schedule {

   width: 100%;

   float: left;

   background: #FFF;

   padding: 6px 10px;

   margin: 14px 0;

}
.select2-selection.select2-selection--single {
    padding: 0;
    padding-left: 10px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
	color: #444;
	line-height: 32px;
}
.lunch-clock-schedule h3 {

   font-size: 16px;

   color: #4b77be;

   line-height: 24px;

   margin: 5px 0 10px 0;

   text-align: center;

}

.lunch-clock-schedule-left {

   width: 50%;

   float: left;

}

.info-box{

   border-radius: 10px;

}
.modal-title {
	position: relative;
}
/* .modal-content {
	width: 80%;
	margin: 0 auto;
} */

.lunch-clock-time p {

   font-size: 15px;

   line-height: 28px;

   text-align: center;

   margin: 4px 0;

}

.lunch-clock-schedule-right {

   width: 50%;

   float: left;

}

.lunch-clock-time-buttons {

   width: 100%;

   float: left;

}

.lunch-clock-time-buttons {

   width: 100%;

   float: left;

}

.lunch-clock-time-buttons button:disabled {

   display: none;

}

.lunch-clock-time-buttons button {

   width: 150px;

   margin: 0 10px 0 0;

   padding: 6px 0 !important;

   font-size: 15px;

   color: #fff;

   text-transform: uppercase;

}

.lunch-clock-time-buttons button.lun-btn-out {

   background: #e61212;

}

.lunch-clock-time-buttons button.note-btn {

   background: #e4914a;

   margin: 10px 0;

}

.lunch-clock-time-buttons button {

   width: 150px;

   margin: 0 10px 0 0;

   padding: 6px 0 !important;

   font-size: 15px;

   color: #fff;

   text-transform: uppercase;

}

.lunch-clock-time-buttons button {

   width: 132px;

   margin: 0 10px 0 0;

   padding: 6px 0 !important;

   font-size: 15px;

   color: #fff;

   text-transform: uppercase;

}

.lunch-clock-time-buttons button.lun-btn-in {

   background: #0ba20b;

}

.icon-btn {

   width: 100%;

}

.week{ display:none}

.info-box-content{

    color:#fff !important;

}

#givetoclientsampleTable_filter label{
    text-align: right !important;
}
#givetoclientsampleTable_filter input {
	max-width: 250px;
}
div.dataTables_wrapper div.dataTables_info {
	text-align: left !important;
}
.resp_abs {
	position: unset;
}
.col-md-1.cs1 {
	padding-right: 0;
}
#countryList{margin:40px 0px 0px -100px;

    padding:0px 0px;



    max-height: 200px;

    overflow: auto; position: absolute;

    width:380px;

    z-index: 99;}

    #countryList li{border-bottom:1px solid #025b90;background: #ef7c30;}

        #countryList li a{padding:0px 10px 0px 0px !important; display:block; color:#fff!important; margin-left:0px !important;}

        #countryList li:hover{ background:#dc6d23;}

        .searchboxmain {

            float: right;

            display: FLEX;

            margin-top: -6px;

            justify-content: space-between;

        }

        .clear{clear:both;}



        #countryList li a{height:40px;}

        #countryList li a span.bgcolors{     background: linear-gradient(to bottom, #b3dced 0%,#29b8e5 50%,#bce0ee 100%) !important;

            padding: 6px 0px; text-align:center;

            display: block;

            font-size: 20px;

            font-weight: bold;

            float: left;

            width: 60px;}

            #countryList li a span.clientalign{display: flex;

                width: 75px;

                float: left;

                line-height: 15px;

                padding: 4px 0px;

                flex-direction: row;

                justify-content: flex-start;

                align-items: center;

                align-content: center;

                min-height: 40px; background:#038ee0;

                margin-left: 0;

                padding-left: 5px;}



                #countryList li a span.entityname{display: flex;

                    width:200px;

                    float: left;

                    line-height: 15px;

                    padding: 4px 0px; font-size:13px;

                    flex-direction: row;

                    justify-content: flex-start;

                    align-items: center;

                    align-content: center;

                    min-height: 38px;

                    margin-left: 10px;}



                    .modal.fade.in {

                        display: block!important;

                        opacity: 1!important;

                        padding-top: 50px;

                    }

                    .form-control, .form-control-insu {

                        height: 40px;

                        border-radius: 3px;

                        border: 2px solid #2fa6f2;

                        font-size: 16px !important;

                        outline: 0;

                        color: #000;

                        padding: 6px 6px;



                    }

                    #exampleModal .panel.panel-default .panel-heading h4 {

                        font-size: 16px!important;

                        padding: 5px 5px 3px 5px !important;

                        border: 2px solid #269ef3!important;

                        background:#ffffff;

                        color: #005ed2;

                    }

                    #exampleModal i.more-less {

                        float: right;

                        padding: 8px;

                        color: #005ed2;

                    }

                    #exampleModal1 .panel.panel-default .panel-heading h4 {

                        font-size: 16px!important;

                        padding: 5px 5px 3px 5px !important;

                        border: 2px solid #d07f00!important;

                        background:#ffffff;

                        color: #d07f00;

                    }

                    #exampleModal1 i.more-less {

                        float: right;

                        padding: 8px;

                        color: #d07f00;

                    }

                    #exampleModal2 .panel.panel-default .panel-heading h4 {

                        font-size: 16px!important;

                        padding: 5px 5px 3px 5px !important;

                        border: 2px solid #dd4b39!important;

                        background:#ffffff;

                        color: #dd4b39;

                    }

                    #exampleModal2 i.more-less {

                        float: right;

                        padding: 8px;

                        color: #dd4b39;

                    }

                    .ac_name_first {

                        width: 100% !important;

                        padding:8px 10px;

                        color: #000000;

                    }

                    .panel-title a.collapsed .glyphicon-plus { 

                        display: block;

                    }

                    .count_acc{

                        float: left;

                        padding: 8px;

                        background: #fff;

                        color: #269ef3;

                        border-radius: 5px;

                        width: 90px;

                        text-align: center;

                        font-size: 16px;

                    }



                    .modal small{

                        color:#ffffff;

                    }

                    .panel-title a .glyphicon-plus {

                        display: none;

                    }

                    .panel-title a .glyphicon-minus {

                        display: block;

                    }

                    .ac_name_first {

                        width: 100% !important;

                        padding:8px 10px;

                        font-weight: bold;

                    }

                    .panel-title a.collapsed .glyphicon-minus {

                        display: none;

                    }
            #givetoclientsampleTable_wrapper #givetoclientsampleTable_filter {
                display: flex;
                justify-content: end;
            }

                    @media (min-width: 768px){

                        .modal-dialog {

                            width: 900px;

                            margin: 30px auto;

                        }

                    }

                    table tr td a{color: rgb(35, 82, 124); text-decoration:none;}

                    .table tr td.text-center{text-align:center!important;}

                    .modal-body ul{margin:0px; padding:0px;}

                    .modal-body ul li{text-align:left!important; list-style-type:none!important; font-size:12px!important;}

                    .modal.fade.in{padding-top:10px!important;}

                    #myModalEmloyeeAll .table tr td{font-size:12px!important;}



                    .box3 h3 {

                        font-size: 18px;

                    }

                    .pager.wizard{position: absolute;

                        bottom: 10px;

                        right: 15px;}

                        .pager.wizard li.next a{background:#0183ab!important; border-color:#0183ab!important; border-radius:4px; font-size:15px;



                        }



                        .logoprintbox{display:none;}

                        .skin-blue, .skin-blue .sidebar-menu > li.active > a, .skin-blue .sidebar-menu > li.menu-open > a{background:none!important;}

                        .whitefont p, .whitefont .table tr td, .whitefont ul li{color:#fff!important;}

                        .modal-header {background:#96cbea; color:#000; border-bottom: 2px solid #062492!important;}

                        .modal-header .modal-title{text-align:center!important;}

                        .content-header .page-title a{border:2px solid #2fa6f2!important;}

                        .sidebar-menu > li {

                            border-bottom: 1px solid #e7e7e7;

                            background: #269ef3;

                        }

                        .badgebox{background: #ff0000;

                            width: 20px;

                            height: 20px;

                            display: block;

                            position: absolute;

                            right: -8px;

                            top: -6px;

                            border-radius: 20px;

                            color: #fff;

                            font-size: 12px;  }



                            .bloinkcss{animation: blinker 1s linear infinite;}

                            .content-header.page-title a {

                                /*border: 2px solid #2fa6f2!important;*/

                            }

                            h1.dash {

                                float: left;

                                margin-top: 7px;

                                width: 100% !important;

                                text-align: center;

                                border-top: 1px solid;

                                padding-top: 7px;

                            }

                            @keyframes blinker {

                                0% {

                                    opacity: 1;

                                }

                                20% {

                                    opacity: 0.5;

                                }

                                50% {

                                    opacity: 0;

                                }

                            }


                        .table.table_a{margin-bottom: 0px!important;}

                        .table_a, .table_a tbody{border: none!important; margin-bottom: 0px!important;}

                        .table_a tr, .table_a td{border: none!important;}

                        #bank_req_statement_table_length,#bank_req_statement_table_filter{

                          display: none;

                      }
    /* *************** */
    .button-box ul {display: flex;	justify-content: center;	list-style: none;	column-gap: 15px;	margin: 0;	padding-top: 15px;}
    .mb-15{margin-bottom: 15px;}
    .form-control-feedback {top: 15px;right: 9px;}
    .button-box .btn_new_save.btn-primary1 {width: 100px;}
    #myModal2 .button-box {float: left;width: 100%;}
    .fsc-work-box a.card-title.card-header{border: 4px solid #fff;}    
    .fsc-work-box a.card-title.card-header h3 {line-height: 30px;display: inline-block;margin-right: 10px !important;}
    .fsc-work-box a.card-title.card-header h4{display: inline-block;}
  @media (max-width:640px) {
        div.dt-buttons {
            float: right !important;
            text-align: end;
        }
     
        #sos_reminder_table_filter,#example39_filter.dataTables_filter, #sos_table_filter.dataTables_filter,
        #sos_notifivation_table_filter.dataTables_filter {
         margin-top: 0px !important;
         margin-right: 0 !important;
      }
      div.dataTables_wrapper div.dataTables_filter input {
            margin-left: 7px;
            display: inline-block;
            width: 78%;
        }
    }                    

    /* ==== */
    
    .px-0{padding-left: 0; padding-right: 0;}
    .add-btns {display: flex;justify-content: end;padding: 10px 15px;}
    #viewbankstatement_req .table>thead>tr>th {padding-right: 25px !important;white-space: nowrap;}
    
    #viewbankstatement_req table.dataTable thead .sorting::after,
    #viewbankstatement_req table.dataTable thead .sorting_asc::after,
    #viewbankstatement_req table.dataTable thead .sorting_desc::after,
    #viewbankstatement_req table.dataTable thead .sorting_asc_disabled::after,
    #viewbankstatement_req table.dataTable thead .sorting_desc_disabled::after {bottom: 5px;right: 5px;}
    #viewbankstatement_req #ReqViewTable .modal-body > br {display: none;}

    .table > thead > tr > th {padding-right: 25px !important;white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after {bottom: 5px;}

    .dataTables_length, .dataTables_info,.dataTables_paginate {display: inline-block;vertical-align: middle;padding-top: 0px;}
    .dataTables_length, .dataTables_info {width: 25%;}
    div.dataTables_wrapper div.dataTables_info {text-align: right !important;}
    .dataTables_paginate{width: 50%;}
    
    @media (max-width:1500px) {
        .main-box .sidebar2 .images-img ,.main-box .box2 .images-img, .box3 .images-img {width: 50px !important;height: 50px !important;object-fit: contain;}
        .main-box.submission-box .box1.aaa > .sidebar2 > .images-img {margin-right: 0 !important;}
        .box1 h3, .box2 h3, .box3 h3 {margin-left: 5px;}
    }

    @media (max-width:1400px) {
        .box2 h3 {font-size: 20px;}
        .box1 h3 {font-size: 14px !important;}
        .big-font {font-size: 30px;}
    }

    @media (max-width:1200px) {
        .row.main-box-bg .main-box .box1.aaa > .sidebar2 {height: 68px !important;}
    }

    @media (max-width:1199px) {
        .main-box.fourth-box h2.pull-left {min-height: 90px;display: flex;align-items: center;}
        .main-box.fourth-box .sidebar2 {min-height: 90px !important;}
        
        .dataTables_length,.dataTables_info {width: 50% !important;}
        .dataTables_paginate.paging_input {width: 100% !important;margin-top: 10px !important;text-align: right !important;}
    }
    @media (max-width:1170px) {
        .row.main-box-bg .main-box .box1.aaa > .sidebar2 {height: 60px !important;}
    }
    @media (max-width:991px) {
        .main-box.submission-box .box1.aaa > .sidebar2 > .images-img {margin-right: 0 !important;}
        #ModalGivetoClient .modal-body .fsc-form-col > label {text-align: left !important;float: left !important;}
        .collapse.accordion__answer #givetoclientsampleTable_wrapper .row:nth-child(1) {display: flex;align-items: center;justify-content: space-around;}
        .collapse.accordion__answer #givetoclientsampleTable_wrapper .row:nth-child(3) > div{width: 100%; margin-bottom: 5px; display: inline-block;}
        #viewbankstatement_req #ReqViewTable .resp_abs > .row > .cs1 {width: auto !important;}
        .box1 h3, .box2 h3, .box3 h3 {margin-left: 5px !important;}
    }
    @media (max-width: 767px) {
        .row.main-box-bg .main-box .box1.aaa > .sidebar2 {height: 82px !important;}
        .collapse.accordion__answer #givetoclientsampleTable_wrapper .row:nth-child(1) > div {width: 50%;}
        #givetoclientsampleTable_filter label{display: flex; align-items: center;}
        
    }

    @media (max-width:450px) {
        .collapse.accordion__answer #givetoclientsampleTable_wrapper .row:nth-child(1) {flex-wrap: wrap;}
        .collapse.accordion__answer #givetoclientsampleTable_wrapper .row:nth-child(1) > div {width: 100%;}
        .dataTables_length, .dataTables_info {width: 100% !important;}

    }
    @media (max-width: 420px) {
        div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    }
    @media (max-width: 400px) {
        .dataTables_paginate.paging_input{white-space: wrap !important;}
        .dataTables_paginate.paging_input > span {margin-bottom: 10px;display: inline-block;}
    }

    @media (min-width:1200px)  and (max-width:1250px){
        .box3 .row > .column .Div_Message {margin-right: 15px !important;}
        .box3 .row > .column h5 div > span:nth-child(1) {font-size: 18px !important;}
    }

</style>

    <script>
        $(document).ready(function(){
            function sortTaxRecords() {
                var records = $(".panel-default");
                var monthlyRecords = [];
                var quarterlyRecords = [];
                var annualRecords = [];
                
                records.each(function() {
                    var recordType = $(this).find(".hover-effect").text();
                    if (recordType === "Monthly") {
                        monthlyRecords.push($(this));
                    } else if (recordType === "Quarterly") {
                        quarterlyRecords.push($(this));   
                    } else if (recordType === "Annually") {
                        annualRecords.push($(this));
                    }
                });

                // Empty the container
                $("#taxRecords").empty();

                // Append monthly records first
                for (var i = 0; i < monthlyRecords.length; i++) {
                    $("#taxRecords").append(monthlyRecords[i]);
                }

                // Append quarterly records next
                for (var j = 0; j < quarterlyRecords.length; j++) {
                    $("#taxRecords").append(quarterlyRecords[j]);
                }

                // Append annual records last
                for (var k = 0; k < annualRecords.length; k++) {
                    $("#taxRecords").append(annualRecords[k]);
                }
            }

            // Call the sorting function when the page is loaded
            sortTaxRecords();
        });
    </script>
    <script>
        $(document).ready(function(){
            function sortTaxRecords22() {
                var records = $(".panel-default");
                var monthlyRecords = [];
                var quarterlyRecords = [];
                var annualRecords = [];
                
                records.each(function() {
                    var recordType = $(this).find(".hover-effect22").text();
                    if (recordType === "Monthly") {
                        monthlyRecords.push($(this));
                    } else if (recordType === "Quarterly") {
                        quarterlyRecords.push($(this));   
                    } else if (recordType === "Annually") {
                        annualRecords.push($(this));
                    }
                });

                // Empty the container
                $("#taxRecords22").empty();

                // Append monthly records first
                for (var i = 0; i < monthlyRecords.length; i++) {
                    $("#taxRecords22").append(monthlyRecords[i]);
                }

                // Append quarterly records next
                for (var j = 0; j < quarterlyRecords.length; j++) {
                    $("#taxRecords22").append(quarterlyRecords[j]);
                }

                // Append annual records last
                for (var k = 0; k < annualRecords.length; k++) {
                    $("#taxRecords22").append(annualRecords[k]);
                }
            }

            // Call the sorting function when the page is loaded
            sortTaxRecords22();
        });
    </script>
    <script>
        $(document).ready(function(){
            function sortTaxRecords22account() {
                var records = $(".panel-default");
                var monthlyRecords = [];
                var quarterlyRecords = [];
                var annualRecords = [];
                
                records.each(function() {
                    var recordType = $(this).find(".hover-effect22").text();
                    if (recordType === "Monthly") {
                        monthlyRecords.push($(this));
                    } else if (recordType === "Quarterly") {
                        quarterlyRecords.push($(this));   
                    } else if (recordType === "Annually") {
                        annualRecords.push($(this));
                    }
                });

                // Empty the container
                $("#taxRecords22account").empty();

                // Append monthly records first
                for (var i = 0; i < monthlyRecords.length; i++) {
                    $("#taxRecords22account").append(monthlyRecords[i]);
                }

                // Append quarterly records next
                for (var j = 0; j < quarterlyRecords.length; j++) {
                    $("#taxRecords22account").append(quarterlyRecords[j]);
                }

                // Append annual records last
                for (var k = 0; k < annualRecords.length; k++) {
                    $("#taxRecords22account").append(annualRecords[k]);
                }
            }

            // Call the sorting function when the page is loaded
            sortTaxRecords22account();
        });
    </script>
    <script>
        $(document).ready(function(){
            function sortTaxRecords33() {
                var records = $(".panel-default");
                var monthlyRecords = [];
                var quarterlyRecords = [];
                var annualRecords = [];
                
                records.each(function() {
                    var recordType = $(this).find(".hover-effect33").text();
                    if (recordType === "Monthly") {
                        monthlyRecords.push($(this));
                    } else if (recordType === "Quarterly") {
                        quarterlyRecords.push($(this));   
                    } else if (recordType === "Annually") {
                        annualRecords.push($(this));
                    }
                });

                // Empty the container
                $("#taxRecords33").empty();

                // Append monthly records first
                for (var i = 0; i < monthlyRecords.length; i++) {
                    $("#taxRecords33").append(monthlyRecords[i]);
                }

                // Append quarterly records next
                for (var j = 0; j < quarterlyRecords.length; j++) {
                    $("#taxRecords33").append(quarterlyRecords[j]);
                }

                // Append annual records last
                for (var k = 0; k < annualRecords.length; k++) {
                    $("#taxRecords33").append(annualRecords[k]);
                }
            }

            // Call the sorting function when the page is loaded
            sortTaxRecords33();
        });
    </script>
         @if (session('alert'))
    <script>
        $(document).ready(function(){
            // Show the modal when the page is fully loaded
            $('#myModalsecurity').modal('show');
        });
    </script>
@endif
@if (session('succed'))
    <script>
        $(document).ready(function(){
            // Show the modal when the page is fully loaded
            $('#myModalresponsibility').modal('show');
        });
    </script>
@endif


<!-- Modal structure -->
<!-- <div class="modal fade" id="myModalsecurity" role="dialog">
    <div class="modal-dialog" style="max-width: 500px;text-align: center;">
        <div class="modal-content">
            <div class="modal-header" style="justify-content: end;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 18px;">Please setup your reset days for your password</p>
            </div>
            <div class="modal-footer">
                <div class="button-box">
                    <ul>
                        <li>
                            <a href="{{url('fscemployee/employeeprofile?tab=tab5primary')}}"><button type="button"  style="width:auto;min-width: auto;padding: 3px 29px;" class="btn btn-info information-btn2">Go</button></a>    
                        </li>
                        <li>
                            <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom:0;">Cancel</button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
</div> -->
<?php 
$responsibility = DB::table('clientservices')->where('employee_id', Auth::user()->user_id)->where('addstatus', 1)->get();
$responsibilitytax = DB::table('client_to_taxation')->where('employee_id', Auth::user()->user_id)->where('addstatus', 1)->where('addstatus',1)->get();
$rescount = count($responsibility);
$rescounttax = count($responsibilitytax);
?>

<?php if($rescount != 0 || $rescounttax != 0) { ?>
<div class="modal fade in" id="myModalresponsibility" role="dialog" style="display: block; padding-right: 26px;">
    <div class="modal-dialog" style="max-width: 500px;text-align: center;">
        <div class="modal-content">
            <div class="modal-header" style="justify-content: end;">
                <h4 class="modal-title" style="flex: 1; text-align: center;">Employee Responsible</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <?php $responsibility = DB::table('clientservices')->where('employee_id', Auth::user()->user_id)->where('addstatus',1)->get();?>
            <?php $responsibilitytax = DB::table('client_to_taxation')->where('employee_id', Auth::user()->user_id)->where('addstatus',1)->get();?>
            <div class="modal-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Client ID</th>
                            <th>Name</th>
                            <th>Service Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $counter = 1; ?>
                    @foreach($responsibility as $respon)
                        <tr>
                            <td>{{ $counter }}</td>
                            <td><?php   $common = DB::table('commonregisters')->where('id',$respon->clientid)->first();
                                        $clietnnamenew='';
                                        if(isset($common)){
                                            $clietnnamenew=$common->filename;
                                        }
                                ?>
                                {{$clietnnamenew}}
                            </td>
                            <td><?php   $emp = DB::table('employees')->where('id',$respon->employee_id)->first();
                                        if(isset($emp)){
                                            $empname=$emp->firstName.' '.$emp->middleName.' '.$emp->lastName;
                                        }
                                ?>{{$empname}}</td>
                            <td>Accouting Service</td>
                            <td><button type="button" class="btn btn-success btn-sm" onclick="updateStatus(0, {{ $respon->id }}, {{ $respon->employee_id }}, {{ $respon->clientid }})">OK</button></td>
                        </tr>
                         <?php $counter++; ?>
                    @endforeach
                    @foreach($responsibilitytax as $respon)
                        <tr>
                            <td>{{ $counter }}</td>
                            <td><?php   $common = DB::table('commonregisters')->where('id',$respon->clientid)->first();
                                        $clietnnamenew='';
                                        if(isset($common)){
                                            $clietnnamenew=$common->filename;
                                        }
                                ?>
                                {{$clietnnamenew}}
                            </td>
                            <td><?php   $emp = DB::table('employees')->where('id',$respon->employee_id)->first();
                                        if(isset($emp)){
                                            $empname=$emp->firstName.' '.$emp->middleName.' '.$emp->lastName;
                                        }
                                ?>{{$empname}}</td>
                            <td><?php if($respon->taxation_service == "1"){
                                        echo "Sales Tax Reporting (STR)";
                                    } elseif($respon->taxation_service == "2"){
                                        echo "Tobacco (Excise) Tax Reporting (TETR)";
                                    } elseif($respon->taxation_service == "3"){ 
                                        echo "COAM Reporting (COAM)";
                                    } elseif($respon->taxation_service == "6"){ 
                                        echo "Business Income Tax Return (BITR)";
                                    } elseif($respon->taxation_service == "9"){ 
                                        echo "Personal Property Tax (PPT)";
                                    } ?>
                            </td>
                            <td><button type="button" class="btn btn-success btn-sm" onclick="updateStatustax(0, {{ $respon->id }}, {{ $respon->employee_id }}, {{ $respon->clientid }})">OK</button></td>
                        </tr>
                        <?php $counter++; ?>
                    @endforeach
                    </tbody>
                </table>
                
            </div>
            
        </div>
    </div>
    
</div>
<?php } ?>

                    <div class="content-wrapper">



                     <section class="content">

                       <div class="boxes">

                        @if ( session()->has('success') )

         <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

         @endif

                        <div class="">

                            <div class="row main-box-bg">

                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">

                                    <div class="main-box">

                                        <div class="box1 aaa" style="border-top: none;margin-bottom: 2px;">                                      

                                            <h2 class="pull-left">{{count($clientresponsibility)}}</h2>

                                            <h3 class="pull-left"><span class="big-font">C</span>lient</h3>

                                        

                                            <div class="sidebar2" style="width:50%;height: 82px;">

                                                <h3 class="pull-left"> <span class="big-font">R</span>esponsibility</h3>                                                 

                                                <img src="https://financialservicecenter.net/public/images/1.png" style="width:70px;" alt="img" class="images-img">

                                            </div>


                                            <a href="{{url('fscemployee/employeeclientsetup')}}" class="btn btn-info information-btn">More info</a>

                                        </div>

                                    </div>

                                </div>
                                <?php 
                                    $alltask=DB::Table('tasks')->where('employeeid',Auth::user()->user_id)->where('status','=','0')->get()->count();
                                ?>
                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                    <div class="main-box">
                                        <div class="box2" style="margin-bottom: 2px;">
                                            <h2 class="pull-left">&nbsp;{{$alltask}}</h2>
                                            <h3 class="pull-left"><span class="big-font">W</span>ork</h3>
                                            <div class="sidebar2" style="width:50%;height: 82px;">
                                                <h3><span class="big-font">M</span>y Task</h3>                                
                                                <img src="https://financialservicecenter.net/public/images/desk_2.png" alt="img" style="width:70px;" class="images-img">
                                            </div>
                                            <a href="{{url('fscemployee/worknew')}}"><button type="button" class="btn btn-info information-btn2">More Info</button></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                    <div class="main-box third-box">
                                        <div class="box3" style="border-top: none;margin-bottom: 2px;">
                                            <div class="row">
                                                <div class="column">
                                                    <img src="https://financialservicecenter.net/public/images/mail.png" style="width:70px; height: 70px;margin-right:3%" alt="img" class="images-img">
                                                </div>
                                                <div class="column">
                                                    <a href="{{url('fscemployee/sendmessage')}}" style="color:white;">
                                                        <h5 style="float:right;margin-right:25px  !important;margin-top:3px !important;text-align:right;">
                                                            <div class="big-font" style="font-weight:bold;font-size:35px !important;"> <?php 
                                                            $msg2_internal=DB::table('msgs')->where('send',1)
                                                            ->where('status',2)
                                                            ->where('message_type','inernal_message')
                                                            ->where('employeeid',Auth::user()->user_id)
                                                            /*->where(
                                                            function($query) {
                                                            return $query
                                                                            // ->where('status1', '!=', 'Done')
                                                            ->orWhere('status1', '=', "");
                                                        })*/
                                                            ->count();
                                                            ?>
                                                            {{$msg2_internal}} </div>
                                                            <div><span style="font-size:20px !important;">Message</span><span><br>(Internal)</span></div>
                                                        </h5>
                                                    </a>
                                                </div>
                                                <div class="column">
                                                    <h5 style="float:right;margin-right:25px !important;margin-top:3px !important;text-align:right;">
                                                        <div class="big-font" style="font-weight:bold;font-size:35px !important;">|</div>
                                                        <div class="big-font" style="font-weight:bold;font-size:35px !important;">|</div>
                                                    </h5>
                                                </div>
                                                <div class="column">
                                                    <a href="{{url('fscemployee/sendmessage')}}" style="color:white;">
                                                    <h5 style="float:right;margin-right:25px;margin-top:3px !important;text-align:right;" class="Div_Message">
                                                        <div class="big-font" style="font-weight:bold;font-size:35px !important;"><?php 
                                                                // $msg2=DB::table('msgs')->where('send', '=', 1)->where('status', '=', 2)->where('status1', '=', '')->orWhere('status1','!=','Done')->where('message_type', '=', 'external_message')->where('employeeid',Auth::user()->user_id)->count();
                                                        $msg2=DB::table('msgs')->where('send', '=', 1)
                                                        ->where('status', '=', 2)
                                                        ->where('message_type', '=', 'external_message')
                                                        ->where('employeeid',Auth::user()->user_id)
                                                        ->where(
                                                        function($query) {
                                                        return $query
                                                                    // ->where('status1', '!=', 'Done')
                                                        ->orWhere('status1', '=', "");
                                                        })
                                                        ->count();
                                                        ?>
                                                            {{$msg2}}</div>
                                                            <div><span style="font-size:20px;" class="Col4Font">Message</span><span><br>(External)</span></div>
                                                        </h5>
                                                    </a>
                                                </div>
                                            </div>

                                            <a href="{{url('fscemployee/sendmessage')}}" class="btn btn-info information-btn">More info</a>

                                            <style>.ms{display:none !important}</style>

                                        </div>
                                    </div>
                                </div>

                                    <?php $clientemployee= DB::table('client_employee')->where('status',1)->count();?>

                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">

                                    <div class="main-box fourth-box">

                                        <div class="box1 aaa" style="margin-bottom: 2px;">



                                            <h2 class="pull-left"><?=$clientemployee?></h2>

                                            <h3 class="pull-left"><span class="big-font">C</span>lient</h3>

                                            <div class="sidebar2" style="width:50%;height: 82px;">

                                                <h3 class="pull-left"> <span class="big-font">E</span>mployee</h3>

                                                <!--<h3 class="no-m-l"><span class="big-font">E</span>mployee</h3>-->

                                                <!--<img src="https://financialservicecenter.net/public/images/1.png" alt="img" class="images-img">-->

                                                <img src="https://financialservicecenter.net/public/images/desk_audience.png" style="width:70px;" alt="img" class="images-img">

                                            </div>

                                            <a href="{{url('fscemployee/employees')}}" class="btn btn-info information-btn3">More info</a>



                                        </div>

                                    </div>

                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                    <div class="main-box">
                                        <div class="box2" style="border-top: none;margin-bottom: 2px;">
                                         <?php 
                          
                          $p1=0;
                          $p2=0;
                          $p3=0;
                          $p4=0;
                          $p5=0;
                          $p6=0;
                          $p7=0;
                          $p8=0;
                          
                        
                            foreach($totalworktodo as $worktodonew)
                            {
                                if(date('Y',strtotime($worktodonew->worknew_duedate))<=date('Y')){
                                if(!empty($worktodonew->ac_end_year))
                                {
                                    $enddate=$worktodonew->ac_end_month.'-'.$worktodonew->ac_end_year;
                                }else{
                                    $enddate='';
                                }
                      
                                if($worktodonew->service_id=='10')
                                      { 
                                        // echo "hi";
                                         
                              }else if($worktodonew->service_id=='7')
                              {
    
                                          $birtenddate=DB::table('client_to_taxation')->where('clientid',$worktodonew->clientid)->where('taxation_service',$worktodonew->service_id)->first();
                                          if ($birtenddate) {
                                          $ac_end_year=$birtenddate->tax_service_final_year;
                                          } else {
                                          $ac_end_year = '';
                                          }
                                          $worktodoyear=$worktodonew->worktodoyear;
                                        
                                        if(!empty($ac_end_year))
                                        {
                                          if($worktodoyear < $ac_end_year)
                                          {
                                            $p8++;
                                          }
                                        }else{
                                          $p8++;
                                        }
                              }else if($worktodonew->service_id=='6')
                              {

                                          $birtenddate=DB::table('client_to_taxation')->where('clientid',$worktodonew->clientid)->where('taxation_service',$worktodonew->service_id)->first();
                                          
                                          $ac_end_year=$birtenddate->tax_service_final_year;
                                          $worktodoyear=$worktodonew->worktodoyear;
                                        
                                        if(!empty($ac_end_year))
                                        {
                                          if($worktodoyear < $ac_end_year)
                                          {
                                            $p2++;
                                          }
                                        }else{
                                          $p2++;
                                        }
                              }else if($worktodonew->service_id=='9')
                                  { 
                                      $birtenddate=DB::table('client_to_taxation')->where('clientid',$worktodonew->clientid)->where('taxation_service',$worktodonew->service_id)->first();
                                  
                                        $ac_end_year=$birtenddate->tax_service_final_year;
                                        $worktodoyear=$worktodonew->worktodoyear-1;
                                        if(!empty($ac_end_year))
                                        {
                                          if($worktodoyear < $ac_end_year)
                                          {
                                            $p3++;
                                          }
                                        }else{
                                            $p3++;
                                        }
                                  }elseif($worktodonew->service_id=='3')
                                  { 
                                      
                                        $date = date('M-Y', strtotime('-1 month', strtotime($worktodonew->worknew_duedate)));
                                      
                                        $birtenddatecom=DB::table('client_to_taxation')->where('clientid',$worktodonew->clientid)->where('taxation_service',$worktodonew->service_id)->first();
                                        $endmonth=$birtenddatecom->tax_service_final_month;
                                        $endyear=$birtenddatecom->tax_service_final_year;
                                        $endservcom=$endmonth.'-'.$endyear;
                                        // echo $endservcom;
                                        if(!empty($endyear))
                                        {
                                          if(strtotime($endservcom) >= strtotime($date))
                                          {
                                            $p4++;
                                          }
                                        }else{
                                            $p4++;
                                        }
                                  }
                                  elseif($worktodonew->service_id=='1')
                                  { 
                                      
                                        $date = date('M-Y', strtotime('-1 month', strtotime($worktodonew->worknew_duedate)));
                                      
                                        $birtenddatecom=DB::table('client_to_taxation')->where('clientid',$worktodonew->clientid)->where('taxation_service',$worktodonew->service_id)->first();
                                        $endmonth=$birtenddatecom->tax_service_final_month;
                                        $endyear=$birtenddatecom->tax_service_final_year;
                                        $endservcom=$endmonth.'-'.$endyear;
                                        // echo $endservcom;
                                        if(!empty($endyear))
                                        {
                                        if(strtotime($endservcom) >= strtotime($date))
                                        {
                                            $p5++;
                                        }
                                        }else{
                                            $p5++;
                                        }
                                  }
                                    elseif($worktodonew->service_id=='2')
                                  { 
                                      
                                        $date = date('M-Y', strtotime('-1 month', strtotime($worktodonew->worknew_duedate)));
                                    
                                        $birtenddatecom=DB::table('client_to_taxation')->where('clientid',$worktodonew->clientid)->where('taxation_service',$worktodonew->service_id)->first();
                                        $endmonth=$birtenddatecom->tax_service_final_month;
                                        $endyear=$birtenddatecom->tax_service_final_year;
                                        $endservcom=$endmonth.'-'.$endyear;
                                        // echo $endservcom;
                                        if(!empty($endyear))
                                        {
                                          if(strtotime($endservcom) >= strtotime($date))
                                          {
                                            $p6++;
                                          }
                                        }else{
                                            $p6++;
                                        }
                                  }else
                                  {
                                   
                                    if(isset($worktodonew->formation_date) && $worktodonew->formation_date !='' ){
                              
                                      $cliencorpardsd= DB::table('client_formation')->where('client_id',$worktodonew->clientid)->orderBy('id', 'DESC')->get();
                                      $allyear = [];
                                      foreach($cliencorpardsd as $cliencorpar)
                                      {
                                        
                                              $splitValues = explode(',', $cliencorpar->formation_yearvalue);
                                              $allyear = array_merge($allyear, $splitValues);

                                      }
                                    
                                      $completeyear=(int)date('Y', strtotime($worktodonew->worknew_duedate));
                                        if (in_array($completeyear, $allyear))
                                        {
                                        }else{
                                          $p7++; 
                                        }
                                    } 
                                  }        
                                }         
                            } 
                 
                        $totalwork=$p1+$p2+$p3+$p4+$p5+$p6+$p7+$p8;
                    ?>
                                            <h2 class="pull-left"><?=$totalwork?></h2>
                                            <h3 class="pull-left"><span class="big-font">W</span>ork</h3>
                                            <div class="sidebar2" style="width:50%;height: 82px;">
                                                <h3><span class="big-font">T</span>o Do</h3>                                
                                                <img src="https://financialservicecenter.net/public/images/Work to Do-04.png" style="width:70px;" alt="img" class="images-img">
                                            </div>
                                            <a href="{{url('fscemployee/fschowtodo?page=1')}}" class="btn btn-info information-btn">More info</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                    <div class="main-box third-box">
                                        <div class="box3" style="border-top: none;margin-bottom: 2px;">
                                            <h2>&nbsp;0</h2>
                                            <h3><span class="big-font">C</span>ontact Us</h3>
                                            <img src="https://financialservicecenter.net/public/images/desk_telephone.png" style="width:90px;" alt="img" class="images-img">
                                            <a href="#" class="btn btn-info information-btn">More info</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                    <div class="main-box submission-box">
                                        <div class="box1 aaa" style="border-top: none;margin-bottom: 2px;">
                                            <?php 
                                                $reqiremnet_count=DB::table('tbl_requirements')->where('requirement_status','=',"1")->where('moved_to_work_status','=','0')->count();
                                                ?>
                                                <h2 class="pull-left"><?php echo  $reqiremnet_count?></h2>
                                                        <h3 class="pull-left"><span class="big-font">C</span>lient</h3>                                     
                                                        <div class="sidebar2" style="width:50%;height: 82px;">
                                                            <h3 class="pull-left"> <span class="big-font">S</span>ubmission</h3>                                            
                                                            <img src="https://financialservicecenter.net/public/images/submit(1).png" style="width:70px;margin-right: -4%;" alt="img" class="images-img">
                                                        </div>
                                            <a href="{{url('fscemployee/submissionrequest')}}" class="btn btn-info information-btn">More info</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                    @if($totalresponsibilitynew>0)
                                    <div class="gif">
                                        <img src="https://financialservicecenter.net/public/dashboard/images/newimage.gif" alt="" class="img-responsive">
                                    </div>
                                    @else

                                    @endif



                                    <div class="main-box">

                                        <div class="box2" style="border-top: none;margin-bottom: 2px;">
                                            <h2 class="pull-left"><?php echo $totalresponsibility;?></h2>
                                            <h3 class="pull-left"><span class="big-font">W</span>ork</h3>
                                            <div class="sidebar2" style="width:50%;height: 82px;">
                                                <h3><span class="big-font">R</span>esponsibility</h3>                                
                                                <img src="https://financialservicecenter.net/public/images/desk_telephone.png" style="width:70px;" alt="img" class="images-img">
                                            </div>

                                            <a href="{{url('fscemployee/resposibilty')}}" class="btn btn-info information-btn">More info</a>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                                    <div class="main-box third-box">
                                        <div class="box3" style="margin-bottom: 2px;">
                                            <h2>&nbsp;0</h2>
                                            <!-- E</span>xtra-->
                                            <h3><span class="big-font">?</h3>
                                            <img src="https://financialservicecenter.net/public/images/desk_man.png" style="width:60px;" alt="img" class="images-img">
                                            <a href="{{url('fscemployee/employeeprofile')}}?tab=0" class="btn btn-info information-btn3">More info</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
      <?php 



      $ctax1 = array();

      foreach ($clientttaxation as $ctax) {

        $ctax1[] = $ctax->taxation_service;

    } 





    $c_license = array();

    foreach ($clienttlicenses as $c_lic) {

        $c_license[] = $c_lic->licenseid;

    }



    $arrc = array();

    foreach ($clientoriginal as $corg) {

        $arrc[] = $corg->client_id;

    }



    $tax_thisyear=date('Y')-1;



    $remindertotalcount = 0;

         //Reminder taxtion count

    foreach($taxtitles as $taxx)

    {

       if(in_array($taxx->id,$ctax1))

       {

        $commonone1 = DB::table("client_worknew as t1")->select("t1.work_month","t2.due_date_2", "t2.due_date", "t2.filename as filename", "t2.type_form1", "t2.type_form", "t1.work_year", "t1.clientid as ccid", "t2.personalstatus", "t3.firstName", "t3.middleName", "t3.lastName", "t3.employee_id", "t2.company_name", "t2.federalstax", "t2.first_name", "t2.middle_name", "t2.last_name", "t2.status as status1", "t2.business_id", "t1.id", "t2.id as ids", "t1.worknew_duedate as expiredate", "t1.clientlicenceid as status")

        ->Join('commonregisters as t2', function ($join) {

            $join->on('t2.id', '=', 't1.clientid');

        })

        ->leftJoin('employees as t3', function ($join) {

            $join->on('t3.employee_id', '=', 't1.worknew_emp');

        })

        ->where('t1.lic_rnw_status', '=', '0')

        ->where('t1.lic_rnw_status', '=', '0')

        ->where('t1.worknew_category', '=', '2')

        ->where('t1.clientlicenceid',$taxx->id)

        ->where('t3.employee_id',$employee_id)

        ->where('t2.status', '=', 'Active')

        ->groupBy('t1.id')

        ->orderBy('t2.filename', 'asc')

        ->orderBy('t1.worknew_duedate', 'asc')

        ->get();

        foreach ($commonone1 as $taxfederal1) 

        {

         //    if ($taxfederal1->status == $taxx->id) 

         //    {

         //        if (isset($taxfederal1->expiredate) != '' && isset($taxfederal1->expiredate) != null) {

         //            $exp_date = date('M-d-Y', strtotime("-30 days", strtotime($taxfederal1->expiredate)));

         //            $exp_dates = strtotime($exp_date);

         //            $notifyexp_date = date('M-d-Y', strtotime("-10 days", strtotime($taxfederal1->expiredate)));

         //            $notifyexp_dates = strtotime($notifyexp_date);

         //            $today = date('M-d-Y');

         //            $match_today = strtotime($today);

         //            if ($match_today >= $exp_dates && $match_today <= $notifyexp_dates) {



         //                if($taxfederal1->type_form!='')

         //                {

         //                 $remindertotalcount++;

         //             }





         //         }

         //     }

         // }



         if ($taxfederal1->status == $taxx->id) 

         {



           $liccoamser = DB::table("client_to_license as cl1")->select('cl1.client_id','l2.filling_require','l2.filling_frequency','l2.filling_expire_day','l2.filling_expiry_month')

           ->Join('license as l2', function ($join) {

            $join->on('l2.id', '=', 'cl1.licenseid');

        })

           ->where('cl1.client_id',$taxfederal1->ccid)->where('l2.filling_require','=','Yes')->where('l2.id','=','2')->get();

           $countliccoamser=count($liccoamser);

           if($taxfederal1->status=='3' && $countliccoamser==0)

           {

           }

           else

           {

            if (isset($taxfederal1->expiredate) && $taxfederal1->expiredate != null && $taxfederal1->expiredate != '0000-00-00') {

             $today = date('M-d-Y');

             $match_today = strtotime($today);

             if($taxfederal1->status=='3')

             {

              $taxmonth= date('m',strtotime($taxfederal1->expiredate));

              $exp_date = date("Y-m-d", strtotime(date('Y').'-'.$taxmonth.'-1'));

              $startdate = strtotime($exp_date);

              $notifyexp_date = date("Y-m-t", $startdate);

              $remindeexp_date = date('M-d-Y', strtotime($taxfederal1->expiredate));

              $exp_dates = strtotime($exp_date);

              $notifyexp_dates = strtotime($notifyexp_date);

              $remindeexp_dates = strtotime($remindeexp_date);

              $checkremindertax=$match_today >= $exp_dates && $match_today <= $remindeexp_dates;

          }

          else

          {

            $exp_date = date('M-d-Y', strtotime("-30 days", strtotime($taxfederal1->expiredate)));

            $notifyexp_date = date('M-d-Y', strtotime("-10 days", strtotime($taxfederal1->expiredate)));



            $exp_dates = strtotime($exp_date);

            $notifyexp_dates = strtotime($notifyexp_date);

            $checkremindertax = $match_today >= $exp_dates && $match_today <= $notifyexp_dates;

        }



        if($checkremindertax) {



          $remindertotalcount++;



      }

  }

}

}

}

}

}

    //Reminder filling and licence count

foreach($licenses_file_requirement as $license)

{

    if(in_array($license->id,$c_license))

    {

        $commonclients = DB::table("client_to_license as t1")->select("t1.client_id as ccid","t1.licensestatus","t2.filename", "t2.company_name", "t2.business_name", "t2.id","t2.first_name", "t2.middle_name", "t2.last_name", "t2.business_id","t1.licenseid as lic_id","t1.lic_service_year as lic_service_year","t1.lic_service_month as lic_service_month","t1.lic_service_day as lic_service_day","t4.worknew_emp") 

        ->leftJoin('commonregisters as t2', function ($join) {

            $join->on('t2.id', '=', 't1.client_id');

        })

        ->Join('client_licenses as t3', function ($join) {

            $join->on('t3.client_id', '=', 't2.id')->on('t3.licenseid', '=', 't1.licenseid');

        })

        ->Join('client_worknew as t4', function ($join) {

            $join->on('t2.id', '=', 't4.clientid')->on('t4.clientlicenceid', '=', 't1.licenseid')->on('t4.clientid', '=', 't1.client_id');

        })

        ->Join('license as lic', function ($join) {

            $join->on('lic.id', '=', 't1.licenseid');

        })

        ->where('t1.licensestatus','=','Yes')

        ->where('t4.worknew_emp','=',$employee_id)

        ->where('t1.licenseid','=',$license->id)

        ->where('t4.lic_rnw_status','=','0')

        ->where('t4.worknew_category','=','7')

        ->orderBy('filename', 'asc')->get();





        foreach($commonclients as $lic)

        {

            if($lic->lic_id == $license->id && $lic->licensestatus == 'Yes')

            {

                if($license->customizedate==1)

                {

                    $license_expiry_date = $lic->lic_service_year.'-'.$lic->lic_service_month.'-'.$lic->lic_service_day;

                }

                else

                {

                    $license_expiry_date = $lic->lic_service_year.'-'.$license->expiry_month.'-'.$license->expire_day;



                }

                $exp_date = date('M-d-Y', strtotime("-30 days", strtotime($license_expiry_date)));

                $notifyexp_date = date('M-d-Y', strtotime("-10 days", strtotime($license_expiry_date)));

                $exp_dates = strtotime($exp_date);

                $notifyexp_dates = strtotime($notifyexp_date);

                $today = date('M-d-Y');

                $match_today = strtotime($today);

                if ($match_today >= $exp_dates && $match_today <= $notifyexp_dates) 

                {

                   $remindertotalcount++;

               }

           }

       }

   }

}



         $commonone1 = DB::table("client_worknew as t1")->select("t2.due_date_2","t1.work_month",'t1.worknew_emp','t2.formation_date',"t2.due_date", "t2.filename as filename", "t2.type_form1", "t2.type_form", "t1.work_year", "t1.clientid as ccid", "t2.personalstatus", "t2.company_name", "t2.federalstax", "t2.first_name", "t2.middle_name", "t2.last_name", "t2.status as status1", "t2.business_id", "t1.id", "t2.id as ids", "t1.worknew_duedate as expiredate", "t1.clientlicenceid as status","t1.regarding as regarding","t1.worknew_duedate as worknew_duedate")
                     ->leftJoin('commonregisters as t2', function ($join) {
                      $join->on('t2.id', '=', 't1.clientid');
                   })
                     ->where('t1.corporation_renewal_status', '=', '0')
                     ->where('t1.worknew_category', '=', '23')
                     ->where('t2.formation_date', '!=','')
                      ->where('t1.worknew_emp','=',$employee_id)
                     ->where('t2.status', '=', 'Active')
                     ->orderBy('t2.filename', 'asc')
                     ->orderBy('t1.worknew_duedate', 'asc')
                     ->get();
                     $cntlic1= count($commonone1);
                     ?>

                     <?php
                     $cnts = 1;
                     $total_sos_reminder=0;
                     if(count($commonone1)>0){


                        /*SOS warning Count  Start*/

                        foreach($commonone1 as $sos_data){
                           $currentyear= date('Y');
                           $sos_renewal_date= date('Y').'-04-01';
                           $sos_duedate= $sos_data->worknew_duedate;
                           $exp_date = date('M-d-Y', strtotime("-30 days", strtotime($sos_duedate)));
                           $notifyexp_date = date('M-d-Y', strtotime("-10 days", strtotime($sos_duedate)));
                           $exp_dates = strtotime($exp_date);
                           $notifyexp_dates = strtotime($notifyexp_date);
                           $today = date('M-d-Y');
                           $match_today = strtotime($today);

                           if($match_today >= $exp_dates && $match_today <= $notifyexp_dates)
                           {
                              $remindertotalcount++;
                           }
                        }
                     }

                      $commononenewadmincountR = DB::table("client_worknew as t1")->select("t1.work_month",'t1.worknew_emp', "A2.due_date1 as due_date", "A2.id as filename", "A2.id as business_id", "t1.work_year", "t1.clientid as ccid", "A2.name as first_name","A2.company_name", "t1.id", "t1.worknew_duedate as expiredate",'t1.adminid as t1_adminid', "t1.clientlicenceid as status","t1.regarding as regarding","t1.worknew_duedate as worknew_duedate",'t1.worknew_emp as worknew_emp')
                  ->leftjoin('admins as A2', function ($join) {
                     $join->on('A2.id', '=', 't1.adminid');
                  })
                  ->where('t1.adminid', '=', '1')
                  ->where('t1.corporation_renewal_status', '=', '0')
                  ->where('t1.worknew_emp','=',$employee_id)
                  ->where('t1.worknew_category', '=', '23')
                  ->orderBy('t1.worknew_duedate', 'asc')
                  ->get();

                   if(count($commononenewadmincountR)>0){
                        foreach($commononenewadmincountR as $sos_data){
                           $currentyear= date('Y');
                           $sos_renewal_date= date('Y').'-04-01';
                           $sos_duedate= $sos_data->worknew_duedate;
                           $exp_date = date('M-d-Y', strtotime("-30 days", strtotime($sos_duedate)));
                           $notifyexp_date = date('M-d-Y', strtotime("-10 days", strtotime($sos_duedate)));
                           $exp_dates = strtotime($exp_date);
                           $notifyexp_dates = strtotime($notifyexp_date);
                           $today = date('M-d-Y');
                           $match_today = strtotime($today);

                           if($match_today >= $exp_dates && $match_today <= $notifyexp_dates)
                           {
                              $remindertotalcount++;
                           }
                        }
                     }
           



//total notification count

//notification taxation count

$total_notification_count = 0;

foreach($taxtitles as $taxx)

{

   if(in_array($taxx->id,$ctax1))

   {

     $commonone1 = DB::table("client_worknew as t1")->select("t1.work_month","t2.due_date_2", "t2.due_date", "t2.filename as filename", "t2.type_form1", "t2.type_form", "t1.work_year", "t1.clientid as ccid", "t2.personalstatus", "t3.firstName", "t3.middleName", "t3.lastName", "t3.employee_id", "t2.company_name", "t2.federalstax", "t2.first_name", "t2.middle_name", "t2.last_name", "t2.status as status1", "t2.business_id", "t1.id", "t2.id as ids", "t1.worknew_duedate as expiredate", "t1.clientlicenceid as status")

     ->Join('commonregisters as t2', function ($join) {

        $join->on('t2.id', '=', 't1.clientid');

    })

     ->leftJoin('employees as t3', function ($join) {

        $join->on('t3.employee_id', '=', 't1.worknew_emp');

    })

     ->where('t1.lic_rnw_status', '=', '0')

     ->where('t1.worknew_category', '=', '2')

     ->where('t1.clientlicenceid', '=',$taxx->id)

     ->where('t3.employee_id', '=',$employee_id)

     ->where('t2.status', '=', 'Active')

     ->groupBy('t1.id')

     ->orderBy('t2.filename', 'asc')

     ->orderBy('t1.worknew_duedate', 'asc')

     ->get();

     foreach ($commonone1 as $taxfederal1) {

         if ($taxfederal1->status == $taxx->id) {

           $liccoamser = DB::table("client_to_license as cl1")->select('cl1.client_id','l2.filling_require','l2.filling_frequency','l2.filling_expire_day','l2.filling_expiry_month')

           ->Join('license as l2', function ($join) {

              $join->on('l2.id', '=', 'cl1.licenseid');

          })

           ->where('cl1.client_id',$taxfederal1->ccid)->where('l2.filling_require','=','Yes')->where('l2.id','=','2')->get();

           $countliccoamser=count($liccoamser);

           /*if($taxfederal1->status=='3' && $countliccoamser==0)

           {

           }

           else

           {*/

               if (isset($taxfederal1->expiredate) && $taxfederal1->expiredate != null && $taxfederal1->expiredate != '0000-00-00') {

                  $notifyexp_date = date('M-d-Y', strtotime("-10 days", strtotime($taxfederal1->expiredate)));

                  $warningexp_date = date('M-d-Y', strtotime("-2 days", strtotime($taxfederal1->expiredate)));

                  $notifyexp_dates = strtotime($notifyexp_date);

                  $warningexp_dates = strtotime($warningexp_date);



                  $today = date('M-d-Y');

                  $match_today = strtotime($today);



                  if ($match_today > $notifyexp_dates && $match_today <= $warningexp_dates)

                  {





                      $total_notification_count++;



                  }

              }

          //}

      }

  }

}

}

// total licence and filling count

foreach($licenses as $license)

{

    if(in_array($license->id,$c_license))

    {

        $commonclients = DB::table("client_to_license as t1")->select("t1.client_id as ccid","t1.licensestatus","t2.filename", "t2.company_name", "t2.business_name", "t2.id","t2.first_name", "t2.middle_name", "t2.last_name", "t2.business_id","t1.licenseid as lic_id","t1.lic_service_year as lic_service_year","t1.lic_service_month as lic_service_month","t1.lic_service_day as lic_service_day","t4.worknew_emp") 

        ->leftJoin('commonregisters as t2', function ($join) {

            $join->on('t2.id', '=', 't1.client_id');

        })

        ->Join('client_licenses as t3', function ($join) {

            $join->on('t3.client_id', '=', 't2.id')->on('t3.licenseid', '=', 't1.licenseid');

        })

        ->Join('client_worknew as t4', function ($join) {

            $join->on('t2.id', '=', 't4.clientid')->on('t4.clientlicenceid', '=', 't1.licenseid')->on('t4.clientid', '=', 't1.client_id');

        })

        ->Join('license as lic', function ($join) {

            $join->on('lic.id', '=', 't1.licenseid');

        })

        ->where('t1.licensestatus','=','Yes')

        ->where('t4.worknew_emp','=',$employee_id)

        ->where('t1.licenseid','=',$license->id)

        ->where('t4.lic_rnw_status','=','0')

        ->where('t4.worknew_category','=','7')

        ->orderBy('filename', 'asc')->get();

        foreach($commonclients as $lic)

        {

           if($lic->lic_id == $license->id && $lic->licensestatus == 'Yes'){

            if($license->customizedate==1)

            {

                $license_expiry_date = $lic->lic_service_year.'-'.$lic->lic_service_month.'-'.$lic->lic_service_day;

            }

            else

            {

                $license_expiry_date = $lic->lic_service_year.'-'.$license->expiry_month.'-'.$license->expire_day;



            }

            $exp_date = date('M-d-Y', strtotime("-30 days", strtotime($license_expiry_date)));

            $notifyexp_date = date('M-d-Y', strtotime("-10 days", strtotime($license_expiry_date)));

            $warningexp_date = date('M-d-Y', strtotime("-2 days", strtotime($license_expiry_date)));

            $exp_dates = strtotime($exp_date);

            $notifyexp_dates = strtotime($notifyexp_date);

            $warningexp_dates = strtotime($warningexp_date);

            $today = date('M-d-Y');

            $match_today = strtotime($today);

            if ($match_today >= $notifyexp_dates && $match_today <= $warningexp_dates) 

            {

               $total_notification_count++;

           }

       }

   }

}

}

 $commonone1 = DB::table("client_worknew as t1")->select("t2.due_date_2","t1.work_month",'t1.worknew_emp','t2.formation_date', "t2.due_date", "t2.filename as filename", "t2.type_form1", "t2.type_form", "t1.work_year", "t1.clientid as ccid", "t2.personalstatus", "t2.company_name", "t2.federalstax", "t2.first_name", "t2.middle_name", "t2.last_name", "t2.status as status1", "t2.business_id", "t1.id", "t2.id as ids", "t1.worknew_duedate as expiredate", "t1.clientlicenceid as status","t1.regarding as regarding","t1.worknew_duedate as worknew_duedate")
               ->leftJoin('commonregisters as t2', function ($join) {
                 $join->on('t2.id', '=', 't1.clientid');
              })
               ->where('t1.corporation_renewal_status', '=', '0')
               ->where('t1.worknew_category', '=', '23')
               ->where('t2.formation_date', '!=','')
               ->where('t1.worknew_emp','=',$employee_id)
               ->where('t2.status', '=', 'Active')
               ->orderBy('t2.filename', 'asc')
               ->orderBy('t1.worknew_duedate', 'asc')
               ->get();
          
            if(count($commonone1)>0){
              foreach($commonone1 as $sos_data){

               $currentyear= date('Y');
               $sos_renewal_date= date('Y').'-04-01';
               $sos_duedate= $sos_data->worknew_duedate;
               $today = date('M-d-Y');
               $match_today=strtotime($today);    

               $exp_date = date('Y-m-d', strtotime("-30 days", strtotime($sos_duedate)));
               $notifyexp_date = date('Y-m-d', strtotime("-10 days", strtotime($sos_duedate)));
               $warningexp_date = date('M-d-Y', strtotime("-2 days", strtotime($sos_duedate)));
               $exp_dates = strtotime($exp_date);
               $notifyexp_dates = strtotime($notifyexp_date);
               $warningexp_dates = strtotime($warningexp_date);
                if ($match_today > $notifyexp_dates && $match_today <= $warningexp_dates)
                  {   
                      $total_notification_count++;
                  }

            }
            }

            $commononenewadmincountn = DB::table("client_worknew as t1")->select("t1.work_month",'t1.worknew_emp', "A2.due_date1 as due_date", "A2.id as filename", "A2.id as business_id", "t1.work_year", "t1.clientid as ccid", "A2.name as first_name","A2.company_name", "t1.id", "t1.worknew_duedate as expiredate",'t1.adminid as t1_adminid', "t1.clientlicenceid as status","t1.regarding as regarding","t1.worknew_duedate as worknew_duedate",'t1.worknew_emp as worknew_emp')
                  ->leftjoin('admins as A2', function ($join) {
                     $join->on('A2.id', '=', 't1.adminid');
                  })
                  ->where('t1.adminid', '=', '1')
                  ->where('t1.corporation_renewal_status', '=', '0')
                  ->where('t1.worknew_emp','=',$employee_id)
                  ->where('t1.worknew_category', '=', '23')
                  ->orderBy('t1.worknew_duedate', 'asc')
                  ->get();

                   if(count($commononenewadmincountn)>0){
                     foreach($commononenewadmincountn as $sos_data){

                        $currentyear= date('Y');
                        $sos_renewal_date= date('Y').'-04-01';
                        $sos_duedate= $sos_data->worknew_duedate;
                        $today = date('M-d-Y');
                        $match_today=strtotime($today);    

                        $exp_date = date('Y-m-d', strtotime("-30 days", strtotime($sos_duedate)));
                        $notifyexp_date = date('Y-m-d', strtotime("-10 days", strtotime($sos_duedate)));
                        $warningexp_date = date('M-d-Y', strtotime("-2 days", strtotime($sos_duedate)));
                        $exp_dates = strtotime($exp_date);
                        $notifyexp_dates = strtotime($notifyexp_date);
                        $warningexp_dates = strtotime($warningexp_date);
                        if ($match_today > $notifyexp_dates && $match_today <= $warningexp_dates)
                           {   
                              $total_notification_count++;
                           }

                     }
                  }




//echo $employee_usr_id;

//total warning count

$total_warning_total=0;

foreach($taxtitles as $taxx)

{ 

  if(in_array($taxx->id,$ctax1))

  {

   $commonone1 = DB::table("client_worknew as t1")->select("t1.work_month","t2.due_date_2", "t2.due_date", "t2.filename as filename", "t2.type_form1", "t2.type_form", "t1.work_year", "t1.clientid as ccid", "t2.personalstatus", "t3.firstName", "t3.middleName", "t3.lastName", "t3.employee_id", "t2.company_name", "t2.federalstax", "t2.first_name", "t2.middle_name", "t2.last_name", "t2.status as status1", "t2.business_id", "t1.id", "t2.id as ids", "t1.worknew_duedate as expiredate", "t1.clientlicenceid as status","t6.tax_acc_checkby","t6.employee_id as empid")

   ->Join('commonregisters as t2', function ($join) {

    $join->on('t2.id', '=', 't1.clientid');

})

   ->leftJoin('employees as t3', function ($join) {

    $join->on('t3.employee_id', '=', 't1.worknew_emp');

})

   ->leftjoin('client_to_taxation as t6','t6.clientid','=','t1.clientid','t6.taxation_service','=','t1.clientlicenceid','t1.worknew_category','=','2')

   ->where('t1.lic_rnw_status', '=', '0')

   ->where('t1.worknew_category', '=', '2')

   ->where('t1.clientlicenceid',$taxx->id)

   ->where('t3.employee_id',$employee_id)

  // ->orWhere('t6.tax_acc_checkby', '=',$employee_usr_id)

   ->where('t2.status', '=', 'Active')

   ->groupBy('t1.id')

   ->orderBy('t2.filename', 'asc')

   ->orderBy('t1.worknew_duedate', 'asc')

   ->get();

  // echo $employee_id;

   //echo $commonone1;die;

   foreach($commonone1 as $taxfederal1) 

   { 



       if ($taxfederal1->status == $taxx->id) 

       {

        if (isset($taxfederal1->expiredate) && $taxfederal1->expiredate != null && $taxfederal1->expiredate != '0000-00-00') 

        {

         $getresponsible_person = DB::table('client_taxfederal')->where('client_id','=',$taxfederal1->ccid)->where('taxation_serviceid','=',$taxfederal1->status)->where('federalsyear','=',$tax_thisyear)->count();

         $exp_date=date('M-d-Y',strtotime("-2 days",strtotime($taxfederal1->expiredate)));

         $totlexp_date = date('M-d-Y', strtotime("0 days", strtotime($taxfederal1->expiredate)));

         $exp_dates=strtotime($exp_date);

         $totalexp_dates=strtotime($totlexp_date);



         $today = date('M-d-Y');

         $match_today=strtotime($today);



         if($taxfederal1->status=='3')

         {



           $month_start_date = date("M-d-Y", strtotime(date('Y').'-'.date('m').'-1'));

           $month_start_dates = strtotime($month_start_date);



           $month_end_date = date("M-t-Y", $month_start_dates);

           $month_end_dates = strtotime($month_end_date);



           $tax_due_date = date('M-d-Y', strtotime($taxfederal1->work_year.'-'.$taxfederal1->work_month.'-'.date('d',strtotime($taxfederal1->expiredate))));

           $tax_due_dates = strtotime($tax_due_date);

           $tax_date = date('M-d-Y', strtotime($taxfederal1->expiredate));

           $tax_dates = strtotime($tax_date);



           $checkremindertax = $match_today > $tax_due_dates && $month_end_dates > $tax_dates;

       }

       else

       {

        $exp_date=date('M-d-Y',strtotime("-2 days",strtotime($taxfederal1->expiredate)));

        $totlexp_date = date('M-d-Y', strtotime("0 days", strtotime($taxfederal1->expiredate)));

        $exp_dates=strtotime($exp_date);

        $totalexp_dates=strtotime($totlexp_date);

        $checkremindertax = $match_today > $exp_dates;

    }



    if($checkremindertax)

    {



      if($getresponsible_person==0)

      {

        $date = date('M-Y', strtotime('-1 month', strtotime($taxfederal1->expiredate)));
                                   
        $birtenddatecom=DB::table('client_to_taxation')->where('clientid',$taxfederal1->ccid)->where('taxation_service',$taxfederal1->status)->first();
        $endmonth=$birtenddatecom->tax_service_final_month;
        $endyear=$birtenddatecom->tax_service_final_year;
        $endservcom=$endmonth.'-'.$endyear;
        // echo $endservcom;
        if(!empty($endyear))
        {
            if(strtotime($endservcom) >= strtotime($date))
            { 
                $total_warning_total++;
                    
            }
        }else{
            $total_warning_total++;
        }



      }



  }      

}

}

}

}

}

foreach($licenses as $license)

{

    if(in_array($license->id,$c_license))

    {

        $commonclients = DB::table("client_to_license as t1")->select("t1.client_id as ccid","t1.licensestatus","t2.filename", "t2.company_name", "t2.business_name", "t2.id","t2.first_name", "t2.middle_name", "t2.last_name", "t2.business_id","t1.licenseid as lic_id","t1.lic_service_year as lic_service_year","t1.lic_service_month as lic_service_month","t1.lic_service_day as lic_service_day","t4.worknew_emp") 

        ->leftJoin('commonregisters as t2', function ($join) {

            $join->on('t2.id', '=', 't1.client_id');

        })

        ->Join('client_licenses as t3', function ($join) {

            $join->on('t3.client_id', '=', 't2.id')->on('t3.licenseid', '=', 't1.licenseid');

        })

        ->Join('client_worknew as t4', function ($join) {

            $join->on('t2.id', '=', 't4.clientid')->on('t4.clientlicenceid', '=', 't1.licenseid')->on('t4.clientid', '=', 't1.client_id');

        })

        ->Join('license as lic', function ($join) {

            $join->on('lic.id', '=', 't1.licenseid');

        })

        ->where('t1.licensestatus','=','Yes')

        ->where('t4.worknew_emp','=',$employee_id)

        ->where('t1.licenseid','=',$license->id)

        ->where('t4.lic_rnw_status','=','0')

        ->where('t4.worknew_category','=','7')

        ->orderBy('filename', 'asc')->get();



        if(!empty($commonclients)){

            foreach($commonclients as $lic)

            {

            //echo "<pre>";print_r($lic);

             if($lic->lic_id == $license->id && $lic->licensestatus == "Yes"){

                if($license->customizedate==1)

                {

                    $license_expiry_date = $lic->lic_service_year.'-'.$lic->lic_service_month.'-'.$lic->lic_service_day;

                }

                else

                {

                    $license_expiry_date = $lic->lic_service_year.'-'.$license->expiry_month.'-'.$license->expire_day;



                }

                $exp_date = date('M-d-Y', strtotime("-2 days", strtotime($license_expiry_date)));

                $totlexp_date = date('M-d-Y', strtotime("0 days", strtotime($license_expiry_date)));

                $exp_dates = strtotime($exp_date);

                $totalexp_dates = strtotime($totlexp_date);

                $today = date('M-d-Y');

                $match_today = strtotime($today);

                $thisyear = date('Y')+1;





                if ($match_today > $exp_dates) {





            //      $getregarding= $license->licensename.' Lic. Ren.';

            //      $getresponsible_person = DB::table('client_worknew')->where('worknew_emp','=',$lic->worknew_emp)->where('regarding','=',$getregarding)->where('worknew_type','=','Renewal License')->get();



            //      $responsible_personid = "";

            //      $responsible_lic_status = 0;

            //      if(!empty($getresponsible_person))

            //      {

            //         foreach ($getresponsible_person as $value) {



            //          $responsible_personid = $value->worknew_emp;

            //          $responsible_lic_status = $value->lic_rnw_status;

            //      }

            //  }



            //  if($responsible_lic_status==0)

            //  {

            //     $total_warning_total++;

            // }





                    $getregarding= $license->licensename.' Lic. Ren.';



                    $getresponsible_person = DB::table('work_status_license')->where('client_id','=',$lic->ccid)->where('license_id','=',$license->id)->where('license_year','=',$thisyear)->get();



                    if(count($getresponsible_person)==0)

                    {



                        $total_warning_total++;

                    }







                }

            }

        }

    }



}

}

$commonresponsibility = DB::table('client_worknew')

->leftjoin('rules','rules.id','=','client_worknew.clientlicenceid')

->leftjoin('admins','admins.id','=','rules.created_by')

->leftjoin('employees','employees.employee_id','=','client_worknew.worknew_emp')

->select('rules.respon_type','rules.title','rules.title','admins.name','client_worknew.worknew_duedate','client_worknew.worknew_duedate','client_worknew.id as worktodoid','rules.id','employees.firstName','employees.lastName')

->where('worknew_emp', $employee_id)

->where('client_worknew.worknew_category','=','22')

->where('client_worknew.lic_rnw_status','=','0')

->orderBy('worknew_duedate', 'desc')

->get();

foreach($commonresponsibility as $res)

{

    $exp_date=date('M-d-Y',strtotime("-2 days",strtotime($res->worknew_duedate)));

    $totlexp_date = date('M-d-Y', strtotime("0 days", strtotime($res->worknew_duedate)));

    $exp_dates=strtotime($exp_date);

    $totalexp_dates=strtotime($totlexp_date);



    $today = date('M-d-Y');

    $match_today=strtotime($today);

    $thisyear = date('Y')+1;



     if($match_today >= $totalexp_dates) {

      $total_warning_total++;

   }

}

    $commonone1 = DB::table("client_worknew as t1")->select("t2.due_date_2","t1.work_month",'t1.worknew_emp', "t2.due_date", "t2.filename as filename", "t2.type_form1", "t2.type_form", "t1.work_year", "t1.clientid as ccid", "t2.personalstatus", "t2.company_name", "t2.federalstax", "t2.first_name", "t2.middle_name", "t2.last_name", "t2.status as status1", "t2.business_id", "t1.id", "t2.id as ids", "t1.worknew_duedate as expiredate", "t1.clientlicenceid as status","t1.regarding as regarding","t1.worknew_duedate as worknew_duedate")
            ->leftJoin('commonregisters as t2', function ($join) {
            $join->on('t2.id', '=', 't1.clientid');
        })
            ->where('t1.corporation_renewal_status', '=', '0')
            ->where('t1.worknew_category', '=', '23')
            ->where('t2.status', '=', 'Active')
              ->where('t2.formation_date', '!=','')
            ->where('t1.worknew_emp', $employee_id)
            ->orderBy('t2.filename', 'asc')
            ->orderBy('t1.worknew_duedate', 'asc')
            ->get();
            if(count($commonone1)>0){
                foreach($commonone1 as $sos_data){

                    $currentyear= date('Y');
                    $sos_renewal_date= date('Y').'-04-01';
                    $sos_duedate= $sos_data->worknew_duedate;
                    $today = date('M-d-Y');
                    $match_today=strtotime($today);    
                    $exp_date=date('Y-m-d',strtotime("-2 days",strtotime($sos_duedate)));
                    $exp_dates = strtotime($exp_date);
                
                    if($match_today > $exp_dates)
                        {
                    $total_warning_total++;
                }

            }
        }
    
                $commononenewadmincount = DB::table("client_worknew as t1")->select("t1.work_month", 't1.worknew_emp',"A2.due_date1 as due_date", "A2.id as filename", "A2.id as business_id", "t1.work_year", "t1.clientid as ccid", "A2.name as first_name","A2.company_name", "t1.id", "t1.worknew_duedate as expiredate",'t1.adminid as t1_adminid', "t1.clientlicenceid as status","t1.regarding as regarding","t1.worknew_duedate as worknew_duedate",'t1.worknew_emp as worknew_emp')
                  ->leftjoin('admins as A2', function ($join) {
                     $join->on('A2.id', '=', 't1.adminid');
                  })
                  ->where('t1.adminid', '=', '1')
                  ->where('t1.corporation_renewal_status', '=', '0')
                  ->where('t1.worknew_category', '=', '23')
                  ->where('t1.worknew_emp', $employee_id)
                  ->orderBy('t1.worknew_duedate', 'asc')
                  ->get();
                   if(count($commononenewadmincount)>0){
                           foreach($commononenewadmincount as $sos_data){

                              $currentyear= date('Y');
                              $sos_renewal_date= date('Y').'-04-01';
                              $sos_duedate= $sos_data->worknew_duedate;
                              $today = date('M-d-Y');
                              $match_today=strtotime($today);    
                              $exp_date=date('Y-m-d',strtotime("-2 days",strtotime($sos_duedate)));
                              $exp_dates = strtotime($exp_date);
                           
                              if($match_today > $exp_dates)
                                 {
                              $total_warning_total++;
                           }

                        }
                    }


$totalrnwcount=0;

?>

    <div class="row">

        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">

            <?php if($remindertotalcount>0){ ?>

                <div class="gif">

                    <img src="https://financialservicecenter.net/public/dashboard/images/newimage.gif" alt="" class="img-responsive">

                </div>

            <?php } ?>

            <div class="main-box">

                <div class="box2" style="margin-bottom: 2px;">

                    <a href="https://financialservicecenter.net/fscemployee/empfscemployeereminder" target="_blank" class="btn btn-info information-btn3" style="background-color: #00c0ef !important;padding: 0 20px; width:100%"><h4 style="font-size: 24px;line-height: 24px;float: left;"><?=$remindertotalcount?></h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">R</span>eminder</h3></a>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">

            <?php if($total_notification_count>0){ ?>

                <div class="gif">

                    <img src="https://financialservicecenter.net/public/dashboard/images/newimage.gif" alt="" class="img-responsive">

                </div>

            <?php } ?>

            <div class="main-box">

                <div class="box3" style="margin-bottom: 2px;background:#fa3e3e">

                    <a href="https://financialservicecenter.net/fscemployee/empfscemployeenotification" target="_blank" class="btn btn-info information-btn3" style="background-color: #f39c12 !important;padding: 0 20px; width:100%"><h4 style="font-size: 24px;line-height: 24px;float: left;"><?=$total_notification_count?></h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">N</span>otification</h3></a>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 ">

            <?php if($total_warning_total>0){ ?>

                <div class="gif">

                    <img src="https://financialservicecenter.net/public/dashboard/images/newimage.gif" alt="" class="img-responsive">

                </div>

            <?php } ?>

            <div class="main-box">

                <div class="box" style="border-top: none;margin-bottom: 2px;background-color: #f39c12 !important;">

                    <a href="https://financialservicecenter.net/fscemployee/empfscemployeewarning" target="_blank" class="btn btn-info information-btn" style="background-color: #dd4b39 !important;padding: 0 20px; width:100%"><h4 style="font-size: 24px;line-height: 24px;float: left;"><?=$total_warning_total?></h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">W</span>arnings</h3></a>

                </div>

            </div>

        </div>

    </div>





            <div id="accordion222" class="row" style="display: flex;flex-wrap: wrap;row-gap: 10px;">

                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 fsc-work-box">
                    <div class="row">
                        <div class="col-md-12"style="margin-bottom: 5px;">
                            <?php   
        
                                $user_info = DB::table('tbl_requirements')
        
                                ->select('id', DB::raw('count(*) as total'))
        
                                ->groupBy('client_id')
        
                                ->get();
        
                            ?> 
        
                            <a class="card-title card-header" href="{{route('empclientrequirement')}}" target="_blank">
        
                                <h3 style="font-size: 16px;margin: 0;font-weight: 600;"> Client Requirement  </h3>
                                <h4 style="margin:0;"><?php if(count($user_info)>0){?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; "><?=count($user_info)?></span><?php } ?></h4>
        
                                <!-- Client Requirement <?php if(count($user_info)>0){?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; "><?=count($user_info)?></span><?php } ?> -->
        
                            </a>
                        </div>
                        <div class="col-md-12"style="margin-bottom: 5px;">
                            <a class="card-title card-header" href="{{route('empclienttogive')}}" target="_blank">
                                <?php 
                                    $count_givetoclient = count($givetoclients);
                                ?>
                                <h3 style="font-size: 16px;margin: 0;font-weight: 600;">Give to Client / Get Sign  </h3>
                                <h4 style="margin:0;"><?php if($count_givetoclient>0){ ?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; ">{{$count_givetoclient}}</span><?php } ?></h4>
                                <!-- Give to Client <?php if($count_givetoclient>0){ ?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; ">{{$count_givetoclient}}</span><?php } ?> -->
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 fsc-work-box" >
                    <div class="row">
                        <div class="col-md-12"style="margin-bottom: 5px;">
                            <a class="card-title card-header" href="{{route('empfscworkrespo')}}" target="_blank">
        
                                <h3 style="font-size: 16px;margin: 0;font-weight: 600;"> FSC Work Resposibilty person </h3>
                                <h4 style="margin:0;"><?php if(count($resposibilty)>0){?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; "><?php echo count($resposibilty);?></span><?php } ?></h4>
        
                                <!-- FSC Work Resposibilty person <?php if(count($resposibilty)>0){?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; "><?php echo count($resposibilty);?></span><?php } ?> -->
        
                            </a>
                        </div>
                        <div class="col-md-12"style="margin-bottom: 5px;">
                        <a class="card-title card-header"  href="https://financialservicecenter.net/fscemployee/Taxissue" target="_blank">
                             <?php 
                                $user_id  = Auth::user()->user_id;
                                $emp = DB::table('employees')->where('id',$user_id)->first();
                                $name = $emp->firstName . ' ' . $emp->lastName;
                                $assignnewtaxissue = DB::table('workstatusissue')->where('work_allocation',$name)->where('status','!=','Under Process')->get()->count();
                                if($assignnewtaxissue>0)
                                {
                            ?>
                            <div class="gif">
                                <img src="{{asset('public/dashboard/images/newimage.gif')}}" alt="" class="img-responsive">
                            </div>
                           <?php 
                               }
                              $TaxIssue = DB::table('workstatusissue')->get();
                              ?>
                        <h3 style="font-size: 16px;margin: 0;font-weight: 600;">Tax Issue</h3>
                        <?php if(count($TaxIssue)>0){?><span style="color: #fff;background: red;font-weight: bold;border-radius: 5px;padding: 0px 5px; "><?php echo count($TaxIssue);?></span><?php }else{?><span style="color: #fff;background: red;font-weight: bold;border-radius: 5px;padding: 0px 5px; ">0</span><?php }?>
                           </a>
                        </div>
                    </div>
                </div>              
               

                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 fsc-work-box">
                    <div class="row">
                        <div class="col-md-12"style="margin-bottom: 5px;">
                            <a class="card-title card-header" href="{{route('empfscemployeeschedule')}}" target="_blank">
        
                                <h3 style="font-size: 16px;margin: 0;font-weight: 600;"> FSC Employee Schedule </h3>
                                <h4 style="margin:0;"><?php if(count($scheduleemployee)>0){?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; "><?php echo count($scheduleemployee);?></span><?php }else{ ?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; "><?php echo '0';?></span> <?php } ?></h4>
        
                                <!-- FSC Employee Schedule <?php if(count($scheduleemployee)>0){?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; "><?php echo count($scheduleemployee);?></span><?php }else{ ?><span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; "><?php echo '0';?></span> <?php } ?> -->
        
                            </a>
                        </div>
                        <div class="col-md-12"style="margin-bottom: 5px;">
                            <a class="card-title card-header">
                                <h3 style="font-size: 16px;margin: 0;font-weight: 600;"> ? </h3>
                            </a>
                        </div>
                    </div>
                </div>

            
            </div> 
            @php
            $today = date('m/d/Y');
            $my_new_usertask=DB::table('rules as rules')->select('rules.*',"t3.firstName","t3.lastName") ->leftJoin('employees as t3', function($join){ $join->on('t3.id', '=', 'rules.employee_id');})->where('rules.type','=','Resposibilty')->where('rules.employee_id',Auth::user()->user_id)->where(function ($query) use ($today) {
                        $query->where('rules.date', '=', $today)
                            ->orWhere('rules.respon_type', '=', 'Daily');
                    })->get();
            $mytask=DB::table('tasks')->where('tasks.employeeid',Auth::user()->user_id)->get();

            $myworkgiven=DB::table('mywork')->where('worknew_emp',Auth::user()->employee_id)->get();
             $totaltodaywokr= count($my_new_usertask)+ count($mytask)+count($myworkgiven);


                
             
             
            @endphp
                <div class="card-header ">

                        <a class="card-title">To-Day's Work 
                        <span style="background: red;color: #fff;font-weight: bold;border-radius: 5px;padding: 0px 5px; ">
                        <?php echo $totaltodaywokr;?>
                        </span>
                        </a>

                    </div>

                    <div >
                    

                    <div class="table-responsive" style="margin: 20px 0;">

                        <table class="table table-striped table-bordered customers paddingzero simple-tree-table" id="todays_work" style="width:100%">

                            <thead>

                                <tr>

                                    <th width="1%">No</th>

                                    <th width="5%">Priority</th>
                                    <th width="5%">Client Id</th>
                                    <th width="10%">Client Name</th>
                                    <th width="10%">Type Of Work</th>
                                    <th width="12%">Subject</th>

                                    <th width="6%">Est.Time</th>
                                    <th width="5%">Due Date</th>

                                    <th width="6%">Status</th>
                                    <th width="10%">Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                $et1 = 1;
                                foreach ($my_new_usertask as $key) {
                                ?>
                                    <tr>
                                        <td style="text-align: center;width: 2%!important"><?php echo $et1; ?></td>
                                        

                                        <td style="text-align: center;"><?= $key->respon_type; ?></td>
                                         <td style="text-align: center;"></td>
                                         <td style="text-align: center;"></td>
                                        
                                        <td><?php echo $key->type; ?></td>
                                       

                                        <td>
                                        <?php echo $key->title; ?>
                                        </td>

                                        <td style="text-align: center;">
                                        <?php
                                            $choose_time=explode(',',$key->choose_time);
                                            $choose_sec=explode(',',$key->choose_sec);
                                            $totaltime=array_sum($choose_sec);      
                                            $hours = floor($totaltime / 60);
                                            $minutes = $totaltime % 60;
                                            $formatted_time = sprintf('%02d.%02d', $hours, $minutes);
                                            echo $formatted_time;
                                          ?>
                                        <br/>
                                        </td>
                                        <td style="width: 10% !important;text-align: center;">
                                            <?php if($key->respon_type =="Monthly"){
                                                $originalDate = new DateTime($key->date);
                                                $originalDate->modify('+1 month');
                                                
                                                // Get the due date formatted as m/d/Y
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else if($key->respon_type =="Weekly"){
                                                $originalDate = new DateTime($key->date);

                                                // Subtract one week
                                                $originalDate->modify('+1 week');

                                                // Get the due date formatted as m/d/Y
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else if($key->respon_type =="Quarterly"){
                                                $originalDate = new DateTime($key->date);

                                                // Subtract three months
                                                $originalDate->modify('+3 months');

                                                // Store the original day to check later
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else if($key->respon_type =="Daily"){
                                                $originalDate = new DateTime($key->date);

                                                // Subtract one day
                                                $originalDate->modify('+1 day');

                                                // Get the due date formatted as m/d/Y
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else if($key->respon_type =="Regular"){
                                                $originalDate = new DateTime($key->date);

                                                // Subtract one day
                                                $originalDate->modify('+1 day');

                                                // Get the due date formatted as m/d/Y
                                                $due_date = $originalDate->format('m/d/Y');
                                                echo $due_date;
                                            } else { ?>--<? } ?>
                                        </td>
                                        <td style="text-align: center; width:10% !important"></td>
                                        <td style="text-align: center;">
                                        <?php 
                                        $user_id = Auth::user()->user_id;
                                        $todayworkCount = DB::table('todays_work')->where('emp_id', $user_id)->where('todaywork_id', $et1)->count();
                                    
                                        ?>
                                        
                                            <button class="btn btn-primary start-btn" id="start-{{ $et1 }}" type="button" onclick="startAction({{ $et1 }})" style="margin-left: 10px;">
                                                Start
                                            </button>
                                        
                                            <button class="btn btn-danger end-btn" id="end-{{ $et1  }}" type="button" onclick="endAction({{ $et1 }})" style="margin-left: 10px; display: none;">
                                                End
                                            </button>
                                        
                                        </td>

                                        
                                    </tr>

                                <? $et1++;
                                }  foreach ($mytask as $mtask) {
                                    
                                ?>
                                    <tr>
                                        <td style="text-align: center;width: 2%!important"><?php echo $et1; ?></td>
                                        

                                        <td style="text-align: center;">{{$mtask->priority}}</td>
                                         <td style="text-align: center;">
                                         @if($mtask->whone=='Other')
                                            Other
                                         @else
                                            <?php
                                             $clientdetails=DB::table('commonregisters')->where('id',$mtask->client)->first();
                                            ?>
                                             <a href="https://financialservicecenter.net/fscemployee/customer/{{$mtask->client}}/edit">{{$clientdetails->filename}}</a>
                                         @endif
                                         </td>
                                         <td style="text-align: center;">
                                          @if($mtask->whone=='Other')
                                         @else
                                            @if($clientdetails->business_id=='6')
                                                 <a href="https://financialservicecenter.net/fscemployee/customer/{{$mtask->client}}/edit">{{$clientdetails->first_name}} {{$clientdetails->middle_name}} {{$clientdetails->last_name}}</a>
                                            @else
                                                <a href="https://financialservicecenter.net/fscemployee/customer/{{$mtask->client}}/edit">{{$clientdetails->company_name}}</a>
                                            @endif
                                         @endif
                                         </td>
                                        
                                        <td>{{$mtask->title}}</td>
                                       

                                        <td>{{$mtask->content}}
                                      
                                        </td>

                                        <td style="text-align: center;">
                                                
                                        </td>
                                        <td style="width: 10% !important;text-align: center;">
                                        <?php 
                                    
                                         $due_datetask = date('m/d/Y', strtotime($mtask->duedate));
                                        ?>
                                            {{$due_datetask}}
                                        </td>
                                        <td style="text-align: center; width:10% !important">
                                        @if($mtask->status=='1')
                                            In Progress
                                            @elseif($mtask->status=='2')
                                            Wait
                                            @elseif($mtask->status=='3')
                                            Done
                                        @endif
                                        </td>
                                             
                                        <td style="text-align: center;">
                                            <button class="btn btn-primary start-btn" id="start-{{ $et1 }}" type="button" onclick="startAction({{ $et1 }})" style="margin-left: 10px;">
                                                Start
                                            </button>
                                            <button class="btn btn-danger end-btn" id="end-{{ $et1 }}" type="button" onclick="endAction({{ $et1 }})" style="margin-left: 10px; display: none;">
                                                End
                                            </button>
                                        </td>

                                        
                                    </tr>

                                <? $et1++;
                                } 
                                 foreach ($myworkgiven as $myworkgi) {
                                    
                                ?>
                                    <tr>
                                        <td style="text-align: center;width: 2%!important"><?php echo $et1; ?></td>
                                        

                                        <td style="text-align: center;">
                                        <?php 
                                                    $sos_duedate= $myworkgi->receivedate;
                                                    $today = date('Y-m-d');
                                                    $reminder_date = date('Y-m-d', strtotime("-30 days",strtotime($sos_duedate)));
                                                    $warningexp_date = date('Y-m-d', strtotime("-2 days", strtotime($sos_duedate)));
                                                    $notification_date=date('Y-m-d',strtotime("-10 days",strtotime($sos_duedate)));

                                                    $match_today=strtotime($today);
                                                    $reminder_str_dates=strtotime($reminder_date);
                                                    $warningexp_str_dates = strtotime($warningexp_date);
                                                    $notification_str_date=strtotime($notification_date);

                                                    if ($match_today > $reminder_str_dates) {
                                                        $status = "Immediate";
                                                        $status_class = "Immediate";
                                                    } elseif ($match_today > $warningexp_str_dates || $match_today > $notification_str_date) {
                                                        $status = "Urgent";
                                                        $status_class = "Urgent";
                                                    } elseif ($match_today < $reminder_str_dates) {
                                                        $status = "Regular";
                                                        $status_class = "Regular";
                                                    } else {
                                                        $status = '';
                                                        $status_class = '';
                                                    }
                                                    ?>
                                                    <?= $status; ?>
                                            </td>
                                         <td style="text-align: center;">
                                        
                                            <?php
                                             $clientdetails=DB::table('commonregisters')->where('id',$myworkgi->client_id)->first();
                                            ?>
                                            <a href="https://financialservicecenter.net/fscemployee/customer/{{$myworkgi->client_id}}/edit">{{$clientdetails->filename}}</a>
                                       
                                         </td>
                                         <td style="text-align: center;">
                                        
                                            @if($clientdetails->business_id=='6')
                                                 <a href="https://financialservicecenter.net/fscemployee/customer/{{$myworkgi->client_id}}/edit"> {{$clientdetails->first_name}} {{$clientdetails->middle_name}} {{$clientdetails->last_name}}</a>
                                            @else
                                                <a href="https://financialservicecenter.net/fscemployee/customer/{{$myworkgi->client_id}}/edit"> {{$clientdetails->company_name}}</a>
                                            @endif
                                        
                                         </td>
                                        
                                        <td>{{$myworkgi->types}}</td>
                                       

                                        <td>

                                        <?php 
                                         $no = DB::table('tbl_requirements')->where('id',$myworkgi->typeid)->first();
                                        echo $myworkgi->services . " - " . ($no->account_no ?? '');
                                        ?>
                                      
                                        </td>

                                        <td style="text-align: center;">
                                            <?php 
                                            $totaltme=DB::table('client_worknew')->where('typeid',$myworkgi->typeid)->first();
                                            ?>
                                            @if(isset($totaltme->work_estimatetime))
                                                {{$totaltme->work_estimatetime}}
                                            @endif
                                                
                                        </td>   
                                        <td style="width: 10% !important;text-align: center;">
                                        
                                        <?php 
                                    
                                         $receivedate = date('m/d/Y', strtotime($myworkgi->receivedate));
                                        ?>
                                            {{$receivedate}}
                                        </td>
                                        <td style="text-align: center; width:10% !important">
                                        @if($myworkgi->status=='0')
                                            Work Allocated 
                                            @elseif($mtask->status=='1')
                                            work Start
                                            @elseif($mtask->status=='2')
                                            Work Hold
                                            @elseif($mtask->status=='3')
                                            Work Under Process 
                                            @elseif($mtask->status=='4')
                                            Work Done
                                        @endif
                                        </td>
                                             
                                        <td style="text-align: center;">
                                            <button class="btn btn-primary start-btn" id="start-{{ $et1 }}" type="button" onclick="startAction({{ $et1 }})" style="margin-left: 10px;">
                                                Start
                                            </button>
                                            <button class="btn btn-danger end-btn" id="end-{{ $et1 }}" type="button" onclick="endAction({{ $et1 }})" style="margin-left: 10px; display: none;">
                                                End
                                            </button>
                                        </td>

                                        
                                    </tr>

                                <? $et1++;
                                } 
                                 ?>
                            </tbody>

                        </table>

                    </div>

                </div>

<script>
    $(document).ready(function () {
    // Define custom sorting logic for dates
    $.fn.dataTable.ext.type.order['date-custom-pre'] = function (data) {
        var parts = data.split('/');
        if (parts.length === 3) {
            // Format date as YYYYMM for proper sorting (Year first, then Month)
            return parts[2] + ('0' + parts[0]).slice(-2); // Add leading zero to day if needed
        }
        return ''; // Return empty string for invalid dates
    };

    // Initialize DataTable with custom settings
    var table = $('#todays_work').DataTable({
        dom: 'frtlip',
        pagingType: 'input',
        columnDefs: [
            {
                searchable: true,
                orderable: true,
                targets: 0 // Enable ordering for column 0
            },
            {
                targets: 7, // Apply custom sorting to the 7th column
                type: 'date-custom'
            }
        ]
    });

    table.on('order.dt search.dt draw.dt', function () {
        table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    });

    // Apply default sorting to the 7th column (ascending order)
    table.order([7, 'asc']).draw();
});

</script>

<div id="collapseOne03" class="panel-collapse collapse" aria-expanded="true" style="">

 <div class="panel-body">

   <div class="table-responsive">

    <table class="table table-hover table-bordered" id="sampleTableNorcross, GA">

        <thead>

            <tr>

                <th style="width:150px;">Employee ID</th>

                <th style="text-align:center!important;">Employee Name</th>

                <th style="text-align:center!important;">Period</th>



                <th style="width:15%">Action</th>



            </tr>

        </thead>



        <tbody>

            <?php 


            foreach($scheduleemployee as $sch)

                {?>

                    <?PHP

          //  echo "<pre>"; print_r($scheduledates);

                    $monday=date('Y-m-d',strtotime('Monday this week'));

                    $sunday=date('Y-m-d',strtotime('Sunday this week'));

                    $m=strtotime($monday);

                    $f=strtotime($sunday);



                    ?>

                    <tr>

                        <td><?php echo $sch->employee_id;?></td>

                        <td><?php echo $sch->firstName.' '.$sch->middleName.' '.$sch->lastName;?></td>

                        <td> <?php echo date('M-d Y',strtotime($monday)).' To '.date('M-d Y',strtotime($sunday));?></td>

                        <td style="text-align:center"><a href="#myModal_<?php echo $sch->employee_id;?>"  data-toggle="modal">View</a>

                            <div id="printThis_<?php echo $sch->employee_id;?>">

                               <!-- <div id="printElements_<?php echo $sch->employee_id;?>">!-->



                                <div id="myModal_<?php echo $sch->employee_id;?>" class="modal fade" role="dialog">

                                    <div class="modal-dialog">



                                        <!-- Modal content-->

                                        <div class="modal-content modal-lg">

                                          <div class="modal-header" style="">

                                             <h4 class="modal-title" style="position: relative; width: 98%; float: left;">

                                                 <?php //echo 'AA'.$sch->employee_id;?>

                                                 <img src="https://financialservicecenter.net/public/dashboard/images/fsc_logo.png" alt="" class="img-responsive" style="width:70px; margin:0px auto;"> 



                                                 <button onclick="printDiv('<?php echo $sch->employee_id;?>')" type="button" class="btn btn-primary btn-sm pull-right" style="margin-right: 15px; position: ABSOLUTE; right:0px;

                                                 top: 0px;">Print</button>



   <!-- <button onclick="printElement('<?php echo $sch->employee_id;?>');" id="printbtn" type="button" class="btn btn-primary btn-sm pull-right" style="margin-right: 15px; position: ABSOLUTE; right:0px;

    top: 0px;">

    Print

</button>!-->







</h4>

<button type="button" class="close" data-dismiss="modal">&times;</button>

</div>



<div class="modal-body">

                              <!--<div class="row">

                                  <div class="col-md-5 text-left">

                                     <strong>EE ID : </strong> <?php echo $sch->employee_id;?>

                                  </div>

                                  <div class="col-md-6 text-left">

                                      <strong>Name:</strong><?php echo $sch->firstName.' '.$sch->middleName.' '.$sch->lastName;?><br/>

                                      <strong>Schedule  Status: </strong> <br/>

                                      <strong>Period : </strong>

                                  </div>

                              </div>!-->

                              <style>

                                  .printlogo{display:none!important;}

                              </style>

                              <div id="<?php echo $sch->employee_id;?>">

                                 <style>

                                     @media print{

                                      .printlogo{display:block!important; padding-bottom:10px; margin-bottom:10px; border-bottom:1px solid #ccc;}

                                  }

                              </style>



                              <div class="printlogo">

                                <img src="https://financialservicecenter.net/public/dashboard/images/fsc_logo.png" alt="" class="img-responsive" style="width:70px; display:block; margin:0px auto;"> 

                            </div>

                            <table class="table myclass" border="0">

                                <thead>



                                  <tr>

                                    <th colspan="4" class="border-none" style="border: 0 !important; background:none!important;"> 

                                      <h3 style="margin-top:0px !important;"><b>

                                      Schedule</b></h3>

                                  </th>

                              </tr>



                              <tr>



                              </tr>



                              <tr>

                                <th class="border-none" style="border: 0 !important;background:none!important;float:left;"> 

                                 <b>Employee ID:</b> 

                                 <span style="padding:10px ;border: 1px solid;background:none !important;color:#000 !important;"><?php echo $sch->employee_id;?></span>

                             </th>

                             <th colspan="2" class="border-none" style="border: 0 !important; background:none!important;text-align:right !important;vertical-align: middle;"> 

                              Period:

                              <?php echo date('M-d Y',strtotime($monday));?>



                              To 

                              <?php echo date('M-d Y',strtotime($sunday));?> 

                          </th>

                          <th class="border-none" style="border: 0 !important;background:none!important;"> 

                              <b>Employee Name :</b>

                              <span style="padding:10px ;border: 1px solid;background:none !important;color:#000 !important;"><?php echo $sch->firstName.' '.$sch->middleName.' '.$sch->lastName;?></span> 

                          </th>

                      </tr>







                  </thead>

              </table>





              <table class="table table-bordered table-striped">

                <thead>



                    <tr>

                        <?php

                        for ( $i = $m; $i <= $f; $i = $i + 86400 ) 

                        {

                                       // echo "<pre>";print_r($sch);

                            ?>

                            <th><?php echo  date( 'M-d-Y', $i );?> <br/> <?php echo  date('l', $i );?></th>

                            <?PHP

                        }

                        ?>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <?php



                        foreach($scheduledates as $schdates)

                        {

                           if($sch->employee_id==$schdates->employee_id)

                           {



                               ?>

                               <td style="text-align:center !important;"><?php echo $schdates->clockin;?> - <br><span style="margin-left:-6% !important;"><?php echo $schdates->clockout;?></span> </td>

                               <?php

                           }



                       }

                                  /*  

                                    for ( $i = $m; $i <= $f; $i = $i + 86400 ) 

                                    {

                                    ?>

                                    <td><?php echo $sch->schedule_in_time;?> To <?php echo $sch->schedule_out_time;?> </td>

                                    <?php

                                }*/

                                ?>

                                <td style="width:0px !important;">&nbsp;</td>

                                <td style="width:0px !important;">&nbsp;</td>



                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-default btnpopclose" data-dismiss="modal"  onclick='closemodalpopup()'>Close</button>

            </div>

        </div>



    </div>

</div>

</div>

</td> 



</tr>



<?php 

}

?>

<tr>



    <td>FSC</td>

    <td>All</td>

    <td><?php echo date('M-d Y',strtotime($schedulesetup->sch_start_date));?> to  <?php echo date('M-d Y',strtotime($schedulesetup->sch_end_date));?></td>



    <td style="text-align:center"><a href="#myModalEmloyeeAll" data-toggle="modal" data-target="#myModalEmloyeeAll">View</a>

        <!-- Modal -->

        <div>

            <div id="myModalEmloyeeAll" class="modal fade" role="dialog" >

              <div class="modal-dialog" style="width:1120px;">



                <!-- Modal content-->

                <div class="modal-content">

                  <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                    <h4 class="modal-title"><img src="https://financialservicecenter.net/public/dashboard/images/fsc_logo.png" alt="" class="img-responsive" 

                        style="width:70px; margin:0px auto;"/> 

                           <!-- <button onclick="printdivsAll();" type="button" class="btn btn-primary btn-sm pull-right" style="margin-right: 15px; position: ABSOLUTE; right:0px;

                            top: 0px;">Print</button>-->

                            <button  onclick="printDiv('printMe')"  type="button" class="btn btn-primary btn-sm pull-right" style="margin-right: 15px; position: ABSOLUTE; right:0px;

                            top: 0px;">Print</button>







    <!--<button onclick="print2();" type="button" class="btn btn-primary btn-sm pull-right" style="margin-right: 15px; position: ABSOLUTE; right:0px;

    top: 0px;">

    Print

</button>!-->



</h4>

</div>

<div class="modal-body" style="height:400px; overflow:auto">



   <div  id='printMe'>

       <style>

           @media print{

               .logoprintbox{display:block;}

           }

       </style>



       <div class="logoprintbox">

        <img src="https://financialservicecenter.net/public/dashboard/images/fsc_logo.png" alt="" class="img-responsive" 

        style="width:70px; margin:0px auto;"/> 

    </div>   

    <h5 style="font-size:18px; text-align:center"><strong> Schedule Date : <?php echo $schedulesetup->sch_start_date;?> To  <?php echo $schedulesetup->sch_end_date;?> </strong></h5>

    <?php //echo "<pre>";print_r($scheduleemployee);?>



    <table class="table table-bordered table-striped">

        <thead>

            <?php

            $stdate=strtotime($schedulesetup->sch_start_date);

            $eddate=strtotime($schedulesetup->sch_end_date);



            ?>

            <tr>

                <th>Date</th>

                <th>>>>></th>

                <?php

                for ( $i = $stdate; $i <= $eddate; $i = $i + 86400 ) 

                {

                    ?>

                    <th><?php echo  date( 'm/d', $i );?></th>

                    <?PHP

                }

                ?>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td style="width:50px;"><b>Emp.#</b></td>

                <td><b>Emp.Name</b></td>

                <?php

                for ( $i = $stdate; $i <= $eddate; $i = $i + 86400 ) 

                {

                    ?>

                    <td style="width:76px; " class="text-center"><b><?php echo  date('D', $i );?></b></td>

                    <?PHP

                }

                ?>

            </tr>

            <?php

            foreach($scheduleemployee as $schemployee)

                {?>

                 <tr>

                    <td><?php echo $schemployee->employee_id;?></td>

                    <td><?php echo $schemployee->firstName.' '.$schemployee->middleName.' '.$schemployee->lastName;?></td>

                    <?php







                    foreach($scheduledates as $schdates)

                    {

                       if($schemployee->employee_id==$schdates->employee_id)

                       {

                           ?>

                           <td><?php echo $schdates->clockin;?> - <?php echo $schdates->clockout;?> </td>



                           <?php

                       }



                   }

                                  /*  for ( $i = $m; $i <= $f; $i = $i + 86400 ) 

                                    {

                                    ?>

                                    <td><?php echo $sch->schedule_in_time;?> To <?php echo $sch->schedule_out_time;?> </td>

                                    <?php

                                }*/

                                ?>

                                <td>&nbsp;</td>

                                <td>&nbsp;</td>

                                <?php

                                foreach($scheduledates as $schdates)

                                {

                                   if($schemployee->employee_id==$schdates->employee_id)

                                   {

                                       ?>

                                       <td><?php echo $schdates->clockin;?> - <?php echo $schdates->clockout;?> </td>



                                       <?php

                                   }



                               }

                           ?> <td>&nbsp;</td>

                           <td>&nbsp;</td>



                       </tr>

                       <?php

                   }

                   ?>

               </tbody>

           </table>



           <table class="table table-bordered table-striped">

            <thead>



                <tr>

                    <th>&nbsp;</th>

                    <th> Date >>>></th>

                    <?php

                    for ( $i = $stdate; $i <= $eddate; $i = $i + 86400 ) 

                    {

                        ?>

                        <th><?php echo  date( 'm/d', $i );?></th>

                        <?PHP

                    }

                    ?>

                </tr>

            </thead>

            <tbody>

               <tr>

                <td style="width:50px;"><b>Emp.#</b></td>

                <td style="width:280px;"><b>Emp.Name</b></td>

                <?php

                for ( $i = $stdate; $i <= $eddate; $i = $i + 86400 ) 

                {

                    ?>

                    <td style="width:76px; " class="text-center"><b><?php echo  date('D', $i );?></b></td>

                    <?PHP

                }

                ?>

            </tr>

            <?php

            foreach($scheduleemployee as $schemployee)

                {?>

                 <tr>

                    <td><?php echo $schemployee->employee_id;?></td>

                    <td><?php echo $schemployee->firstName.' '.$schemployee->middleName.' '.$schemployee->lastName;?></td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>



                </tr>

                <tr>

                    <td></td>

                    <td>In</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                </tr>

                <tr>

                    <td></td>

                    <td>Break In</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                </tr>

                <tr>

                    <td></td>

                    <td>Break Out</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                </tr>

                <tr>

                    <td></td>

                    <td>Out</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                    <td>&nbsp;</td>

                </tr>





                <?php

            }

            ?>





        </tbody>

    </table>



    <p style="text-align:left"> <strong>Note:</strong> Employee Responsibility:</p>

    <ul>

        <li>

        1. Record clock in and out immediately when they come in/out</li>

        <li> 2. All the employee make sure that time recorded paid for that in their payroll

        If not please notify immediately to payroll department.</li>

        <li>  3. Leave request get approved before 7 days in advance</li>

        <li> 4. All the employee must take lunch brake as per company rules</li>

        <li> 5. If you have any question contact office manager immediately</li>

        <li> 6. Office Lunch Hrs. 1.30 p.m. to 2.00 p.m.</li>

        <li> 7. Work as per schdule time - After schdule hrs will not be consider</li>

        <li> 8. Overtime will not be granted without prior approval or sign by supervisor</li>

    </ul>



</div>

</div>

<div class="modal-footer">

    <button type="button" class="btn btn-default btnpopclose" data-dismiss="modal" onclick='closemodalpopup()'>Close</button>

</div>

</div>



</div>

</div>

</div>

</td>

</tr>

</tbody>

</table>        

</div>





</div>





</div>      



<!-- Info boxes -->

<div class="row">

 <div class="col-md-12 col-sm-6 col-xs-12">

  <div class="row"  style="display:none">



     <!-- /.col -->

     <div class="col-md-4 col-sm-6 col-xs-12">

        <div class="info-box" style="background:#00c1ec !important;">

           <span class="info-box-icon bg-aqua"><i class="fa fa-tasks"></i></span>

           <div class="info-box-content" style="margin-top:6% !important;"> <a href="{{url('fscemployee/newtask')}}" style="font-size:20px !important;">Task(s):</a> <span class="" style="font-size:20px;"><!--class:info-box-number-->

            @if(empty($tk->checked))

            @else

            @if($tk->checked=='1')

            <div class="gif">

                <img src="{{asset('public/dashboard/images/newimage.gif')}}" alt="" class="img-responsive">

            </div>

            @else

            @endif

            @endif

            @if(empty($tk->emptotal))

            0

            @else

            <a href="{{url('fscemployee/newtask')}}"> {{$tk->emptotal}}</a>

            @endif



            <small></small></span> 

        </div>

        <!-- /.info-box-content --> 

    </div>

    <!-- /.info-box --> 

</div>

<div class="col-md-4 col-sm-6 col-xs-12">

    <div class="info-box">

        <span class="info-box-icon bg-aqua"><i class="fa fa-envelope"></i></span>

        <div class="info-box-content" style="margin-top:6% !important;" > <a href="{{url('fscemployee/sendmessage')}}" style="font-size:20px;"> Message(s):</a> <span class="" style="font-size:20px;">



            <!--@foreach($msg as $ss)-->

            @if(empty($ss->recieve))

            @else

            @if($ss->recieve=='1')

            <div class="gif">

                <img src="{{asset('public/dashboard/images/newimage.gif')}}" alt="" class="img-responsive">

            </div>

            @else

            @endif

            @endif

            @if(empty($ss->msgtotal))

            0

            @else

            <a href="{{url('fscemployee/sendmessage')}}"> {{$ss->msgtotal}}</a>

            <!--<style>.dd{display:none}</style>-->

            @endif

            <!--@endforeach-->

            <a href="{{url('fscemployee/sendmessage')}}" class="dd"> 0</a>

            <small></small></span> 

        </div>

        <!-- /.info-box-content --> 

    </div>

    <!-- /.info-box --> 

</div>





<div class="col-md-4 col-sm-6 col-xs-12">

    <div class="info-box" style="background:#71af8a !important;">

        <span class="info-box-icon bg-aqua"><i class="fa fa-file-o"></i></span>

        <div class="info-box-content" style="margin-top:6% !important;"><a href="{{url('')}}" style="font-size:20px;">Responsiblity / Rules:</a> <span class="" style="font-size:20px;">



            @if(empty($rules))

            @else

            @if($rules)

            <div class="gif">

                <img src="{{asset('public/dashboard/images/newimage.gif')}}" alt="" class="img-responsive">

            </div>

            @else

            @endif

            @endif

            @if(empty($rules))

            <a>0</a>

            @else

            <a href="{{url('fscemployee/employeeprofile')}}?tab=1" style="color:#fff !important;"> {{$rules}}</a>

            @endif



            <small></small></span> 

        </div>

        <!-- /.info-box-content --> 

    </div>

    <!-- /.info-box --> 

</div>

</div></div>

<div class="col-md-12 col-sm-6 col-xs-12">

    <div class="row"  style="display:none">



     <!-- /.col -->

     <div class="col-md-4 col-sm-6 col-xs-12">

        <div class="info-box" style="background:#71af8a !important;">

            <span class="info-box-icon bg-aqua"><i class="fa fa-tasks"></i></span>

            <div class="info-box-content" style="font-size:20px;margin-top:6% !important;"> Sample-1:<span class="" style="font-size:20px;">

                <div class="gif">

                    <img src="https://financialservicecenter.net/public/dashboard/images/newimage.gif" alt="" class="img-responsive">

                </div>

                <a href="https://financialservicecenter.net/fscemployee/newtask"> 1</a>

                <small></small></span> 

            </div>

            <!-- /.info-box-content --> 

        </div>

        <!-- /.info-box --> 

    </div>

    <div class="col-md-4 col-sm-6 col-xs-12">

        <div class="info-box" style="background:#00c1ec !important;">

            <span class="info-box-icon bg-aqua"><i class="fa fa-envelope"></i></span>

            <div class="info-box-content" style="font-size:20px;margin-top:6% !important;"> Sample-2:<span class="" style="font-size:20px;">

                <div class="gif">

                    <img src="https://financialservicecenter.net/public/dashboard/images/newimage.gif" alt="" class="img-responsive">

                </div>

                <a href="https://financialservicecenter.net/fscemployee/sendmessage"> 3</a>

                <style>.dd{display:none}</style>

                <a href="https://financialservicecenter.net/fscemployee/sendmessage" class="dd"> 0</a>

                <small></small></span> 

            </div>

            <!-- /.info-box-content --> 

        </div>

        <!-- /.info-box --> 

    </div>





    <div class="col-md-4 col-sm-6 col-xs-12">

        <div class="info-box" >

            <span class="info-box-icon bg-aqua"><i class="fa fa-file-o"></i></span>

            <div class="info-box-content" style="font-size:20px;margin-top:6% !important;"> Sample-3:<span class="" style="font-size:20px;">



              <a>0</a>



              <small></small></span> 

          </div>

          <!-- /.info-box-content --> 

      </div>

      <!-- /.info-box --> 

  </div>

</div>



</div>

<!-- /.col --> 

<!-- fix for small devices only -->

<div class="clearfix visible-sm-block"></div>

<div class="col-md-12 col-xs-12 employee">

 <div class="col-md-6"></div>

 <div class="timing col-md-6 col-xs-12 px-0" >

   <div class="col-md-12 lunch-clock-time" style="    border: 5px solid #fff;

   border-radius: 20px;">

   <div class="lunch-clock-time-head">

     <h2>Time Log     <?php 

     function time_to_decimal($time)

     {

         $timeArr = explode(':', $time);

         $decTime = (($timeArr[0]*60) + ($timeArr[1]) + ($timeArr[2]/60))/60;

         return $decTime;

     }

     $sum = 0;

     foreach($decimal1 as $del)

     {

         $total = date("H:i:s",strtotime($del->total));

         if($del->breaktime==NULL)

         {

             $breaktime = '00:00:00';

         }

         else

         {

             $breaktime = date("H:i:s",strtotime($del->breaktime));

         }



         if($del->breaktime1==NULL)

         {

             $breaktime1 = '00:00:00';

         }

         else

         {

             $breaktime1 = date("H:i:s",strtotime($del->breaktime1));

         }

         $all = time_to_decimal($total) - (time_to_decimal($breaktime) + time_to_decimal($breaktime1));

         $all;

         $sum += $all;

     }

     if(empty($emp_schedule->emp_out))

     {

         $sum1 = $sum + $currenttime;

     }

     else

     {

         $sum1 = $sum;    

     }?>

     <span style="float:right;padding-right:10px">Total Hours <?php echo round($sum1, 2);?></span></h2>

 </div>

 <div class="lunch-clock-time-text">

     <div class="lunch-clock-schedule">
    

        <h3><span>Schedule Time :</span> @if(empty($empschedule->clockin))<span>00:00 PM To 00:00 PM</span>@else <span>{{$empschedule->clockin}} To {{$empschedule->clockout}}</span> @endif</h3>

        <div class="week">Today is Week day. If you Time start then Contact Your Administration</div>

        <div class="lunch-clock-schedule-left">

           <p><span>Time In : @if(empty($emp_schedule->emp_in)) 00:00 @else {{date("h:i A",strtotime($emp_schedule->emp_in))}} @endif</span></p>

           @if(empty($emp_schedule->launch_in)) @else

           <p><span>Break In : {{date("h:i A",strtotime($emp_schedule->launch_in))}} </span></p>

           @endif

           @if(empty($emp_schedule->launch_in_second)) @else

           <p><span>Break In Second: {{date("h:i A",strtotime($emp_schedule->launch_in_second))}} </span></p>

           @endif

       </div>

       <div class="lunch-clock-schedule-right">

           <p><span>Time Out : @if(empty($emp_schedule->emp_out)) 00:00 @else {{date("h:i A",strtotime($emp_schedule->emp_out))}} @endif</span></p>

           @if(empty($emp_schedule->launch_out)) @else

           <p><span>Break Out : {{date("h:i A",strtotime($emp_schedule->launch_out))}} </span></p>

           @endif

           @if(empty($emp_schedule->launch_out_second)) @else

           <p><span>Break Out Second: {{date("h:i A",strtotime($emp_schedule->launch_out_second))}} </span></p>

           @endif

       </div> 

   </div>

</div>

<?php //echo "<pre>";print_r($timers);?>

<?php if(isset($timers)){ ?>

<div class="lunch-clock-time-buttons">

 <div class="lunch-clock-time-buttons">

    @if(empty($emp_schedule->emp_in))

    @if(empty($empschedule->clockin))

    @else

                        <?php //echo date('h:i A');

                        $newtime = strtotime(date('h:i A'));

                        $starttime = strtotime($empschedule->clockin)-(15 *60);

                        $date = date('h:i A',$starttime);

                        $st = strtotime($date); 

                        $starttime1 = strtotime($empschedule->clockin)+(15 *60);

                        $date1 = date('h:i A',$starttime1);

                        $st1 = strtotime($date1); 

                        ?>

                        @endif

                        <div class="col-md-6">

                           <form method="post" action="{{route('home.store')}}" class="" id="businessname" name="businessname" enctype="multipart/form-data">

                              {{csrf_field()}}

                              <input type="hidden" name="emp_in_date" value="{{date('Y-m-d')}}">

                              <input type="hidden" name="emp_in" value="{{date('Y-m-d H:i:m')}}">

                              <input type="hidden" name="employee_id" value="{{Auth::user()->user_id}}">

                              @if(empty($empschedule->clockin))

                              <a class="btn lun-btn-out btn-success icon-btn" href="#" data-toggle="modal" data-target="#myModal4">Start</a>

                              @else

                              @if($st < $newtime)
                                        @if($st1 < $newtime)
                                                                
                                                    @if(!empty($timer->after_code))

                                                    <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">       

                                                    @else 
                                                               
                                                            @if($schedule->is_schedule_rule == 0)

                                                            <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">

                                                            @else

                                                            <a class="btn lun-btn-out btn-success icon-btn addaftercheck" href="#" data-toggle="modal" data-target="#myModal2">Start</a>

                                                            @endif

                                                    @endif

                                        @else

                              <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start"> 

                              @endif



                              @else

                              @if(! empty($timer->after_code))

                              <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">       

                              @else 
                                <?php 
                               if($employee->types==1)
                               {    ?>
                                <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">
                               <?php }else{ ?>
                                        @if($schedule->is_schedule_rule == 0)

                                        <input class="btn btn-success icon-btn" type="submit" name="submit" value="Start">

                                        @else

                                        <a class="btn lun-btn-out btn-success icon-btn addaftercheck" href="#" data-toggle="modal" data-target="#myModal2">Start</a>

                                        @endif            
                                <?php 
                               }
                               ?>
                              

                              @endif

                              @endif

                              @endif

                          </form>

                      </div>

                      @else

                      @if(empty($emp_schedule->launch_in))

                      <?php if(isset($timers) && $timers->allowbreakcount>0){ ?>

                      <div class="col-md-6">

                       <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="gg" enctype="multipart/form-data">

                          {{csrf_field()}}{{method_field('PATCH')}}

                          <input type="hidden" name="launch_in" value="{{date('Y-m-d H:i:s')}}">

                          <input class="btn btn-success icon-btn" type="submit" name="submit" value="LUNCH IN">

                      </form>

                  </div>

              <?php } ?>

                  @else

                  @if($emp_schedule->launch_out)

                  @if($emp_schedule->launch_in_second)



                  @if($emp_schedule->launch_out_second)



                  @else

                  <?php if(isset($timers) && $timers->allowbreakcount>1){ ?>

                  <div class="col-md-6">

                   <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="" enctype="multipart/form-data">

                      {{csrf_field()}}{{method_field('PATCH')}}

                      <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

                      <input type="hidden" name="launch_out" value="{{$emp_schedule->launch_out}}">

                      <input type="hidden" name="launch_in_second" value="{{$emp_schedule->launch_in_second}}">

                      <input type="hidden" name="launch_out_second" value="{{date('Y-m-d H:i:s')}}">

                      <input class="btn btn-success icon-btn" type="submit" name="submit" value="LUNCH OUT SECOND">

                  </form>

              </div>

          <?php } ?>

              @endif

              @else

              @if(empty($emp_schedule->emp_out))

              <?php if(isset($timers) && $timers->allowbreakcount>1){ ?>

              <div class="col-md-6">

               <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="" enctype="multipart/form-data">

                  {{csrf_field()}}{{method_field('PATCH')}}

                  <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

                  <input type="hidden" name="launch_out" value="{{$emp_schedule->launch_out}}">

                  <input type="hidden" name="launch_in_second" value="{{date('Y-m-d H:i:s')}}">

                  <input class="btn btn-success icon-btn" type="submit" name="submit" value="LUNCH IN SECOND">

              </form>

          </div>

      <?php } ?>

          @endif @endif



          @else

          <?php if(isset($timers) && $timers->allowbreakcount>0){ ?>

          <div class="col-md-6">

           <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="" enctype="multipart/form-data">

              {{csrf_field()}}{{method_field('PATCH')}}

              <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

              <input type="hidden" name="launch_out" value="{{date('Y-m-d H:i:s')}}">

              <input class="btn btn-success icon-btn" type="submit" name="submit" value="LUNCH OUT">

          </form>

      </div>

  <?php } ?>

      @endif

      @endif

      @endif

      @if(empty($emp_schedule->emp_out))

      <div class="col-md-6">

       @if(empty($emp_schedule->launch_in))

       @if(empty($emp_schedule->emp_in))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>

       @else

       <?php $newtime = strtotime(date('h:i A'));

       $starttime2 = strtotime($empschedule->clockout)-(15 *60);

       $date2 = date('h:i A',$starttime2);

       $st2 = strtotime($date2); 

       $starttime3 = strtotime($empschedule->clockout)+(15 *60);

       $date3 = date('h:i A',$starttime3);

       $st3 = strtotime($date3); 

       ?>

       @if($st2 < $newtime)

       @if($st3 < $newtime)

       @if(! empty($timer->before_code))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>       

       @else 

       <a class="btn lun-btn-out btn-danger icon-btn" href="#" data-toggle="modal" data-target="#myModalbefore">Clock Out / Day Out</a>

       @endif

       @else

       <a class="btn lun-btn-out btn-danger icon-btn" href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>

       @endif

       @else

       @if(! empty($timer->before_code))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>      

       @else 

       <a class="btn lun-btn-out btn-danger icon-btn" href="#" data-toggle="modal" data-target="#myModalbefore">Clock Out / Day Out</a>

       @endif

       @endif

       @endif

       @else

       @if($emp_schedule->launch_out)

       <?php $newtime = strtotime(date('h:i A'));

       $starttime2 = strtotime($empschedule->clockout)-(15 *60);

       $date2 = date('h:i A',$starttime2);

       $st2 = strtotime($date2); 

       $starttime3 = strtotime($empschedule->clockout)+(15 *60);

       $date3 = date('h:i A',$starttime3);

       $st3 = strtotime($date3); 

       ?>

       @if($st2 < $newtime)

       @if($st3 < $newtime)

       @if(! empty($timer->before_code))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>       

       @else 

       <a class="btn lun-btn-out btn-danger icon-btn" href="#" data-toggle="modal" data-target="#myModalbefore">Clock Out / Day Out</a>

       @endif

       @else

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>

       @endif

       @else

       @if(! empty($timer->before_code))

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a>      

       @else 

       <!--<a class="btn lun-btn-out btn-danger icon-btn" href="#" data-toggle="modal" data-target="#myModalbefore">End</a>-->

        <?php if(isset($emp_schedule->launch_out) && $emp_schedule->launch_out !=''){?>

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal">Clock Out / Day Out</a> 

       <?}?>

       @endif

       @endif

       @else

        <?php if( isset($emp_schedule->launch_out_second) && $emp_schedule->launch_out_second !=''){?>

       <a class="btn lun-btn-out btn-danger icon-btn " href="#" data-toggle="modal" data-target="#myModal3">Clock Out / Day Out</a>

       <?}?>

       @endif

       @endif

   </div>

   <?php if( isset($emp_schedule->launch_out) && $emp_schedule->launch_out ==''){?>

       <label>Note : If you want to clock out, please break out first.</label>

       <?}?>

       <?php if(isset($emp_schedule->launch_out_second) && $emp_schedule->launch_out_second ==''){?>

       <label>Note : If you want to clock out, please break out first.</label>

       <?}?>

   @else

   <style>

       .gg{display:none;}

   </style>

   @endif

   @if(empty($emp_schedule->launch_out))

   <div class="col-md-12" style="padding:15px;">

    @else

    <div class="col-md-6">

        @endif

        <a class="btn note-btn btn-primary" href="#" data-toggle="modal" style="width: 100%;border: 1px solid #222;background:#ffcc00;color:#222;" data-target="#myModal1">Note</a>

    </div>

</div>

</div>

</div>

<?php }else {

    echo "Please set schedule and total break minutes.";

} ?>

</div>

<!-- /.info-box --> 

</div>









<!-- /.col -->

<!-- /.col --> 

</div>

<!-- /.row --> 

<!-- /.row --> 

<!-- Main row -->

<!-- /.row --> 

</section>

</div>

@if(empty($emp_schedule->emp_in))

@else 

<div class="modal fade" id="myModal" role="dialog">

   <div class="modal-dialog">

      <!-- Modal content-->

      <div class="modal-content">

         <div class="modal-header">

             <h4 class="modal-title">Clock Out</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>


        </div>

        <div class="modal-body">

            <form method="post" action="{{route('home.update',$emp_schedule->id)}}" class="" id="businessname" name="businessname" enctype="multipart/form-data">

               {{csrf_field()}}{{method_field('PATCH')}}

               <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

               <input type="hidden" name="launch_out" value="{{$emp_schedule->launch_out}}">

               <input type="hidden" name="emp_out" value="{{date('Y-m-d H:i:s')}}">

               <div class="form-group">

                  <label for="exampleInputEmail1">Employee Code :</label>

                  <input type="text" class="form-control" value="{{$employee->employee_id}}">  

              </div>

              <div class="form-group">

                  <label for="exampleInputEmail1">Work</label>

                  <textarea class="form-control" required name="work"></textarea>

              </div>



              <input class="btn btn-success icon-btn" type="submit" name="submit" value="End">

          </form>

      </div>

  </div>

</div>

</div>

@endif

<div class="modal fade" id="myModal1" role="dialog">

   <div class="modal-dialog">

      <!-- Modal content-->

      <div class="modal-content">

         <div class="modal-header">

             <h4 class="modal-title">Note</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>


        </div>

        <div class="modal-body">

            <form method="post" action="@if(empty($emp_schedule->emp_in)) {{route('home.store')}} @else {{route('home.update',$emp_schedule->id)}} @endif" class="" id="businessname" name="businessname" enctype="multipart/form-data">

               {{csrf_field()}}

               @if(empty($emp_schedule->emp_in))

               <input type="hidden" name="emp_in_date" value="{{date('m-d-Y')}}">

               <input type="hidden" class="form-control" value="{{Auth::user()->user_id}}" name="employee_id">

               @else 

               {{method_field('PATCH')}}

               <input type="hidden" name="launch_in" value="{{$emp_schedule->launch_in}}">

               <input type="hidden" name="launch_out" value="{{$emp_schedule->launch_out}}">

               @endif

               <div class="form-group">

                  <label for="exampleInputEmail1">Employee Code :</label>

                  <input type="text" class="form-control" value="{{$employee->employee_id}}">  

              </div>

              <div class="form-group">

                  <label for="exampleInputPassword1">Note</label>

                  <textarea class="form-control" id="txtEditor" cols="55" name="note"></textarea>

                  <input type="hidden" class="form-control" value="note1" name="note1">

              </div>

              <input class="btn btn-success icon-btn"  type="submit" name="submit" value="Note">

          </form>

      </div>

  </div>

</div>

</div>



<div class="modal fade" id="myModal2" role="dialog">

   <div class="modal-dialog">

      <!-- Modal content-->

      <div class="modal-content">

         <div class="modal-header">

             <h4 class="modal-title">Start Timer</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>


        </div>

        <form action="@if(empty($timer->id)){{route('home.store')}} @else {{route('home.update',$timer->id)}} @endif" method="post" id="superid">

         <div class="modal-body">

            <p id="sk" style="background-color: #F36A5A !important; padding:10px; width:100%;color:#fff">You can clock in 15 minute before your schedule time. You are early .You can log in your schedule time Or You can contact Your Supervisor.</p>





            <div class="col-md-12">

                <div class="col-md-12">



                    {{ csrf_field() }} @if(empty($timer->id)) @else {{method_field('PATCH')}} @endif

                    <div class="form-group has-feedback">

                        <label for="password"  class="col-md-4 control-label">

                          Supervisor Name:

                      </label>

                      <div class="col-md-8  inputGroupContainer mb-15">

                        <div class="input-group"> 

                            <select name="supervisorname" id="supervisorname" class="form-control fsc-input">

                                <option value="">--- Select---</option> 

                                @foreach($emp22 as $ep)

                                <option value="{{$ep->id}}">{{$ep->firstName.' '.$ep->middleName.' '.$ep->lastName}}</option>    

                                @endforeach

                            </select>



                            <span class="glyphicon form-control-feedback"></span>

                            <span class="help-block with-errors"></span>

                        </div>

                    </div>

                </div>

                <br>

                <br>

                <div class="form-group has-feedback">

                    <label for="confirmPassword"  class="col-md-4 control-label">

                       Supervisor Code

                   </label>

                   <div class="col-md-8  inputGroupContainer mb-15">

                    <div class="input-group">

                        <input type="password" class="form-control aftercodes" required name="code" placeholder="Please Enter Your Code">

                        <span class="glyphicon form-control-feedback"></span>

                        <span class="help-block with-errors"></span>

                    </div>

                </div>

            </div>

            <br>

            <div class="form-group has-feedback">

                    <label for="confirmPassword"  class="col-md-4 control-label">

                       Reason

                   </label>

                   <div class="col-md-8  inputGroupContainer mb-15">

                    <div class="input-group">

                        <input type="text" class="form-control" required name="reason" placeholder="Please Enter Your reason">

                        <span class="glyphicon form-control-feedback"></span>

                        <span class="help-block with-errors"></span>

                    </div>

                </div>

            </div>



            <br>



        </div> </div>

    </div>

    <div class="modal-footer">
        <div class="button-box">
            <ul>
                <li>
                    <input type="submit" value="Supervisor" class="btn_new_save btn-primary1">
                </li>
                <li>
                    <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button>
                </li>
            </ul>
        </div>
    </div>

</form>

</div>

</div>

</div>



<div class="modal fade" id="myModalbefore" role="dialog">

   <div class="modal-dialog">

      <!-- Modal content-->

      <div class="modal-content">

         <div class="modal-header">

             <h4 class="modal-title">End Timer</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>


        </div>

        <form action="@if(empty($timer->id)){{route('home.store')}} @else {{route('home.update',$timer->id)}} @endif" method="post" id="superid1">

         <div class="modal-body">

            <p id="skbefore" style="background-color: #F36A5A !important; padding:10px; width:100%;color:#fff">You can clock in 15 minute before your schedule time. You are early .You can log in your schedule time Or You can contact Your Supervisor.</p>





            <div class="col-md-12" >

               <div class="col-md-12">



                {{ csrf_field() }} @if(empty($timer->id)) @else {{method_field('PATCH')}} @endif

                <div class="form-group has-feedback">

                    <label for="password"  class="col-md-4 control-label">

                      Supervisor Name:

                  </label>

                  <div class="col-md-8  inputGroupContainer mb-15">

                    <div class="input-group"> 

                        <select name="supervisorname" id="supervisorname" class="form-control fsc-input">

                            <option value="">--- Select---</option> 

                            @foreach($emp22 as $ep)

                            <option value="{{$ep->id}}">{{$ep->firstName.' '.$ep->middleName.' '.$ep->lastName}}</option>    

                            @endforeach

                        </select>



                        <span class="glyphicon form-control-feedback"></span>

                        <span class="help-block with-errors"></span>

                    </div>

                </div>

            </div>

            <div class="form-group has-feedback">

                <label for="confirmPassword"  class="col-md-4 control-label">

                   Supervisor Code

               </label>

               <div class="col-md-8  inputGroupContainer mb-15">

                <div class="input-group">

                    <input type="password" class="form-control" required name="code1" placeholder="Please Enter Your Code">

                    <span class="glyphicon form-control-feedback"></span>

                    <span class="help-block with-errors"></span>

                </div>

            </div>

        </div>

        <br>

        <div class="form-group has-feedback">

                <label for="confirmPassword"  class="col-md-4 control-label">

                  Reason

               </label>

               <div class="col-md-8  inputGroupContainer mb-15">

                <div class="input-group">

                    <input type="text" class="form-control" required name="reason" placeholder="Please Enter Your reason">

                    <span class="glyphicon form-control-feedback"></span>

                    <span class="help-block with-errors"></span>

                </div>

            </div>

        </div>

        <br>



        <br>



    </div> </div>

</div>
<br/>
    <!-- <div class="modal-footer" style="text-align: center;">

    <a class="btn btn-primary" id="before">Supervisor</a>

    <input type="submit" value="Supervisor" class="btn btn-primary">

    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

    </div> -->
    <div class="modal-footer">
        <div class="button-box">
            <ul>
                <li>
                    <input type="submit" value="Supervisor" class="btn_new_save btn-primary1">
                </li>
                <li>
                    <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button>
                </li>
            </ul>
        </div>
    </div>

</form>

</div>

</div>

</div>









<div class="modal fade" id="myModal3" role="dialog">

   <div class="modal-dialog">

      <!-- Modal content-->

      <div class="modal-content">

         <div class="modal-header">

            <button type="button" class="close" data-dismiss="modal">&times;</button>

            <h4 class="modal-title">Lunch Out</h4>

        </div>

        <div class="modal-body">

            <p style="background-color: #F36A5A !important; padding:10px; width:100%;color:#fff">Before end you must have to Lunch out</p>

        </div>

    </div>

</div>

</div>

<div class="modal fade" id="myModal4" role="dialog">

   <div class="modal-dialog">

      <!-- Modal content-->

      <div class="modal-content">

         <div class="modal-header">

            <button type="button" class="close" data-dismiss="modal">&times;</button>

            <h4 class="modal-title">Lunch Out</h4>

        </div>

        <div class="modal-body">

            <p style="background-color: #F36A5A !important; padding:10px; width:100%;color:#fff">Please Schedule Set</p>

        </div>

    </div>

</div>

</div>











<!----------------------------->



<script>







 //    $('.close').click(function(){

 //      // alert();

 //      $('#newmyModal').removeClass('in');

 //  })



 //    $('.modal-footer .btn-default').click(function(){

 //     //  alert();

 //     $('#newmyModal').removeClass('in');

 // })





</script>

<script>

 $(document).ready(function() {  

    $('.btnpopclose').click(function(){

           // alert();

           $('.modal').removeClass('in');

           $('.modal').hide();

       })



    $('#country_name').keyup(function(){ 

        var query = $(this).val();

        //alert(query);

        if(query != '')

        { 

         var _token = $('input[name="_token"]').val();

         $.ajax({

          url:"{{ route('employee.fetch11') }}",

          method:"POST",

          data:{query:query, _token:_token},

          success:function(data){

           $('#countryList').fadeIn();

           $('#countryList').html(data);







       }

   });

     }

 });

    $(document).on('click', '.delete', function(){

        var id = $(this).attr('id');//alert();

        if(confirm("Are you sure you want to Delete this data?"))

        {

            $.ajax({

                url:"{{route('removemsg.removemsg1')}}",

                mehtod:"get",

                data:{id:id},

                success:function(data)

                {

                 location.reload(true);

             }

         })

        }

        else

        {

            return false;

        }

    }); 

}); 



//  $('.accordion__answer:first').show();

//  $('.accordion__question:first').addClass('expanded');



//  $('.accordion__question').on('click', function() {

//     var content = $(this).next();



//     $('.accordion__answer').not(content).slideUp(400);

//     $('.accordion__question').not(this).removeClass('expanded');

//     $(this).toggleClass('expanded');

//     content.slideToggle(400);

// });

</script>





@if(Auth::user()->active==1 )

<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>

@endif

<script>

    $.ajaxSetup({

        headers:

        {

            'X-CSRF-Token': $('input[name="_token"]').val()

        }

    });

    $(document).ready(function() {

        $('#superid').bootstrapValidator({

        // To use feedback icons, ensure that you use Bootstrap v3.1.0 or later

        feedbackIcons: {

            valid: 'glyphicon glyphicon-ok',

            invalid: 'glyphicon glyphicon-remove',

            validating: 'glyphicon glyphicon-refresh'

        },

        fields: {

            code: {

                validators: {



                    notEmpty: {

                        message: 'Please Enter Supervisor Code'

                    },

                    remote: {

                        type: 'POST',

                        url: '{{ URL::to('fscemployee/super') }}',

                        message: 'The  Supervisor Code not available',

                        delay: 2000





                    }     





                }

            },



            

            

        }

    })

    .on('success.form.bv', function(e) {



        $('#success_message').slideDown({ opacity: "show" }, "slow") // Do something public.

        $('#superid').data('bootstrapValidator').resetForm();



        // Prevent form submission

        e.preventDefault();



        // Get the form instance

        var $form = $(e.target);



        // Get the BootstrapValidator instance

        var bv = $form.data('bootstrapValidator');



        // Use Ajax to submit form data

        $.post($form.attr('action'), $form.serialize(), function(result) {



            console.log(result);

        }, 'json');

    });

});







$(document).ready(function() {

    $('#superid1').bootstrapValidator({

        // To use feedback icons, ensure that you use Bootstrap v3.1.0 or later

        feedbackIcons: {

            valid: 'glyphicon glyphicon-ok',

            invalid: 'glyphicon glyphicon-remove',

            validating: 'glyphicon glyphicon-refresh'

        },

        fields: {

            code1: {

                validators: {



                    notEmpty: {

                        message: 'Please Enter Supervisor Code'

                    },

                    remote: {

                        type: 'POST',

                        url: '{{ URL::to('fscemployee/super1') }}',

                        message: 'The  Supervisor Code not available',

                        delay: 2000





                    }     





                }

            },



            

            

        }

    })

    .on('success.form.bv', function(e) {

        $('#success_message').slideDown({ opacity: "show" }, "slow") // Do something public.

        $('#superid1').data('bootstrapValidator').resetForm();



        // Prevent form submission

        e.preventDefault();



        // Get the form instance

        var $form = $(e.target);



        // Get the BootstrapValidator instance

        var bv = $form.data('bootstrapValidator');



        // Use Ajax to submit form data

        $.post($form.attr('action'), $form.serialize(), function(result) {

            console.log(result);

        }, 'json');

    });

});



</script>



<?php 

if(empty($remainder->emp_out))

{

   if($employee->type !='user')

   {

    if(isset($remainder->remainder_date))

    {

        $remday = $remainder->remainder_date;

        $rem3 = date('Y-m-d', strtotime('-3 days', strtotime($remday)));

        $rem2 = date('Y-m-d', strtotime('-2 days', strtotime($remday)));

        $rem1 = date('Y-m-d', strtotime('-1 days', strtotime($remday)));

        $rem4 = date('Y-m-d', strtotime('-0 days', strtotime($remday)));

        $beforethreeday = strtotime($rem3);

        $enddate = strtotime($remday);

        $current = date('Y-m-d');

        if($current==$rem3 || $current==$rem2 || $current==$rem1) 

        { 

            ?>

            @if (session()->has('success')) 

            <script>

                $(window).load(function(){        

                   $('#myModalremainder').modal('show');

               }); 

           </script>

           @endif

           <div id="myModalremainder" class="modal fade" role="dialog">

              <div class="modal-dialog">

                <!-- Modal content-->

                <div class="modal-content">

                  <div class="modal-header">

                      <h4 class="modal-title">Clock Out Remainder </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                </div>

                <div class="modal-body">

                 <p>You did not clock out previously <br> Please contact your Admin to clock out then after you can clock in.</p>

             </div>

             <div class="modal-footer">

                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

            </div>

        </div>



    </div>

</div>

<?php 

} else { ?>



    <script type="text/javascript">

        $(document).ready(function(){

            $("#myModalremainder").modal({

                backdrop:'static',

                keyword:'false',

                show: true,

            });



 //            $('.close').click(function(){

 //      // alert();

 //      $('#newmyModal').removeClass('in');

 //  })



 //            $('.modal-footer .btn-default').click(function(){

 //     //  alert();

 //     $('#newmyModal').removeClass('in');

 // })



        }); 

    </script>

    <div id="myModalremainder" class="modal fade" role="dialog">

      <div class="modal-dialog">

        <!-- Modal content-->

        <div class="modal-content">

          <div class="modal-header">



            <h4 class="modal-title">Clock Out Remainder</h4>

        </div>

        <div class="modal-body">

            <p>You did not clock out previously <br> Please contact your Admin to clock out then after you can clock in.</p>

        </div>

        <div class="modal-footer">

            <a href="{{ route('fscemployee.logout') }}" onclick="event.preventDefault();  document.getElementById('logout-form').submit();" class="btn btn-default"><i class="fa fa-sign-out sidebar-icon"></i><span>Log Out</span></a>

            <form id="logout-form" action="{{ route('fscemployee.logout') }}" method="POST" style="display: none;">

                {{ csrf_field() }}

            </form>

        </div>

    </div>



</div>

</div>

<?php }}}}?>











<!--Add plus Conversation Value Model Start-->

<div class="modal fade" id="basicExampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

   <div class="modal-dialog" role="document">

      <div class="modal-content">

         <div class="modal-header">

             <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                <span aria-hidden="true">&times;</span>

            </button>

            <h4 class="modal-title" id="exampleModalLabel">Related</h4>



        </div>

        <form action="" method="post" id="ajax1">

            {{csrf_field()}}

            <div class="modal-body">

               <input type="text" id="newrelatednames" name="newopt"  class="form-control" placeholder="Related Name"/>

           </div>

           <div class="modal-footer">

               <button type="button" id="addrelatedname" class="btn btn-primary">Save</button>

               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

           </div>

       </form>

   </div>

</div>

</div>

<!--Add plus Conversation value Model End-->

<div class="modal fade" id="howtodoresp" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

   <div class="modal-dialog" role="document">

      <div class="modal-content">

         <div class="modal-header">

             <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                <span aria-hidden="true">&times;</span>

            </button>

            <h4 class="modal-title" id="exampleModalLabel">HowToDo</h4>



        </div>

        <div class="modal-body">

           <input type="text" id="newrelatednames" name="newopt"  class="form-control" placeholder="Related Name"/>

       </div>

       <div class="modal-footer">

           <button type="button" id="addrelatedname" class="btn btn-primary">Save</button>

           <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

       </div>



   </div>

</div>

</div>



<script>
    function updateStatus(status, id, employeeId, clientid) {
        $.ajax({
            url: '/update-status',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}', // CSRF token for Laravel
                addstatus: status,
                id: id,
                employee_id: employeeId  // Pass both id and employee_id here
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = '/fscemployee/customer/' + clientid + '/edit?action=eeres';
                } else {
                    alert('Failed to update status');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            }
        });
    }
    function updateStatustax(status, id, employeeId, clientid) {
        $.ajax({
            url: '/update-taxstatus',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}', // CSRF token for Laravel
                addstatus: status,
                id: id,
                employee_id: employeeId  // Pass both id and employee_id here
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = '/fscemployee/customer/' + clientid + '/edit?action=eeres';
                } else {
                    alert('Failed to update status');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            }
        });
    }

    
</script>
<script>
    function startAction(recordId) {
    // Get current date and time
    var currentDate = new Date();
    var formattedDate = currentDate.toLocaleString('en-GB'); // This will return the date in 'DD/MM/YYYY, HH:MM:SS' format.

    // Now you can pass the recordId and the current date/time to your backend
    $.ajax({
        url: '/insert-start-record',  // Replace with your backend route
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',  // CSRF token for security
            recordId: recordId,  // Pass the record ID to identify the record
            startTime: formattedDate,  // Pass the current date/time when the action starts
        },
        success: function(response) {
            // Handle success (e.g., show a success message or log a message)
            console.log('Record started at ' + formattedDate);
            

            // Hide all Start buttons and show only the End button for the selected record
            // Find all Start buttons and hide them
            document.querySelectorAll('.start-btn').forEach(function(button) {
                button.style.display = 'none';
            });

            // Show the End button for the current record
            var endButton = document.getElementById('end-' + recordId);
            endButton.style.display = 'inline-block';
            endButton.style.backgroundColor = 'red';  // Set the End button's background color to red
            
            // Optional: You can add any other logic you want to update the record's status in the UI (like updating the row).
        },
        error: function(err) {
            // Handle any errors
            console.log('Error while starting the record');
        }
    });
}

// End action to toggle between the start and end buttons (optional).
function endAction(recordId) {
    // Your logic to end the record, could be sending a request to mark it as ended
    console.log('Record ' + recordId + ' has been ended.');

    // Hide the End button and show the Start button again (Optional)
    document.getElementById('end-' + recordId).style.display = 'none';
    document.getElementById('start-' + recordId).style.display = 'inline-block';
}
</script>

@endsection