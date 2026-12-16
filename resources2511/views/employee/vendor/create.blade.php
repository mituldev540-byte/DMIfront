@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
    
@media (min-width: 768px) {
    #businessTypeTable_wrapper div.dataTables_filter label {
        margin-left: -100px; /* or a smaller negative margin */
    }
}

@media (min-width: 768px) {
    #titleTable_wrapper div.dataTables_filter label {
        margin-left: -100px; /* or a smaller negative margin */
    }
}

    input[type=checkbox], input[type=radio] {
    margin: 4px 0 0;
    margin-top: 1px\9;
    line-height: normal;
    width: 20px;
    height: 20px;
    position: absolute;
}
     .select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #2fa6f2 !important;
    border-radius: 0 !important;
}
span.select2.select2-container.select2-container--default.select2-container--below.select2-container--open:focus
.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 34px !important;
    user-select: none;
    -webkit-user-select: none;
}
span.select2.select2-container.select2-container--default.select2-container--above.select2-container--open:focus, span.select2.select2-container.select2-container--default.select2-container--below.select2-container--open:focus, span.select2.select2-container.select2-container--default.select2-container--below.select2-container--open:focus {
    background-color: rgb(255,250,205) !important;
}
    .modal-dialog {
	max-width: 600px;
}
    .btn-1 {
	padding: 5px 9px;
}
    .btn_new_cancel{
        padding: 0px !important;
        width: 78px !important;
        height: 26px !important;
        border-radius: 7px !important;
        margin-left: 0 !important;
    }
input[type="file"] {
opacity : 1 !important;
right: -17px !important;
}
ul.curency li {
    border: 1px solid;
    padding: 5px 10px;
    margin-bottom: 7px;
    list-style: none;
}
#listservice ul.curency li,
#listproduct ul.curency li {
	display: flex;
	justify-content: space-between;
	align-items: center;
}
  .select2-container--default .select2-selection--single .select2-selection__rendered{font-size:16px !important;padding:2px 0px 0px 0px  !important;}
   .select2-container--default .select2-selection--single {background-color: #fff;border-radius: 4px;border: 2px solid #2fa6f2;}
   .nex1:hover, .nex1:focus {background-color:transparent;}
   .ag{position: relative;top: -25px;font-size: 13px;left: -100px;}
   .ps_mr{width:13% !important;}
   .ps_firstname{
   width:28% !important;
   }
   .ps_middlename{width:8% !IMPORTANT;}
   .green-border {background-color: #003b6d !important;}
   .breadcrumb>li.ddd.active1 a{background: green !important;}
   .title-form-group p {font-size: 16px;line-height: 30px;}   
   .tess{text-align: left;float: right;font-size: 11px;margin-right: 20px;}
   .star-required1{color: transparent;}
   .fsc-reg-sub-header {padding-left: 0;}
   .pager li>a, .pager li>span {width: 93px;}
   .nav-pills > li.active > a, .nav-pills > li.active > a:focus, .nav-pills > li.active > a:hover {color: #fff;background-color: green;}
   .bread
   .title-form-group p{ font-size:12px}
   li.next {width: 93px;font-size: 16px;padding: 0 0 10px 0;}
   /*.ac{margin-left:0.7%;}*/
   .nav-pills > li > a {
   border-radius: 0 !important;
   }
   li.previous{
   width: 93px;
   font-size: 16px;
   padding: 0 0 10px 0;
   }
   .fsc-reg-sub-header-div{border-radius: 0;padding: 6px 4%;border-top: 2px solid #fff;border-bottom: 2px solid #fff;}
   .breadcrumb {
   padding: 0px;
   background: #D4D4D4;
   list-style: none; 
   overflow: hidden;
   margin-top: -20px;
   }
   .breadcrumb>li+li:before {padding: 0;}
   .breadcrumb li { 
   float: left; 
   width: 24%;
   text-align: center;
   font-size: 15px;
   }
   .breadcrumb li.active a {
   background: brown;             
   background: green; 
   }
   .breadcrumb li.completed a {
   background: brown; 
   background: hsla(153, 57%, 51%, 1); 
   }
   .breadcrumb li.active a:after {
   border-left: 30px solid green ;
   }
   .buttton-box ul {display: flex;	justify-content: center;	list-style: none;	column-gap: 15px;	padding: 0;	margin: 0;}
   /* ul.nav.nav-tabs.tabs1 {
        padding: 12px;
        background: #fffaf4 !important;
        border: 1px solid #df820f !important;
    }
    ul.nav.nav-tabs.tabs1>li>a {
        background: #ffe2bf !important;
        color: black !important;
        border: 1px solid #ff9a1e !important;
    }
    ul.nav.nav-tabs.tabs1 > li.active > a, ul.nav.nav-tabs.tabs1 > li.active > a:focus, ul.nav.nav-tabs.tabs1 > li.active > a:hover {
        border: 1px solid #945201;
        background: #ff9a1e !important;
        color: #ffffff !important;
    } */
   .breadcrumb li.completed a:after {
   border-left: 30px solid hsla(153, 57%, 51%, 1);
   } 
   .breadcrumb li a {width: 95%;
   color: white;
   text-decoration: none; 
   padding: 5px 0 5px 45px;
   position: relative; 
   display: block;
   float: left;
   }
   .breadcrumb li a:after { content: " "; display: block; width: 0; height: 0;border-top: 50px solid transparent; border-bottom: 50px solid transparent;border-left: 30px solid hsla(0, 0%, 83%, 1);position: absolute;top: 50%;margin-top: -50px; left: 100%;z-index: 2; } 
   .breadcrumb li a:before { content: " "; display: block; width: 0; height: 0;border-top: 50px solid transparent;border-bottom: 50px solid transparent;border-left: 30px solid white;position: absolute;top: 50%;margin-top: -50px; margin-left: 1px;left: 100%;z-index: 1; }  
   .breadcrumb li:first-child a {padding-left: 15px;width: 100%;border-radius: 0;background:green;}
   .content-wrapper {height: 100%;}
   .breadcrumb li:nth-o a {padding-left: 15px;width: 100%;border-radius: 0;background: green;}
   .pager .disabled>a, .pager .disabled>a:focus, .pager .disabled>a:hover, .pager .disabled>span {color: #fff;cursor: not-allowed;background-color: #428bca;font-size: 14px;}
   .pager li>a, .pager li>span {display: inline-block;padding: 5px 14px;background-color: #0472d0;border: 1px solid #ddd;border-radius: 15px;font-size: 14px;color: #fff;}
   .error{font-size: 16px;color: #ff0000;font-weight: normal;}
   .breadcrumb li a:hover { background:green !important; }
   .breadcrumb li a:hover:after { border-left-color: green  !important; }
   .nav-tabs>li{width:25%;}
   .nav-tabs>li>a { height:40px; }
   .tess { text-align:right; position:absolute; font-size:11px; margin:22px 16px 0 0; right:0; width:100%; }
   .star-required { color:red; position:absolute; }
   .fieldGroup { width:100%; display:inline-block; border-bottom:2px solid #512e90; padding-bottom:20px; }
   .fieldGroup:last-child { border-bottom:transparent; }
   .Red{background-color:red !important;color:#fff !important}
   .Blue{background-color:rgb(124, 124, 255) !important;color:#fff !important}
   .Green{background-color:#00ef00 !important;color:#fff !important}
   .Yellow{background-color:Yellow !important;color:#555 !important}
   .Orange{background-color:Orange !important;color:#fff !important}
   .btn3d.btn-info { background:linear-gradient(#e7f3ff, #74b7fd); font-size:11px; padding:9px 10px; color:#000000; font-weight:600; border:1px solid #000; width:100%; transition:0.2s; text-align:center; box-shadow:0 4px 5px 0 rgba(0,0,0,0.14), 0 1px 10px 0 rgba(0,0,0,0.12), 0 2px 4px -1px rgba(0,0,0,0.3); -webkit-box-shadow:0 4px 5px 0 rgba(0,0,0,0.14), 0 1px 10px 0 rgba(0,0,0,0.12), 0 2px 4px -1px rgba(0,0,0,0.3); }
   .btn3d.btn-info:hover, .btn3d.btn-info.active { background:linear-gradient(#74b7fd, #e7f3ff); transition:0.2s; }
   .fsc-form-label { display:block; text-align:right; }
   .tab-content>.tab-pane { padding:20px 0; }
   .btnNext { float:right; }
   .btnPrevious { float:left; }
   .ps_main { float:left; }
   .ps_mr { float:left; width:18%; margin-right:1%; }
   .ps_firstname { float:left; width:33%; margin:0 1%; }
   .ps_middlename { float:left; width:10%; margin:0 1%; }
   .ps_lastname { float:left; width:31%; margin-left:1%; }
   .form-control1 {width: 100%;line-height: 1.44;color: #555 ;border: 2px solid #286db5;border-radius: 3px;transition: border-color ease-in-out .15s;padding: 8px 3px 8px 8px!important;}
   .center_main {  width:100%; text-align:center; }
   .center_tab { display:inline-block; width:170px; margin:0 10px; }
   .ser:nth-of-type(odd) {padding: 15px 0;width: 100%; background-color:#e8f7fd;margin: auto;}
   .ser:nth-of-type(even) {background-color:#fff5dd;padding: 15px 0;width: 100%;margin: auto;}
   .bg-color{background: #bdbdbd;width: 100%;margin: 0 auto 16px auto !important;padding: 5px 0; color:#fff;}
   .select2-container--default.select2-container--focus .select2-selection--multiple, .select2-container--default .select2-search--dropdown .select2-search__field {border-color: #3c8dbc !important;border: 2px solid #2fa6f2;border-radius: 4px;}
   .select2-container--default .select2-selection--multiple{border: 2px solid #2fa6f2; height:40px;}
   .select2-container--default .select2-selection--single{ height:40px; line-height:40px; }
   .select2-container--default .select2-selection--single .select2-selection__arrow{ top:5px; right: 3px;}
   .select2-container--default .select2-selection--single .select2-selection__arrow b{ border-color:#000  transparent transparent transparent;}
   .bfh-phone.form-control:not(select){  }
   .phone.form-control:not(select){   }
   .bfh-phone.form-control:focus(select){ color:#000; }
   .multiselectbox .select2-container{width:100%!important;}
   .select2.select2-container {
    width: 100% !important;
}
@media only screen and (max-width: 1170px){
.nav-tabs > li {
    margin: 2px 0 0 3px;
}
}
@media only screen and (max-width: 530px){
.nav-tabs > li {
    width: 48% !important;
}
}


    #clientid-error {

        position: absolute;

    }

    .nex1:hover, .nex1:focus {

        background-color: transparent;

    }

    .ag {

        position: relative;

        top: -25px;

        font-size: 13px;

        left: -100px;

    }

    .green-border {

        background-color: #003b6d !important;

    }

    .breadcrumb {

        background: #fff2b3;

        border: 2px solid #103b68;

    }

    .resactab2{

        width: 29% !important;

    }

    

    .resactab3{

        width: 18% !important;

    }

    .breadcrumb li a {

        color: #103b68;

    }

    .breadcrumb > li.ddd.active1 a {

        background: green !important;

    }

    .title-form-group p {

        font-size: 16px;

        line-height: 30px;

    }

    .tess {

        text-align: left;

        float: right;

        font-size: 11px;

        margin-right: 20px;

    }

    .star-required1 {

        color: transparent;

    }

    .fsc-reg-sub-header {

        padding-left: 0;

    }

    .pager li > a, .pager li > span {

        width: 93px;

    }

    .Branch h1 {

        line-height: 35px;

    }

    .services2,.services3,.services4,.services5 .border .col-md-12 {

        border: 1px solid #cccccc;

        padding: 15px 0px !important;

        margin-bottom: 15px !important;

    }

    .nav-pills > li.active > a, .nav-pills > li.active > a:focus, .nav-pills > li.active > a:hover {

        color: #fff;

        background-color: green;

    }

    .bread

    .title-form-group p {

        font-size: 12px

    }

    li.next {

        width: 93px;

        font-size: 16px;

        padding: 0 0 10px 0;

    }

    .nav-pills > li > a {

        border-radius: 0 !important;

    }

    li.previous {

        width: 93px;

        font-size: 16px;

        padding: 0 0 10px 0;

    }

    .fsc-reg-sub-header-div {

        border-radius: 0;

        padding: 6px 4%;

        border-top: 2px solid #fff;

        border-bottom: 2px solid #fff;

    }

    .breadcrumb {

        padding: 0px;

        list-style: none;

        overflow: hidden;

        margin-top: -2px;

    }

    .breadcrumb > li + li:before {

        padding: 0;

    }

    .breadcrumb li {

        float: left;

        width: 24.6%;

        text-align: center;

        font-size: 15px;

        color: #103b68;

    }

}

.breadcrumb li.active a {

    background: brown;

    background: green;

}

.breadcrumb li.completed a {

    background: brown;

    background: hsla(153, 57%, 51%, 1);

}

.breadcrumb li.active a:after {

    border-left: 30px solid green;

}

.breadcrumb li.completed a:after {

    border-left: 30px solid hsla(153, 57%, 51%, 1);

}


.breadcrumb li a:after {

    content: " ";

    display: block;

    width: 0;

    height: 0;

    border-top: 50px solid transparent;

    border-bottom: 50px solid transparent;

    border-left: 30px solid #fff2b3;

    position: absolute;

    top: 50%;

    margin-top: -50px;

    left: 100%;

    z-index: 2;

}

.breadcrumb li.selected-bg a:after {

    content: " ";

    display: block;

    width: 0;

    height: 0;

    border-top: 50px solid transparent;

    border-bottom: 50px solid transparent;

    border-left: 30px solid green;

    position: absolute;

    top: 50%;

    margin-top: -50px;

    left: 100%;

    z-index: 2;

}

.form-group.bg-color.has-success label {

    color: #fff;

}

.breadcrumb li a:before {

    content: " ";

    display: block;

    width: 0;

    height: 0;

    border-top: 50px solid transparent;

    /* Go big on the size, and let overflow hide */

    border-bottom: 50px solid transparent;

    border-left: 30px solid #103b68;

    position: absolute;

    top: 50%;

    margin-top: -50px;

    margin-left: 1px;

    left: 100%;

    z-index: 1;

}

.breadcrumb li a {

    border-top: 0 !important;

}

.breadcrumb li:first-child a {

    background: green;

    padding-left: 15px;

    width: 100%;

    color: #fff;

}

.breadcrumb li:first-child a:after {

    border-left: 30px solid green;

}

.breadcrumb li.selected-bg a {

    background: green;

    color: #fff;

}

li.previous.previous1 a {

    background: linear-gradient(to top, #ffcc99 0%, #ff6600 100%);

    margin-right: 20px;

}

.content-wrapper {

    height: 100%;

}

.breadcrumb li:nth-o a {

    padding-left: 15px;

    width: 100%;

    border-radius: 0;

    background: green;

}

.pager {

    top: auto;

    bottom: 4px;

    right: 25px;

    position: relative !important;

    display: table !important;

    float: right !important;

}

.pager .disabled > a, .pager .disabled > a:focus, .pager .disabled > a:hover, .pager .disabled > span {

    color: #fff;

    cursor: not-allowed;

    background-color: #428bca;

    font-size: 14px;

}

.pager li > a, .pager li > span {

    display: inline-block;

    padding: 5px 14px;

    background-color: #0472d0;

    border: 1px solid #ddd;

    border-radius: 15px;

    font-size: 14px;

    color: #fff;

}

.error {

    font-size: 16px;

    color: #ff0000;

    font-weight: normal;

}

.breadcrumb li a:hover {

    background: green !important;

    color: #fff;

}

.breadcrumb li a:hover:after {

    border-left-color: green !important;

}

.nav-tabs > li {

    width: 25%;

}

.nav-tabs > li > a {

    height: 40px;

}

.tess {

    text-align: right;

    position: absolute;

    font-size: 11px;

    margin: 22px 40px 0 0;

    right: 0;

    width: 100%;

}

.star-required {

    color: red;

    position: absolute;

}

.fieldGroup {

    width: 100%;

    display: inline-block;

    border-bottom: 2px solid #512e90;

    padding-bottom: 20px;

}

.fieldGroup:last-child {

    border-bottom: transparent;

}

.Red {

    background-color: red !important;

    color: #fff !important

}

.Blue {

    background-color: rgb(124, 124, 255) !important;

    color: #fff !important

}

.Green {

    background-color: #00ef00 !important;

    color: #fff !important

}

.Yellow {

    background-color: Yellow !important;

    color: #555 !important

}

.Orange {

    background-color: Orange !important;

    color: #fff !important

}

.btn3d.btn-info {

    background: linear-gradient(#e7f3ff, #74b7fd);

    font-size: 11px;

    padding: 9px 10px;

    color: #000000;

    font-weight: 600;

    border: 1px solid #000;

    width: 100%;

    transition: 0.2s;

    text-align: center;

    box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);

    -webkit-box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);

}

.btn3d.btn-info:hover, .btn3d.btn-info.active {

    background: linear-gradient(#74b7fd, #e7f3ff);

    transition: 0.2s;

}

.fsc-form-label {

    display: block;

    text-align: right;

}

.tab-content > .tab-pane {

    padding: 20px 0;

}

.btnNext {

    float: right;

}

.btnPrevious {

    float: left;

}

.ps_main {

    float: left;

}

.ps_mr {

    float: left;

    width: 14%;

    margin-right: 1%;

}

.ps_firstname {

    float: left;

    width: 33%;

    margin: 0 1%;

}

.ps_middlename {

    float: left;

    width: 10%;

    margin: 0 1%;

}

.ps_lastname {

    float: left;

    width: 33%;

    margin-left: 1%;

}

.form-control {

    font-size: 14px !important;

}

.form-control1 {

    width: 100%;

    line-height: 1.44;

    color: #555;

    border: 2px solid #286db5;

    border-radius: 3px;

    transition: border-color ease-in-out .15s;

    padding: 8px 3px 8px 8px !important;

}

.clientid2-error {

    color: red !important;

    font-size: 20px;

}

.center_main {

    width: 100%;

    text-align: center;

}

.center_tab {

    display: inline-block;

    width: 170px;

    margin: 0 10px;

}

.ser:nth-of-type(odd) {

    padding: 15px;

    width: 100%;

    background-color: #e8f7fd;

    margin: auto;

    border: solid 1px #d2c292;

}

.ser:nth-of-type(even) {

    background-color: #fff5dd;

    padding: 15px 0;

    width: 100%;

    margin: auto;

    border: solid 1px #d2c292;

}

.bg-color {

    background: #286db5;

    width: 100%;

    margin: 0 auto 16px auto !important;

    padding: 5px 0;

    color: #fff;

    border: 0;

}

.bg-color .form-control {

    background: #fff !important;

}

.breadcrumb li.selected-bg a:before {

    border-left: 30px solid #fff;

}

.pager.wizard {

    display: block !important;

    width: 100%;

    right: 0px;

}

.pager.wizard li.next.previous2 {

    float: right;

    margin-right: 0px;

}

.pager.wizard li.previous.previous1 a {

    margin-left: 0px !important;

}

.clientidbox {

    position: relative;

}

.clientidbox .error.help-block {

    position: absolute !important;

    top: 28px;

}

.tab-content > .tab-pane {

    padding: 10px 0 !important;

}

.breadcrumb > li + li:before {

    display: none;

}

textarea.form-control {

}

@media (max-width: 1032px) {

    .breadcrumb li a {

        height: 65px;

    }

    .tab_1 {

        line-height: 3;

    }

    .tab2 {

        line-height: 3;

    }

    .tab3 {

        line-height: 3;

    }

}

@media (max-width: 1023px) {

    .tab2 {

        line-height: 1.5;

    }

}

@media (max-width: 856px) {

    .tab_1 {

        line-height: 1.5;

    }

}

@media (max-width: 767px) {

    .tab_1 {

        line-height: 3;

    }

}

@media (max-width: 618px) {

    .tab_1 {

        line-height: 1.5;

    }

}

@media (max-width: 580px) {

    .breadcrumb li {

        width: 50%;

        margin: 0px !important;

        border: 1px solid;

    }

    .breadcrumb li a:before {

        display: none;

    }

    .breadcrumb li a:after {

        display: none;

    }

    .breadcrumb li a {

        padding: 5px 5px 10px 10px;

        height: 43px;

    }

    .tab_1, .tab1, .tab2, .tab3 {

        line-height: 2;

    }

}

.clear{clear: both;}

.brd_border{border: 1px solid #cccccc; padding: 15px 0px!important;margin-bottom: 15px !important;     border-bottom: none; padding-bottom: 0px!important;    margin-bottom: 0px!important;}

.border.show_lic_price_2 .col-md-12{    margin-bottom: 0px!important;}

.services2, .services3, .services4, .services5 .border .col-md-12{border: none; padding: 15px 0px; margin-bottom: 0px;  border-bottom: 1px solid #ccc; }

.brd_div:last-child{border-bottom: 0px!important;}

.services5 .border:last-child .col-md-12{ border-bottom: none!important; }

.displynoneonetimeservices{display: none!important;}

.displynonemonthlyservices{display: none!important;}

.displynonequarterlyservices{display: none!important;}

.displynonehalfyearlyservices{display: none!important;}

.displynoneyearlyservices{display: none!important;}

.Resdentialbreadcrumb li {

   width: 15.6% !important;

}

.btnNext,.btnPrevious{background: linear-gradient(to top, #ffcc99 0%, #ff6600 100%) !important;  width: 125px !important;  border: 1px solid #ddd !important;  border-radius: 15px;  color: #000 !important; }
.select2-container .select2-selection--single .select2-selection__rendered {line-height: 19px !important;font-size: 14px !important;}
#basicTeamListModal table {display: table !important;}
.Branch h4 ,.Branch h1{margin: 0;}
a i.fa.fa-trash {line-height: 0.9;border-radius: 3px;background: transparent;}
.nav.nav-tabs.tabs1.tabList li {width: 49% !important;}
.nav.nav-tabs.tabs1.tabList li a {height: auto;}
input[type="file"] {opacity: 1 !important;position: unset;text-align: left !important;}
ul.d-flex.justify-between {display: flex;justify-content: space-between;padding: 0;margin: 0;list-style: none;align-items: center;}
.btn-box > ul > li > button {margin-bottom: 0;}

.form-tab-title, .Branch {
	padding: 4px 0px !important;
	width: 68% !important;
	margin-left: 16% !important;
	margin-right: 20% !important;
}
.modal-dialog {
	width: 600px;
	margin: 30px auto;
}
.p-0{
        padding: 0 ;
    }
@media (max-width: 1400px) and (min-width: 1200px) {
  .form-group > .col-lg-5 {
    width: 55%;
  }
}
@media (max-width: 1200px) {
  .breadcrumb > li{width: calc(50% - 4px) !important;}
  .breadcrumb > li>a{height: auto !important;width: 100%  !important;}
  .breadcrumb li a::before,.breadcrumb li a::after,.breadcrumb li.selected-bg a::after,.breadcrumb li.selected-bg a::before{display: none;}
}


@media (max-width:991px) {
  #tab4 label.col-md-3.col-xs-12 {text-align: left;}
  .error {padding-left: 15px !important;margin-top: 5px;}
  #bcard-preview {
	max-width: 200px !important;
	margin-top: 15px;
}
}
@media (max-width:768px) {
    .col-xs-3 {
        width: 100%;
        margin-bottom: 5px;
    }
    .col-xs-4 {
        width: 100%;
        margin-bottom: 5px;
    }
    .p-0{
        padding: 0 15px;
    }
    .col-md-1 {
        margin-bottom: 5px;
    }
}
@media (max-width: 666px) {
  .content-header.page-title h2 {text-align: center;}
}



@media (max-width: 500px) {
  .breadcrumb > li{width: calc(100% - 4px) !important;}
  .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9 {width: 100%;}
  .name-box .row .mf-box {padding-left: 15px !important;	padding-right: 15px !important;}
  .pm-btn {margin-top: 10px;}

}

@media (max-width: 480px) {
  #tab4 ul.tabs1 > li {
    width: calc(100% - 10px) !important;
  }
}

.pm-btn {
    display: flex;
}
</style>

<script src="https://rawgit.com/RobinHerbots/Inputmask/4.x/dist/jquery.inputmask.bundle.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>

<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>

<script type="text/javascript"

src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>
<script>

    $(".ext").mask("99999");
    $("#federal_id").mask("99-9999999");
     $('#motelephoneile1').mask("(999) 999-9999");
     $('#motelephoneile').mask("(999) 999-9999");
     $('#contact_telno1').mask("(999) 999-9999");
     $('#contact_telno2').mask("(999) 999-9999");
     
     $('#contact_fax').mask("(999) 999-9999");
     $('#business_fax').mask("(999) 999-9999");
     
              
    $("#contact_number11").mask("a999999");
    $(".ext").mask("99339");
    $("#zip").mask("99999");
    $("#company_zip").mask("99999");
    $("#second_zip").mask("99999");

      $("#contactnumber").mask("(999) 999-9999");
    $("#support_contactnumber").mask("(999) 999-9999");
    $("#csr_contactnumber").mask("(999) 999-9999");
    $("#contact_telno1").mask("(999) 999-9999");
    $("#contact_telno2").mask("(999) 999-9999");

    $("#zip").mask("99999");
    $(".routingnumber").mask("999999999");
</script>
<div class="main">
    <section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{url('employee/empresidentialLendor?tab=tab4primary')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Vendor</h3>
      </div>
   </div>
</section>

    <section class="content">

        <div class="row">

            <div class="col-md-12">

                <div class="">

                    <div class="">

                        <h3 class="box-title" style="margin-top:13px !important;"></h3>

                        <div class="box-tools pull-right">

                        </div>

                    </div>

                    <div class="col-md-12">

                        <div class="panel with-nav-tabs panel-primary">

                            <div class="panel-heading">

                            </div>

                        <style type="text/css">
  .agenthr{

    margin-top: 20px;
    margin-bottom: 20px;
    border: 0;
    border-top: 1px solid #2fa6f2;

  }
  .form-horizontal .control-label {
    padding-top: 4px!important;
}
    .w-2{
        width:20% !important;
    }
    .w-9{
         width:9% !important;
    }
    .w-13{
         width:13% !important;
         padding:0px 5px!important;
    }
    .w-15{
         width:15% !important;
    }
    .w-8{
        width:80% !important;
    }

  .datepicker.datepicker-dropdown.dropdown-menu.datepicker-orient-left.datepicker-orient-top{
    z-index: 9999 !important;
  }
    body{
        font-size: 13px !important;
    }
    
    .form-control, .form-control-insu{
        border: 1px solid #2fa6f2 !important;
    }
    .pointerevnent_none{
        pointer-events: none;
    }
    #basicTeamListModal .dataTables_filter input {
    width:75% !important;
    }
</style>

<form method="post" id="bankingsetup_form" action="{{route('empvendor.store')}}"
class="form-horizontal" name="clientname" enctype="multipart/form-data">
{{csrf_field()}}
<div id="smartwizard" class="smartwizard21"  style="display: "; >
   <ul class="breadcrumb nav nav-pills"style="margin-bottom:0px !important;" id="mytabs">
      <li class="active resactab pointerevnent_none"><a href="#tab1" data-toggle="tab"> Step 1 -- Basic Info </a></li>
      <li class="resactab1 pointerevnent_none"><a href="#tab2" data-toggle="tab">Step: 2 --- Contacts</a></li>
      <li class="resactab2 pointerevnent_none"><a href="#tab3" data-toggle="tab">  <span class="servicenameget">Step: 3 --- Product</span> Information</a></li>
      <li class="resactab3 pointerevnent_none"><a href="#tab4" data-toggle="tab">Step: 4 --- Other</a></li>
  </ul>

  <div class="panel-body">
   <div class="tab-content">
      <div class="tab-pane  active" id="tab1">
          <div class="Branch" style=" margin-left: 5%;">
            <h4>Basic Information</h4>
        </div>
        <br/>
        @php
          $businessTypes = \App\Models\BusinessType::all();
        @endphp
        <div class="form-group {{ $errors->has('entity') ? ' has-error' : '' }}" id="entitys">
          <label class="control-label col-lg-4 col-md-3">Type of Business : </label>
          <div class="col-lg-5 col-md-7 ac">
           <div class="row">
            <div class="col-md-10 col-xs-10" style="position: relative;">
              <select name="entity" id="entity" class="form-control fsc-input entitys">
                <option value=''>---Select---</option>
                    @foreach ($businessTypes as $businessType)
                        <option value="{{ $businessType->business_name }}">{{ $businessType->business_name }}</option>
                    @endforeach
              </select> 
            </div>
            <div class="col-md-2 col-xs-2 pm-btn" style="padding-left: 0px;">
              <a href="" data-toggle="modal" data-target="#addContact" class="btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
             
              <a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="btn btn-primary"><i class="fa fa-minus"></i></a>      
            </div>
          </div>
      </div>
    </div>
    <div class="form-group businessshow {{ $errors->has('business_catagory_name') ? ' has-error' : '' }}" id="business_catagory_name_2" style="display:none;">
      <label class="control-label col-lg-4 col-md-3 serviceprovide">Business (Service we provide): <span class="star-required">*</span></label>
      <div class="col-lg-5 col-md-7 ac">
       <div class="row">
        <div class="col-md-12 multiselectbox">
         <select name="business_catagory_name[]" id="business_catagory_name" multiple class=" form-control fsc-input category1">
          <option value=''>---Select Business Category---</option>
          @foreach($category as $cate)
          <option value='{{$cate->id}}'>{{$cate->business_cat_name}}</option>
          @endforeach
        </select>
      </div>
    </div>
    @if ($errors->has('business_catagory_name'))
    <span class="help-block">
     <strong>{{ $errors->first('business_catagory_name') }}</strong>
   </span>
   @endif
 </div>
</div>

@php $businesstypes = DB::table('other_businesstypes')->orderby('businesstype', 'asc')->get(); 
@endphp

<div class="form-group categoryshow " id="business_catagory_name_2" style="display:none;">
  <label class="control-label col-lg-4 col-md-3">Other Business: </label>
    <div class="col-lg-5 col-md-7 ac">
        <div class="row">
            <div class="col-md-10">
                <select class="form-control categorys2" name="categorys">
                    <option value="">Select</option>
                    @foreach($businesstypes as $cate)
                    <option value="{{$cate->businesstype}}">{{$cate->businesstype}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 pm-btn" style="padding-left: 0px;">
                <a href="#" data-toggle="modal" data-target="#otherbusinessModal" class="btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
                <a href="#" data-toggle="modal" data-target="#otherbusinessModal4" class="btn btn-primary"><i class="fa fa-minus"></i></a> 
            </div>
        </div>
    </div>
</div>

<div class="form-group {{ $errors->has('business_name') ? ' has-error' : '' }}">
  <label class="control-label col-lg-4 col-md-3">Vendor Name : </label>
  <div class="col-lg-5 col-md-7 ac">
     
      <div class="business_name">
        <input type="text" class="form-control" placeholder="Vendor Name" id="business_name" name="business_name" >
      </div>


  </div>
  @if ($errors->has('business_name'))
  <span class="help-block">
    <strong>{{ $errors->first('business_name') }}</strong>
  </span>
  @endif
<div class="col-lg-1 col-md-1 purchase_estimate_date-asteriskvendor error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

</div>

<div class="form-group">
  <label class="control-label col-lg-4 col-md-3 how_bank" style="display: none;"  >How Bank St. Shows? : </label>
  <label class="control-label col-lg-4 col-md-3 COAM_Master_no"  style="display: none;">COAM Master License No  : </label>
  <div class="col-lg-5 col-md-7 ac">
   <input type="text" class="form-control fsc-input" id="howroshow" value="" name="howtoshow" placeholder="">
   <span class="duplicate_error" style="display: none; color: red"> COAM Master License No Already exists</span>
 </div>
</div>
  

 <div class="form-group {{ $errors->has('bankaddress') ? ' has-error' : '' }}">
    <label class="control-label col-lg-4 col-md-3"> Country : </label>
    <div class="col-md-7 col-lg-5">
        <div class="row">
            <div class="col-lg-4 col-md-3">
                <select class="form-control" name="countryId"  id="bank_countryId" >
                    <option value="">Select</option>
                    @foreach($countriesmaster as $country)
                    <option value="{{$country->id}}">{{$country->iso3}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <!-- <div class="col-lg-1 purchase_estimate_date-asteriskcountry error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
</div>

    <div class="form-group showutility" style="display:none;">
        <label class="control-label col-lg-4 col-md-3">Utilities Category: </label>
        <div class="col-lg-5 col-md-7 ac">
            <div class="row">
                <div class="col-md-10">
                <select name="utilitiesname" id="utilitiesname"  class="form-control fsc-input category1 utility">
                    <option value=''>---Select Utilities Category---</option>
                    @foreach($utilities as $cate)
                    <option value='{{$cate->id}}'>{{$cate->utilitiesname}}</option>
                    @endforeach
                </select>
                </div>
                <div class="col-md-2 pm-btn">
                    <a href="#" data-toggle="modal" data-target="#basicExampleModalUtilities" class="redius btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
                    <a href="javascript:void(0)" data-toggle="modal" data-target="#basicExampleModal_utility" class="redius btn btn-primary"><i class="fa fa-minus"></i></a> 
                </div>
            </div>
        </div>
    </div>

<!-- <div class="form-group showinsurance" style="display:none;">
  <label class="control-label col-md-3">Type of Insurance: </label>
  <div class="col-lg-5 col-md-7 ac">
   <div class="row">
    <div class="col-md-12">
      <select name="insurance_company" id="insurance_company"  class="form-control fsc-input insurance_company">
        <option value=''>---Select Insurance Category---</option>
        @foreach($insurance as $cate)
        <option value='{{$cate->id}}'>{{$cate->insurance_company}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>

<div class="col-md-1"><a href="#" data-toggle="modal" 
  data-target="#basicExampleModal3insurance" class="redius">
  <i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp; 
  <a href="#" data-toggle="modal" data-target="#basicExampleModalinsurance" 
  class="redius"><i class="fa fa-minus"></i></a> </div>
</div> -->

<div class="form-group {{ $errors->has('address') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">Address 1 : </label>
  <div class="col-lg-5 col-md-7 ac">
   <input type="text" class="form-control fsc-input" placeholder="Address 1" name="address" id="address" >
   @if ($errors->has('address'))
   <span class="help-block">
     <strong>{{ $errors->first('address') }}</strong>
   </span>
   @endif
 </div>
</div>
<div class="form-group {{ $errors->has('address1') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">Address 2 : </label>
  <div class="col-lg-5 col-md-7 ac">
   <input type="text" class="form-control fsc-input" placeholder="Address 2" name="address1" id="address1">
 </div>
</div>


<div class="form-group {{ $errors->has('zip') ? 'has-error' : ''}} {{ $errors->has('stateId') ? 'has-error' : ''}} {{ $errors->has('city') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">City / State / Zip : </label>
  <div class="col-lg-5 col-md-7 ac">
   <div class="row">
    <div class="col-md-5  col-xs-4">
      <input type="text" class="form-control fsc-input" id="city" name="city" placeholder="City" value="">
      @if ($errors->has('city'))
      <span class="help-block">
        <strong>{{ $errors->first('city') }}</strong>
      </span>
      @endif                               
    </div>
   @php
   $state = DB::table('state')->where('countrycode','=','USA')->get();
   @endphp
   <div class="col-md-3 col-xs-4">
     <div class="dropdown" style="margin-top: 1%;">
      <select name="stateId" id="bankstate" class="form-control fsc-input">
       <option value="">Select</option>
       <?php foreach($state as $row){ ?>
        <option value="<?= $row->code ?>"><?= $row->code ?></option>
        <?}?>
     </select>
     @if ($errors->has('stateId'))
     <span class="help-block">
      <strong>{{ $errors->first('stateId') }}</strong>
    </span>
    @endif                    
  </div>
</div>
<div class="col-md-4 col-xs-4">
 <input type="text" class="form-control fsc-input zip" id="zip" name="zip"  maxlength="6" placeholder="Zip">
 @if ($errors->has('zip'))
 <span class="help-block">
   <strong>{{ $errors->first('zip') }}</strong>
 </span>
 @endif                    
</div>
</div>
</div>
</div>

<div class="form-group">
  <label class="control-label col-lg-4 col-md-3">Telephone 1 # : </label>
  <div class="col-lg-5 col-md-7 ac">
   <div class="row">
    <div class="col-md-5 col-xs-4">
     <input name="telephone" type="text" id="motelephoneile" class="form-control" 
     placeholder="(999) 999-9999">
     @if ($errors->has('telephone'))
     <span class="help-block">
       <strong>{{ $errors->first('telephone') }}</strong>
     </span>
     @endif   
    <!-- <div class="col-lg-1 purchase_estimate_date-asterisktelephone1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>         -->
   </div>
   <div class="col-md-3 col-xs-4">
     <select name="telephone_type1" id="telephone_type1" class="form-control fsc-input" >
      <option value="">Select</option>
      <option value="Business">Business</option>
      <option value="Office">Office</option>
      <option value="Technical Support">Tech. Supp.</option>
      <option value="Customer Service">CSR</option>
      <option value="Work">Work</option>
      <option value="Mobile">Mobile</option>
    </select>
  </div>
  <div class="col-md-4 col-xs-4">
   <input class="form-control fsc-input" id="ext1" maxlength="5" readonly name="ext1" value="" placeholder="Ext" type="text">
 </div>
</div>
</div>
</div>
                                       




<div class="form-group">
  <label class="control-label col-lg-4 col-md-3">Telephone 2 # :</label>
  <div class="col-lg-5 col-md-7 ac">
   <div class="row">
    <div class="col-md-5 col-xs-4">
     <input name="motelephoneile1" type="text" id="motelephoneile1" class="form-control" 
     placeholder="(999) 999-9999">
   </div>
   <div class="col-md-3 col-xs-4">
     <select name="telephoneNo2Type" id="telephoneNo2Type" class="form-control fsc-input">
      <option value="">Select</option>
      <option value="Business">Business</option>
      <option value="Office">Office</option>
      <option value="Technical Support">Tech. Supp.</option>
      <option value="Customer Service">CSR</option>
      <option value="Work">Work</option>
      <option value="Mobile">Mobile</option>
    </select>
  </div>
  <div class="col-md-4 col-xs-4 ">
   <input class="form-control fsc-input" id="ext2" maxlength="5" readonly name="ext2" placeholder="Ext" type="text">
 </div>
</div>
</div>
</div>
 
<div class="form-group {{ $errors->has('email') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">Email : </label>
  <div class="col-lg-5 col-md-7 ac">
    <div class="row">
        <div class="col-md-8">
            <input type="email" class="form-control fsc-input" id="email" name='email' placeholder="Email ID" value="" >
           @if ($errors->has('email'))
           <span class="help-block">
             <strong>{{ $errors->first('email') }}</strong>
           </span>
           @endif                    
        </div>
    </div>
 </div>
  <!-- <div class="col-lg-1 purchase_estimate_date-asteriskemail error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
</div>
<div class="form-group {{ $errors->has('business_fax') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">Fax # : </label>
  <div class="col-lg-5 col-md-7 ac">
    <div class="row">
      <div class="col-md-5 col-xs-4">
       <input type="text" class="form-control fsc-input" id="business_fax" name="business_fax" placeholder="(999) 999-9999">
     </div>
   </div>
 </div>
</div>
<div class="form-group {{ $errors->has('website') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">Website : </label>
  <div class="col-lg-5 col-md-7 ac" >
   <input type="text" class="form-control fsc-input" id="website" value="" name="website" placeholder="Website address">
 </div>
</div> 

<div class="form-group {{ $errors->has('bcard') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">Business Card : </label>
    <div class="col-lg-5 col-md-7 ac">
        <div class="row">
            <div class="col-md-6">
                <input type="file" class="form-control fsc-input" id="bcard" name='bcard' >
                @if ($errors->has('bcard'))
                <span class="help-block">
                    <strong>{{ $errors->first('bcard') }}</strong>
                </span>
                @endif
            </div>
            <div class="col-md-6">
                <img id="bcard-preview" src="#" alt="Image Preview" style="display: none; max-width: 100%; height: auto;">
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('bcard');
    const previewImage = document.getElementById('bcard-preview');

    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0]; // Get the selected file

        if (file) {
            const reader = new FileReader(); // Create a FileReader object

            reader.onload = function(e) {
                // When the file is loaded, set the preview image source
                previewImage.src = e.target.result;
                previewImage.style.display = 'block'; // Show the image
            };

            reader.readAsDataURL(file); // Read the file as a data URL
        } else {
            previewImage.src = '#';
            previewImage.style.display = 'none'; // Hide the image if no file is selected
        }
    });
});
</script>
 <br/>



    <ul class="d-flex justify-between">
        <li><span style="min-width: 124px;"></span></li>
        <li><a class="btn_new_cancel" style="margin-bottom: 0;" href="{{url('Ganesh-Admin/residentialLendor?tab=tab4primary')}}">Cancel</a></li>
        <li><a class="next_btn btnNext btnNext1" style="display:none; cursor: pointer;">Next >></a></li>
    </ul>

</div>
<div class="tab-pane " id="tab2">
  <div class="Branch">
    <h4>Contact Information</h4>
  </div>
 <div class="form-group personal name-box" >
    <label class="control-label col-lg-4 col-md-3">Name :</label>
       <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
          <div class="row">
            <div class="col-lg-3 col-md-3 col-xs-3 fsc-form-col fsc-element-margin">
                <select class="form-control fsc-input"
                    id="contact_nametype" name="contact_nametype"  >
                    <option value="">Select</option>
                    <option value="Mr.">Mr.</option>
                    <option value="Mrs.">Mrs.</option>
                    <option value="Miss.">Miss.</option>
                </select>                  
            </div>
            <div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">
                <input type="text" class="form-control  fsc-input textonly" id="contact_first_name" name="contact_first_name" placeholder="First Name" >
                <label class="t1" style="display:none;color:red;">This filed is Required</label>
            </div>
            <div class="col-lg-1 col-md-1 col-xs-1 fsc-element-margin mf-box p-0">
              <input type="text" class="form-control fsc-input textonly"id="contact_middle_name" maxlength="1" name="contact_middle_name" placeholder="M" >
            </div>
            <div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">
              <input type="text"class="form-control fsc-input textonly" id="contact_last_name" name="contact_last_name" placeholder="Last name" >
              <label class="t2" style="display:none;color:red;">This filed is Required</label>
            </div>
        </div>
    </div>
    <div class="col-lg-1 col-xs-1 purchase_estimate_date-asterisk1name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
</div>

<?php $titles = DB::table('fin_title')->orderby('title','asc')->get(); ?>
<div class="form-group row">
  <label class="control-label col-lg-4 col-md-3">Title :</label>
  <div class="col-lg-5 col-md-7">
    <div class="row">
        <div class="col-md-10">
            <select type="text" class="form-control"id="contact_title" name="contact_title" value="">
                <option value="" >Select</option>
                @foreach ($titles as $title)
                <option value="{{ ucwords(strtoupper($title->title)) }}" id="pert_{{$title->id}}" >{{ ucwords(strtoupper($title->title)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 pm-btn" style="padding-left:0px;">
            <a href="#" data-toggle="modal" data-target="#addtitle" class="btn btn-primary" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
            <a href="#" data-toggle="modal" data-target="#listtitle" class="btn btn-primary"><i class="fa fa-minus"></i></a>      
        </div>
    </div>
  </div>
</div>
<div class="form-group" style="margin-bottom:0px;">
  <label class="control-label col-lg-4 col-md-3"></label>
  <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">

    <input type="checkbox" value="1" id="faxbli3" name="faxbli3" onclick="faxbli233(this.form)">
    <label for="faxbli3" style="margin-left: 30px;margin-top: 3px;"> Same As Basic Address</label>
  </div>
</div>

<div class="form-group {{ $errors->has('contact_address') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3"> Address 1 :
    <span class="star-required"></span></label>
    <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
       <div class="row">
          <div class="col-md-12">
             <input type="text"class="form-control fsc-input"  id="contact_address" name="contact_address"  placeholder=" Address 1" >
         </div>
     </div>
 </div>
</div>
<div class="form-group {{ $errors->has('contact_address1') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3"> Address 2
  : </label>
  <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
     <div class="row">
        <div class="col-md-12">
           <input type="text"
           class="form-control fsc-input" id="contact_address1"name="contact_address1"  placeholder=" Address 2">
       </div>
   </div>
</div>
</div>
@php
$state = DB::table('state')->where('countrycode','=','USA')->get();
@endphp
<div class="form-group {{ $errors->has('contact_city') ? 'has-error' : ''}} {{ $errors->has('contact_city') ? 'has-error' : ''}}{{ $errors->has('contact_city') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">City / State / Zip :
    <span class="star-required"></span></label>
    <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
       <div class="row">
        <div class="col-lg-5 col-xs-4">
         <input type="text"  class="form-control fsc-input"  id="contact_city" name="contact_city"   placeholder="City">
       </div>
         <div class="col-lg-3 col-xs-4">
           <div class="dropdown" style="margin-top: 1%;">
             <select class="form-control" name="contact_state" id="contact_state" >
             <option value="">Select</option>
            <?php foreach($state as $row){ ?>
            <option value="<?= $row->code ?>"><?= $row->code ?></option>
            <?}?>
             </select>
            </div>
        </div>
      <div class="col-lg-4 col-xs-4">
         <input type="text"
         class="form-control fsc-input zip" id="contact_zip" name="contact_zip" maxlength="6" placeholder="Zip" >
     </div>
 </div>
</div>
</div>

<div class="form-group" style="margin-bottom:0px;">
 <label class="control-label col-lg-4 col-md-3"></label>
 <div class="col-lg-5 col-md-7">
  <input type="checkbox" class="" id="bill1" name="billingtoo123" value="1" onclick="FillBilling123(this.form)"> <label for="bill1" style="margin-left: 30px;margin-top: 3px;">Same as Business Telephone</label>
</div>
</div>

<div class="form-group">
 <label class="control-label col-lg-4 col-md-3">Telephone 1 # :</label>
 <div class="col-lg-5 col-md-7">
   <div class="row">
     <div class="col-md-5 col-xs-4">
      <input name="contact_telno1"   type="tel" id="contact_telno1" class="form-control phone" placeholder="(999) 999-9999" />
    </div>
    <div class="col-md-3 col-xs-4">
      <select name="contact_telephoneNo1Type" id="contact_telephoneNo1Type" class="form-control fsc-input">
       <option value="">Select</option>
       <option value="Business">Business</option>
       <option value="Office">Office</option>
       <option value="Technical Support">Tech. Supp.</option>
       <option value="Manager">Manager</option>
       <option value="Customer Service">CSR</option>
       <option value="Work">Work</option>
       <option value="Mobile">Mobile</option>
     </select>
   </div>
   <div class="col-md-4 col-xs-4">
    <input class="form-control fsc-input" id="contact_ext1" maxlength="5" readonly  name="contact_ext1" placeholder="Ext" type="text">
  </div>
</div>
</div>
</div>


<div class="form-group">
 <label class="control-label col-lg-4 col-md-3">Telephone 2 # :</label>
 <div class="col-lg-5 col-md-7">
   <div class="row">
     <div class="col-md-5 col-xs-4">
      <input name="contact_telno2" type="tel" id="contact_telno2" class="form-control phone" placeholder="(999) 999-9999" />
    </div>
    <div class="col-md-3 col-xs-4">
      <select name="contact_telephoneNo2Type" id="contact_telephoneNo2Type" class="form-control fsc-input">
       <option value="">Select</option>
       <option value="Business">Business</option>
       <option value="Office">Office</option>
       <option value="Technical Support">Tech. Supp.</option>
       <option value="Manager">Manager</option>
       <option value="Customer Service">CSR</option>
       <option value="Work">Work</option>
       <option value="Mobile">Mobile</option>
     </select>
   </div>
   <div class="col-md-4 col-xs-4">
    <input class="form-control fsc-input" id="contact_ext2" maxlength="5" readonly  name="contact_ext2" placeholder="Ext" type="text">
  </div>
</div>
</div>
</div>

<div class="form-group" style="margin-bottom:0px;">
 <label class="control-label col-lg-4 col-md-3"></label>
 <div class="col-lg-5 col-md-7">
  <input id="bill2" type="checkbox" class="" name="billingtoo" value="1" onclick="FillBilling(this.form)"> <label for="bill2" style="margin-left: 30px;margin-top: 3px;">Same As Above Business Fax</label>
</div>
</div>
<div class="form-group {{ $errors->has('contact_fax') ? ' has-error' : '' }}">
 <label class="control-label col-lg-4 col-md-3">Fax No. :</label>
 <div class="col-lg-5 col-md-7">
   <div class="row">
     <div class="col-md-8">
      <input name="contact_fax_1"  type="tel" id="contact_fax" class="form-control" placeholder="(999) 999-9999" />
    </div>
  </div>
</div>
</div>

<div class="form-group" style="margin-bottom:0px;">
 <label class="control-label col-lg-4 col-md-3"></label>
 <div class="col-lg-5 col-md-7">
  <input id="bill3" type="checkbox" class="" name="emailbli2" value="1" onclick="emailbl12(this.form)"> <label for="bill3" style="margin-left: 30px;margin-top: 3px;">Same As Above Email</label>
</div>
</div>
<div class="form-group ">
  <label class="control-label col-lg-4 col-md-3"><span class="bus"></span>
    Email : <span class="star-required"></span></label>
    <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
     <div class="row">
      <div class="col-md-8">
       <input type="email" class="form-control fsc-input valid" id="contact_email" name="contact_email" placeholder="Email ID" value="" aria-invalid="false">
   </div>
</div>
</div>
</div>

<ul class="d-flex justify-between">
    <li><a class="prev_btn btnPrevious" style="cursor: pointer;"><< Previous</a></li>
    <li><a class="btn_new_cancel" style="margin-bottom:0px;" href="{{url('Ganesh-Admin/residentialLendor?tab=tab4primary')}}">Cancel</a> </li>
    <li><a class="next_btn btnNext btnNext2 " style="display:none; cursor: pointer;">Next >></a></li>
</ul>

    <!-- <div><a class="btn_new_cancel" style="margin-left:830px;margin-top:30px;margin-bottom:-20px;" href="{{url('Ganesh-Admin/residentialLendor?tab=tab4primary')}}">Cancel</a> </div>

<a class="btn btn-primary btnNext btnNext2 " style="display:none;">Next >></a>
<a class="btn btn-primary btnPrevious" ><< Previous</a> -->

</div>
<div class="tab-pane  " id="tab3">
  <div class="Branch" >
    <h4>Product Information</h4>
</div>
<div class="form-group">
  <label class="control-label col-lg-4 col-md-3">Type of Business : </label>
  <div class="col-lg-5 col-md-7 ac">
    <div class="row">
      <div class="col-md-10 col-xs-10" style="position: relative;">
        <select name="typeofbusiness" id="typeofbusiness" class="form-control fsc-input ">
          <option value=''>---Select---</option>
          <option value="Product" class="Product">Product</option>
          <option value="Service" class="Service">Service</option>  
        </select> 
      </div>
   </div>
   </div>
    <div class="col-lg-1 col-xs-1 purchase_estimate_date-asterisk2name error" style="color:red;padding: 0px; margin-left: -105px;"> <i class="fa fa-asterisk "></i> </div>
  </div>
  @php
  $typeofbusiness = DB::table('typeofbusiness')->where('type','Vendor')->get();
  @endphp
  <div class="form-group typeofproduct" style="display:none;">
  <label class="control-label col-lg-4 col-md-3">Type of Product : </label>
  <div class="col-lg-5 col-md-7 ac">
    <div class="row">
      <div class="col-md-10 col-xs-10" style="position: relative;">
        <select name="typeofproduct" id="typeofproduct" class="form-control fsc-input ">
          <option value=''>---Select---</option>
          @foreach($typeofbusiness as $type)
          <option value="{{$type->businessType}}" id="per_{{$type->id}}" >{{$type->businessType}}</option>
          @endforeach
        </select> 
      </div>
      <div class="col-md-2 pm-btn">
          <a href="#" data-toggle="modal" data-target="#addproduct" class="btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
          <a href="#" data-toggle="modal" data-target="#listproduct" class="btn btn-primary">
              <i class="fa fa-minus"></i>
          </a>      
      </div>
   </div>
   </div>
  </div>
  @php
  $typeofbusinesss = DB::table('typeofbusiness')->where('type','Vendors')->get();
  @endphp
    <div class="form-group typeofservice" style="display:none;">
  <label class="control-label col-lg-4 col-md-3">Type of Service : </label>
  <div class="col-lg-5 col-md-7 ac">
    <div class="row">
      <div class="col-md-10 col-xs-10" style="position: relative;">
        <select name="typeofservice" id="typeofservice" class="form-control fsc-input ">
          <option value=''>---Select---</option>
           @foreach($typeofbusinesss as $type)
          <option value="{{$type->businessType}}" id="pers_{{$type->id}}" >{{$type->businessType}}</option>
          @endforeach
        </select> 
      </div>
      <div class="col-md-2 pm-btn" >
          <a href="#" data-toggle="modal" data-target="#addservice" class="btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
          <a href="#" data-toggle="modal" data-target="#listservice" class="btn btn-primary">
              <i class="fa fa-minus"></i>
          </a>      
      </div>
   </div>
   </div>
  </div>

  <div class="">
  <div class="Branch" >
   <h4>Admin Use Only</h4>
 </div>
 <br/>
 <div class="after-add-more">
   <div class="form-group  ">
    <label class="control-label col-lg-4 col-md-3">Status : </label>
    <div class="col-lg-5 col-md-7" >
      <div class="row">
        <div class="col-md-4">
         <select name="status" id="status" class="form-control fsc-input">
          <option value="">Select</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
      </div>
    </div>
  </div>
</div>
<div class="form-group  ">
  <label class="control-label col-lg-4 col-md-3">Account Code : </label>
  <div class="col-lg-5 col-md-5">
  <select class=" form-control" id="accountcode" name="accountcode">
    <option value="">Select</option>
    @foreach($accountcode as $cur)
    <option value="{{ $cur->accountcode}}">{{ $cur->accountcode }} ({{ $cur->account_name }})</option>
    @endforeach
</select>

</div>
<div class="col-lg-2  col-xs-12 col-md-2 m-top p-0 text-center">

    <a href="{{ url('/employee/empaccountcode/create') }}" title="Account Code" target="_blank"  style="top: -5px; right: 64px;">
    <img src="https://domyinsurance.com/live/public/images/Jump_Icon.png" style="height: 22px;margin-top: 6px; margin-right: 266px;"></a><br>
</div> 
</div>
<div class="form-group  ">
  <label class="control-label col-lg-4 col-md-3">Account Name : </label>
  <div class="col-lg-5 col-md-7">
   <input type="text" class="form-control" id="account_name" name="account_name" value="" placeholder="Account Name">
 </div>
</div>
<div class="form-group  ">
  <label class="control-label col-lg-4 col-md-3">Account Belong To : </label>
  <div class="col-lg-5 col-md-7">
   <input type="text" class="form-control" id="account_belongs_to" name="account_belongs_to" value="" placeholder="Account Belong To">
 </div>
</div>
<div class="form-group  ">
  <label class="control-label col-lg-4 col-md-3">Note : </label>
  <div class="col-lg-5 col-md-7">
   <input type="text" class="form-control" id="note" name="note" value="" placeholder="Note">
 </div>
</div>
</div>
</div>

<ul class="d-flex justify-between">
    <li><a class="prev_btn btnPrevious" style="cursor: pointer;"><< Previous</a></li>
    <li><a class="btn_new_cancel" style="margin-bottom:0px;" href="{{url('Ganesh-Admin/residentialLendor?tab=tab4primary')}}">Cancel</a> </li>
    <li><a class="next_btn btnNext btnNext3 " style="display:none; cursor: pointer;">Next >></a></li>
</ul>

  <!-- <div><a class="btn_new_cancel" style="margin-left:830px;margin-top:56px;margin-bottom:-20px;" href="{{url('Ganesh-Admin/residentialLendor?tab=tab4primary')}}">Cancel</a> </div>

<a class="btn btn-primary btnNext btnNext3 " style="display:none;">Next >></a>
<a class="btn btn-primary btnPrevious" ><< Previous</a> -->


</div>


 <div class="modal fade" id="addproduct" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document" style="">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="businessofType">Type of Product </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="" method="post" id="business_ajax" >

                        {{ csrf_field() }}
                        <div class="modal-body" style="width:100%;">
                            <div class="">
                                <input type="text" id="businessType" name="businessType" class="form-control"
                                    placeholder="Type of Business"  style="margin-left: 2px;">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="button" value="Save" class="btn_new_save btn-primary1 business_ajax" style="margin-right: 20px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-bottom: 0;"></li>
                                    <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button> </li>
                                </ul>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
         <div class="modal fade" id="listproduct" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document">
               <div class="modal-content">
                  <div class="modal-header">
                     <h4
                     class="modal-title" id="exampleModalLabel" style="display: inline">List of Product</h4>
                     <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                    
                    @php
                    $typeofBusiness =  DB::table('typeofbusiness')->where('type','Vendor')->get();
                    @endphp
                    <div class="modal-body" style="width:100%;">
                        <div id="serv1111">
                        <table id="businessTypeTables" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Business Type</th>
                                    <th style="text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($typeofBusiness as $type)
                                <tr id="per_{{ $type->id ?? ''}}">
                                    <td>{{ $type->businessType ?? ''}}</td>
                                    <td style="text-align: center; vertical-align: middle;">
                                    <div style="display: inline-flex; align-items: center;">
                                        <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update"
                                        class="basicExampleModal2_update"
                                        data-id="{{ $type->id ?? ''}}"
                                        data-periodname="{{ $type->businessType ?? ''}}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="#" class="delete223" data-id="{{ $type->id ?? ''}}">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>

                    <div class="modal-footer">
                        <div class="btn-box">
                            <ul style="margin-top: 0;">
                                <li>
                                    <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom: 0;">Cancel</button>
                                </li>
                            </ul>
                        </div>
                    </div>
               </div>
            </div>
         </div>
         <div class="modal fade" id="basicExampleModal2_update" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Type of Product</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_type_business">
            {{csrf_field()}}
            <div class="modal-body" style="width:100%">
               <input type="hidden" id="update_type_businessid" name="update_type_businessid"  class="form-control" value="" />
               <input type="text" id="update_businesstype" name="update_businesstype"  class="form-control" value="" />
            </div>
            <div class="modal-footer">
                <div class="btn-box">
                    <ul>
                        <li><button type="button" id="" class="btn btn_new_save btn-primary1 addopt2_update"style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
                    </ul>
                </div>
               
               
            </div>
         </form>
      </div>
   </div>
</div>

<!--  -->

<div class="modal fade" id="addservice" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document" style="">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="businessofType">Type of Service </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="" method="post" id="service_ajax" >

                        {{ csrf_field() }}
                        <div class="modal-body" style="width:100%">
                        
                        <div class="col-md-12">
                            <input type="text" id="serviceType" name="serviceType" class="form-control"
                                placeholder="Type of Business"  style="margin-left: 2px;">
                        </div>
                        </br></br></br>
                        <div class="form-group row mb-m">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="button" value="Save" class="btn_new_save btn-primary1 service_ajax" style="margin-right: 20px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-bottom: 0;"></li>
                                    <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button> </li>
                                </ul>
                            </div>
                        </div>
                     </div>
                    </form>
                </div>
            </div>
        </div>
        
         <div class="modal fade" id="listservice" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document">
               <div class="modal-content">
                  <div class="modal-header">
                     <h4
                     class="modal-title" id="exampleModalLabel" style="display: inline">List of Service</h4>
                     <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                    <!-- <div class="modal-body" style="width:100%">
                     <ul class="curency"  id="serv1111s" style="margin: 0;padding: 0;">
                        @foreach($typeofBusiness as $typeofBusiness)
                        <li id="pers_{{$typeofBusiness->id}}">
                            <span>{{$typeofBusiness->businessType}}</span>
                            <div style="display:flex;">
                                <a href="#" data-toggle="modal" data-target="#basicExampleModal2_supdate" class="basicExampleModal2_supdate" data-sid='{{$typeofBusiness->id}}' data-speriodname='{{$typeofBusiness->businessType}}'>
                                    <span>
                                        <i class="fa fa-edit button_white_color" style=" "></i>
                                    </span>
                                </a> 
                                <a  class="delete22" data-id="{{$typeofBusiness->id}}">
                                    <span>
                                        <i class="fa fa-trash button_white_color" style=""></i>
                                    </span>
                                </a>
                            </div>
                        </li>
                        @endforeach
                     </ul>
                    </div> -->
                    @php
                        $typeofBusiness =  DB::table('typeofbusiness')->where('type','Vendors')->get();
                    @endphp
                    <div class="modal-body" style="width:100%">
                        <div id="serv1111s">
                        <table id="businessTypeTableS" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Business Type</th>
                                    <th style="text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($typeofBusiness as $type)
                                <tr id="pers_{{ $type->id ?? ''}}">
                                    <td>{{ $type->businessType ?? ''}}</td>
                                    <td style="text-align: center; vertical-align: middle;">
                                    <div style="display: inline-flex; align-items: center;">
                                        <a href="#" data-toggle="modal" data-target="#basicExampleModal2_supdate"
                                        class="basicExampleModal2_supdate"
                                        data-sid="{{ $type->id ?? ''}}"
                                        data-speriodname="{{ $type->businessType ?? ''}}">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <a href="#" class="delete22" data-id="{{ $type->id ?? ''}}">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-box">
                            <ul style="margin-top: 0;">
                                <li>
                                    <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom: 0;">Cancel</button>
                                </li>
                            </ul>
                        </div>
                    </div>
               </div>
            </div>
         </div>
         <div class="modal fade" id="basicExampleModal2_supdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Type of Service</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_type_sbusiness">
            {{csrf_field()}}
            <div class="modal-body" style="width:100%">
               <input type="hidden" id="update_type_sbusinessid" name="update_type_sbusinessid"  class="form-control" value="" />
               <input type="text" id="update_sbusinesstype" name="update_sbusinesstype"  class="form-control" value="" />
            </div>
            <div class="modal-footer">
                <div class="btn-box">
                    <ul>
                        <li><button type="button" id="" class="btn btn_new_save btn-primary1 addopt2_supdate"style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
                    </ul>
                </div>
               
               
            </div>
         </form>
      </div>
   </div>
</div>
<div class="tab-pane  " id="tab4">
<ul class="nav nav-tabs tabs1 tabList" role="tablist">
    <li role="presentation" <?php if (isset($_REQUEST['subaction'])) { ?>class="" <? } else { ?>class="active" <? } ?>  >
        <a href="#otherInner" aria-controls="settings" role="tab" data-toggle="tab">
            <span>Conversation Sheet</span>
        </a>
        
    </li>
    <li role="presentation" class="noteTab">
        <a href="#noteInner" aria-controls="profile" role="tab" data-toggle="tab">
            <span>Note</span>
        </a>
    </li>
</ul>
<div class="tab-content">
    <div role="tabpanel" <?php if (isset($_REQUEST['subaction'])) { ?> class="tab-pane " <? } else { ?> class="tab-pane active" <? } ?> id="otherInner">
        <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="input_fields_wrap">
                        <input name="convid[]" value="" type="hidden"
                        placeholder="Last Name" id="convid"
                        class="form-control">
                        <input name="type" value="Bank" type="hidden"
                        class="form-control">
                        <div class="form-group">
                            <label class="control-label col-lg-4 col-md-3 col-xs-12 nc-btn">Conversation Sheet:</label>
                            <div class="col-md-5 col-xs-10">
                                <input name="conversationsheet[]" value="" type="text"
                                placeholder="Create Conversation Sheet" id="convsheet"
                                class="form-control">
                            </div>  
                            <div class="col-md-1 col-xs-2">
                                <button class="btn btn-success" type="button"
                                onclick="education_con_fields();"><i
                                class="fa fa-plus"
                                aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                    <div id="education_con_fields"></div>
                    
        </div>
    </div>
<div role="tabpanel" <?php if (isset($_REQUEST['subaction'])) { ?> class="tab-pane " <? } else { ?> class="tab-pane " <? } ?> id="noteInner">
  <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="input_fields_wrap">
                <input name="noteid[]" value="" type="hidden"
                placeholder="Last Name" id="noteid"
                class="form-control">
                <input name="type" value="Vendor" type="hidden"
                class="form-control">
                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-3 col-xs-12 nc-btn">Note :</label>
                    <div class="col-md-5 col-xs-10">
                        <input name="notes[]" value="" type="text" placeholder="Create Note" id="notes" class="form-control">
                    </div>  
                    <div class="col-md-1 col-xs-2">
                        <button class="btn btn-success" type="button" onclick="education_fields();"><i class="fa fa-plus" aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
            <div id="education_fields"></div>
            
          </div>
<div class="card-footer col-md-12" style="margin-top: 10px;">
  <div class="btn-box">
    <ul>
      <li>  <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save"style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
      <li>  <a class="btn_new_cancel" href="{{url('Ganesh-Admin/residentialLendor?tab=tab4primary')}}">Cancel</a> </li>
    </ul>
  </div>

</div>
    </div>
<a class="prev_btn btnPrevious btnPrevious4" ><< Previous</a>
</div>
</div> 
</div>

<!--Client Requirement tab End  -->
</div>
</div>
</div>
</form>


<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/js/select2.min.js"></script>

<script>
  $(".select2").select2({
  })
  </script>

                        </div>

                    </div>

                </div>

            </div>

        </div>

<div class="modal fade" id="otherbusinessModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel">Other Business </h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="post" id="other_ajax" >

                {{ csrf_field() }}
                <div class="modal-body" style="display: flex;width: 100%;">
                
                  <div class="col-xs-12">
                  <input type="text" id="businessnameother" name="businesstype" class="form-control"
                  placeholder="Other Business Name"  style="margin-left: 2px;">
                  </div>               
                
                </div>
                <div class="modal-footer">
                  <div class="col-xs-12">
                    <div class="btn-box">
                      <ul>
                        <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0;">Cancel</button> </li>
                      </ul>
                    </div>
                  </div>
                </div>
            </form>
        </div>
    </div>
</div>

@php $businesstypes = DB::table('other_businesstypes')->orderby('businesstype', 'asc')->get(); 
@endphp
<div class="modal fade" id="otherbusinessModal4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Other Business</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <!-- <div class="modal-body"style="width: 100%;">
            <ul class="curency"  id="servs111" style="padding: 0;">
            @foreach ($businesstypes as $cur)
            
            <li id="per_{{$cur->id}}" style="display: flex;justify-content: space-between;align-items: center;">
              {{ $cur->businesstype }}
                <div class="per_right">
 
                  <a class="deleteother pull-right" data-id="{{ $cur->id }}" style="margin-right: 5px;">
                    <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                </a>

                <form action="{{ route('update-business-othertype') }}" method="post" class="edit-form" id="editForm_{{ $cur->id }}" style="display: none;">
                    {{ csrf_field() }}
                    <input type="hidden" name="businessId" value="{{ $cur->id }}">
                    <div class="input-container">
                        <input type="text" name="newBusinessName" id="editForm_value_{{ $cur->id }}" value="{{ $cur->businesstype }}" placeholder="Edit something...">
                        <input type="submit" name="submit" class="updatedepartment" value="Save">
                    </div>
                </form>

                </div>    
                
            </li>

            @endforeach
            </ul>
        </div> -->
        <div class="modal-body" style="width: 100%;">
            <div id="servs111">
            <table id="businessTypeTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Business Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($businesstypes as $cur)
                        <tr id="per_{{ $cur->id }}">
                            <td>{{ $cur->businesstype }}</td>
                            <td>
                                <a class="deleteother" data-id="{{ $cur->id }}" style="margin-right: 5px;">
                                <i class="fa fa-trash button_white_color" style="border: 1px solid #da0206; font-size: 15px; padding-top: 2px;"></i>
                                </a>

                                <form action="{{ route('update-business-othertype') }}" method="post" class="edit-form d-inline" id="editForm_{{ $cur->id }}" style="display: none;">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="businessId" value="{{ $cur->id }}">
                                    <div class="input-group">
                                        <input type="text" name="newBusinessName" id="editForm_value_{{ $cur->id }}" value="{{ $cur->businesstype }}" class="form-control form-control-sm" placeholder="Edit...">
                                        <div class="input-group-append">
                                            <input type="submit" name="submit" class="btn btn-success btn-sm" value="Save">
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        </div>

        <div class="modal-footer" style="text-align:center;">
            <div class="button-box">
                <ul>
                    <li>
                        <button type="button" style="margin-bottom:0px;padding:0;" class="btn btn-secondary btn_new_cancel" data-dismiss="modal">Cancel</button>
                    </li>
                </ul>
            </div>
        </div>
      </div>
   </div>
</div>

<div class="modal fade" id="basicExampleModalUtilities" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Utilities</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="ajax3">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="text" id="newopt" name="newopt"  class="form-control" placeholder="Utilities Name"/>
            </div>
            <div class="modal-footer">
                <div class="button-box">
                    <ul>
                        <li>
                            <button type="button" id="addopt3" class="btn btn-primary btn_new_save" style="margin-bottom:0px;padding:0;">Save</button>
                        </li>
                        <li>
                            <button type="button" class="btn btn-secondary btn_new_cancel" style="margin-bottom:0px;padding:0;" data-dismiss="modal">Cancel</button>
                        </li>
                    </ul>
                </div>
            </div>
         </form>
      </div>
   </div>
</div>

<div class="modal fade" id="basicExampleModal3insurance" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Insurance</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="ajaxi">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="text" id="newopti" name="newopti"  class="form-control" placeholder="Insurance Company  Name"/>
            </div>
            <div class="modal-footer">
                <div class="button-box">
                    <ul>
                        <li>
                            <button type="button" id="addopti" class="btn btn-primary btn_new_save" style="margin-bottom:0px;padding:0;">Save</button>
                        </li>
                        <li>
                            <button type="button" class="btn btn-secondary btn_new_cancel" data-dismiss="modal" style="margin-bottom:0px;padding:0;">Cancel</button>
                        </li>
                    </ul>
                </div>
            </div>
         </form>
      </div>
   </div>
</div>


<div class="modal fade" id="basicExampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Product</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="ajax">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="text" id="newoptp" name="newoptp"  class="form-control" placeholder="Product Name"/>
            </div>
            <div class="modal-footer">
               <button type="button" id="addoptp" class="btn btn-primary btn_new_save">Save</button>
               <button type="button" class="btn btn-secondary btn_new_cancel" data-dismiss="modal">Close</button>
            </div>
         </form>
      </div>
   </div>
</div>
<div class="modal fade" id="basicExampleModalposition" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Position</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="ajax1">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="text" id="newoptposition" name="newopt"  class="form-control" placeholder="Position Name"/>
            </div>
            <div class="modal-footer">
                <div class="button-box">
                    <ul>
                        <li>
                            <button type="button" id="addoptposition" class="btn btn-primary btn_new_save" style="margin-bottom:0px;padding:0;">Save</button>
                        </li>
                        <li>
                            <button type="button" class="btn btn-secondary btn_new_cancel" data-dismiss="modal" style="margin-bottom:0px;padding:0;">Cancel</button>
                        </li>
                    </ul>
                </div>
            </div>
         </form>
      </div>
   </div>
</div>

<div class="modal fade" id="basicExampleModalutility" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Utility</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="utility1">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="text" id="newoptutility" name="newopt"  class="form-control" placeholder="Utility Name"/>
            </div>
            <div class="modal-footer">
                <div class="button-box">
                    <ul>
                        <li>
                            <button type="button" id="addoptutility" class="btn btn-primary btn_new_save" style="margin-bottom:0px;padding:0;">Save</button>                            
                        </li>
                        <li>
                            <button type="button" class="btn btn-secondary btn_new_cancel" data-dismiss="modal" style="margin-bottom:0px;padding:0;">Cancel</button>
                        </li>
                    </ul>
                </div>
            </div>
         </form>
      </div>
   </div>
</div>

<div class="modal fade" id="basicExampleModal_utility" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header" style="background:#038ee0;">
            <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Utilities<button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </h4>
         </div>
         <div class="modal-body" style="background:#ffff99;padding:0px !important;">
            <div class="curency curency_ref" id="div">
               @foreach($utilities as $cur)
               <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;">
                  <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">
                     <a class="delete22" style="color:#000;" id="{{$cur->id}}">{{$cur->utilitiesname}}
                     <span class="pull-right"><i class="fa fa-trash btn" style="padding:6px!important;"></i></span></a>
                  </div>
               </div>
               @endforeach  
            </div>
         </div>
         <div class="modal-footer" style="text-align:center;">
            <div class="button-box">
                <ul>
                    <li>
                        <button type="button" style="margin-bottom:0px;padding:0;" class="btn btn-secondary btn_new_cancel" data-dismiss="modal">Cancel</button>
                    </li>
                </ul>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="modal fade" id="basicExampleModalinsurance" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header" style="background:#038ee0;">
            <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">Insurance Company<button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </h4>
         </div>
         <div class="modal-body" style="background:#ffff99;padding:0px !important;">
            <div class="curency curency_ref" id="div">
               @foreach($insurance as $cur)
               <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;background:#ffff99;">
                  <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">
                     <a class="delete3" style="color:#000;" id="{{$cur->id}}">{{$cur->insurance_company}}
                     <span class="pull-right"><i class="fa fa-trash btn" style="padding:6px!important;"></i></span></a>
                  </div>
               </div>
               @endforeach  
            </div>
         </div>
         <div class="modal-footer" style="text-align:center;">
            <div class="button-box">
                <ul>
                    <li>
                        <button type="button" style="margin-bottom:0px;padding:0;" class="btn btn-secondary btn_new_cancel" data-dismiss="modal">Cancel</button>
                    </li>
                </ul>
            </div>
         </div>
      </div>
   </div>
</div>
</section>
        <div class="modal fade" id="addContact" tabindex="-1" role="dialog"

            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h4 class="modal-title" id="exampleModalLabel">Type of Business </h4>

                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>

                        </button>
                    </div>

                    <form action="/add-business-type" method="post" id="ajax" onsubmit="submitForm(event)">

                        {{ csrf_field() }}

                        <div class="modal-body" style="width:100%;">
                            <input type="text" id="businessname" name="business_name" class="form-control"
                                placeholder="Business Name"  style="margin-left: 2px;">
                        </div>

                        <div class="modal-footer" style="padding-top: 0px;border: none;">
                          <div class="btn-box">
                            <ul style="margin-top: 0;">
                              <li><button type="submit" id="addopt" class="btn btn_new_save btn-primary1" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                              <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button></li>
                            </ul>
                          </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addtitle" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document" style="">
                <div class="modal-content" style="max-width: 600px;">
                    <div class="modal-header">
                        <h4 class="modal-title" id="addmonthdpayment">Title </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="" method="post" id="title_ajax" >

                        {{ csrf_field() }}
                        <div class="modal-body" style="width:100%;">
                        
                        <div class="col-xs-12">
                            <input type="text"  name="title" id="titleadd" class="form-control"
                                placeholder="Title"  style="text-align: left;margin-left: 2px;">
                        </div>               
                        
                        </div>
                        <div class="modal-footer">
                        <div class="col-xs-12">
                            <div class="btn-box">
                            <ul>
                                <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0;">Cancel</button> </li>
                            </ul>
                            </div>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @php
         $Titles =  DB::table('fin_title')->orderby('title','asc')->get();
        @endphp
<div class="modal fade" id="listtitle" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h4
            class="modal-title" id="exampleModalLabel" style="display: inline">Title</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <!-- <div class="modal-body"style="width: 100%;">
            <ul class="curency"  id="servs1111" style="padding: 0;">
            @foreach($Titles as $Title)
            
            <li id="per_{{$Title->id}}" style="display: flex;justify-content: space-between;align-items: center;">
              {{ ucwords(strtoupper($Title->title))}}
                <div class="per_right">
                    
                  
                  <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123" class="basicExampleModal2_update123" data-id='{{$Title->id}}' data-periodname='{{$Title->title}}'>
                    <span><i class="fa fa-edit button_white_color" style="font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>

                  <a class="deletetitle2" data-id="{{ $Title->id }}" style="margin-right: 5px;">
                    <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                </a>

                </div>    
                
            </li>

            @endforeach
            </ul>
        </div> -->
        <div class="modal-body" style="width: 100%;">
            <div id="servs1111">
            <table id="titleTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($Titles as $Title)
                    <tr id="per_{{ $Title->id }}">
                        <td>{{ ucwords(strtoupper($Title->title)) }}</td>
                        <td style="text-align: center; vertical-align: middle;">
                        <div style="display: inline-flex; align-items: center;">
                            <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123"
                            class="basicExampleModal2_update123"
                            data-id="{{ $Title->id }}"
                            data-periodname="{{ $Title->title }}">
                                <i class="fa fa-edit"></i>
                            </a>

                            <a href="#" class="deletetitle2" data-id="{{ $Title->id }}">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>
        </div>

        <div class="modal-footer">
          <div class="col-xs-12">
            <div class="btn-box">
              <ul>
                  <li>
                      <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom: 0;">Cancel</button>
                  </li>
              </ul>
            </div>

          </div>
        </div>
    </div>
</div>
</div>
        <div class="modal fade" id="basicExampleModal2_update123" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="width: 100%;max-width:600px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Title</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="post" id="update_title">
                    {{csrf_field()}} 
                    <div class="modal-body" style="width:100%;">
                    <input type="hidden" id="update_titleid" name="update_titleid"  class="form-control" value="" />
                    <input type="text" id="update_titles" name="updatetitle"  class="form-control" />
                    </div>
                    <!-- <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="button-box">
                        <ul style="margin-top: 0;">
                            <li>
                                <button type="button" id="" class="addopt2_update btn_new_save" style="margin: 0;">Save</button>
                            </li>
                            <li>
                                <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin: 0;">Cancel</button>
                            </li>
                        </ul>
                        </div>
                    </div>
                    </div> -->
                    <div class="modal-footer">
                        <div class="col-xs-12">
                            <div class="btn-box">
                            <ul>
                                <li><input type="submit" value="Save" class=" addopt2_update btn_new_save btn-primary1" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0;">Cancel</button> </li>
                            </ul>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        </div>

      <div class="modal fade" id="basicTeamListModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header" >

            <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Type Of Business </h4>
              <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
        </div>
      @php
        $businessTypes = \App\Models\BusinessType::all();
      @endphp

  <div class="modal-body" style="width:100%">
    <div class="curency curency_ref" id="div">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered" id="sampleTable3categroy">
                    <thead>
                        <tr>
                            <th>Business Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($businessTypes as $businessType)
                            <tr>
                                <td>
                                    <div id="cur_{{ $businessType->id }}" class="col-xs-12" style="border:1px solid;background:#e1fffc;">
                                        <div class="col-xs-12" style="margin-top: 7px; margin-bottom:5px;">
                                            <a class="" id="cur_{{ $businessType->id }}" style="color:#000;">{{ $businessType->business_name }}</a>
                                            <a class="btn-action btn-delete pull-right" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                    {event.preventDefault();document.getElementById('delete-id-{{$businessType->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
                                            <a class="edit btn-action btn-edit pull-right removeButton" style="color: #000;" data-business-id="{{ $businessType->id }}">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('businesstype.destroy',$businessType->id) }}" method="post" style="display:none" id="delete-id-{{$businessType->id}}">

                                        {{csrf_field()}} {{method_field('DELETE')}}
                                    </form>
                                
                                        </div>
                                    </div>
                                  <form action="{{ route('update-business-type') }}" method="post" class="edit-form" id="editForm_{{ $businessType->id }}" style="display: none;">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="businessId" value="{{ $businessType->id }}">
                                    <div class="input-container">
                                        <input type="text" name="newBusinessName" id="editForm_value_{{ $businessType->id }}" value="{{ $businessType->business_name }}" placeholder="Edit something...">
                                        <input type="submit" name="submit" class="updatedepartment" value="Save">
                                    </div>
                                </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="btn-box" style="display: flex;width: 100%;justify-content: center;">
          <ul>
            <li><button type="button" style="width:78px !important; height:26px !important; padding:0px !important" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
          </ul>
        </div>
    </div>
</div>
<style>


</style>


<script>
$(document).ready(function () {
        $('#addproduct').on('hidden.bs.modal', function (e) {
            console.log('Modal hidden event triggered');
        });
      
          $('.business_ajax').click(function () {

            var businessType = $('#businessType').val();

            $.ajax({
              
                type: 'POST',
                url: '{{ route('empvendor.add') }}',
                data: {
                    '_token': $('input[name=_token]').val(),
                    'businessType': businessType
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Successfully added!');
                        
                        // Append the new option to the select box
                        $('#typeofproduct').append('<option value=' + businessType + '>' + businessType + '</option>');
                        
                        // Optionally, you can clear the input field
                        $('#businessType').val('');

                        $('#addproduct').modal('hide');
                        $("#serv1111").load(" #serv1111 > *");
                    } else {
                        console.error('Error adding business type');
                    }
                },
                error: function (data) {
                    console.error('AJAX request failed');
                }
            });
        });
 });

    $(document).ready(function () {
        $('#addContact').on('hidden.bs.modal', function (e) {
            console.log('Modal hidden event triggered');
        });
        
        $('#addopt').on('click', function () {
            var businessName = $('#businessname').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('businesstype.add') }}',
                data: {
                    '_token': $('input[name=_token]').val(),
                    'business_name': businessName
                },
                success: function (data) {
                        alert('successfully added!');
                        location.reload();
                        $('#profession_license_typenew').append('<option value=' + businessName + '>' + businessName +  '</option>');
                    if (data) {
                        // Optionally, you can perform actions on success
                        $('#addContact').modal('hide');
                    } else {
                        console.error('Error adding business type');
                    }
                },
                error: function (data) {
                    console.error('AJAX request failed');
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function () {
    $(document).on('click', '.deleteother', function (e) {
        e.preventDefault();

        var BusinessothertypeId = $(this).data('id'); // Get the ID from data attribute

        if (!BusinessothertypeId) {
            console.error("No ID found for deletion");
            return;
        }

        if (confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                url: '{{ route('empbusinessothertype.delete') }}', 
                type: 'POST',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'), // CSRF token
                    'id': BusinessothertypeId
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#per_' + BusinessothertypeId).fadeOut(500, function () {
                            $(this).remove(); // Remove the row after fading out
                        });
                    } else {
                        alert('Error deleting record.');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', error);
                }
            });
        }
    });
});

</script>
<script>
$(document).ready(function () {
        $('#otherbusinessModal').on('hidden.bs.modal', function (e) {
            console.log('Modal hidden event triggered');
        });
        
        $('#other_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var businessnameother = $('#businessnameother').val();
        
        if(businessnameother != "")
        {
        $.ajax({
            type: 'POST',
            url: '{{ route('empbusinesstypeother.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    $('#profession_license_typenew').append('<option value="' + businessnameother + '" id="per_' + data.id + '">' + businessnameother + '</option>');
                    $('#businessnameother').val('');
                    $('#otherbusinessModal').modal('hide');
                    $("#servs111").load(" #servs111 > *");
                    //$("#servs1111").load(location.href + " #servs1111 > *");
                } else {
                    console.error('Error adding business type');
                }
            },
            error: function (data) {
                console.error('AJAX request failed');
            }
        });
        }
    });

    });
</script>
<script>
    
</script>

<script>
function submitForm(event) {
        event.preventDefault(); // Prevent the default form submission

        // Get the business name entered by the user
        var businessName = $('#businessname').val();

        // Perform AJAX request to get updated options for the dropdown
        $.ajax({
            type: 'POST',
            url: '/gets-busines-options', // Replace with the actual route
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                businessName: businessName
            },
            success: function (response) {
                // Assuming response contains an array of options, update the dropdown
                var dropdown = $('#profession_license_typenew');
                dropdown.empty(); // Clear existing options

                // Append new options to the dropdown
                $.each(response.options, function (index, option) {
                    dropdown.append('<option value="' + option.value + '">' + option.text + '</option>');
                });
            },
            error: function (error) {
                console.error('Error updating dropdown:', error);
            }
        });
    }
</script>
<script>
     $(document).ready(function() {
    // Event listener for the "Edit" button click
    $(document).on('click', '.removeButton', function(e) {
        e.preventDefault();

        var target = $(this);
        var dataId = target.data('business-id');
        var editForm = $('#editForm_' + dataId);

        // Hide other edit forms
        $('.edit-form').hide();

        // Show the current edit form
        editForm.show();
    });
});
</script>
<script>
$(document).ready(function() {
    $(".updatedepartment").click(function(e) {
        e.preventDefault();

        var formData = $(this).closest('form').serialize();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var currentForm = $(this).closest('form');

        $.ajax({
            type: "POST",
            url: "{{ route('empupdate-business-type') }}",
            data: formData,
            success: function(response) {
            var updatedBusinessName = response.updatedBusinessName;
                $('#businessID').text(updatedBusinessName);

                var businessId = response.businessId;

                // Update the displayed business name
                $('#cur_' + businessId + ' a').text(updatedBusinessName);
                // Optionally, you can hide the form after successful update

                location.reload();
                currentForm.hide();
            },
            error: function(error) {
                console.error('Error updating record:', error);
            }
        });
    });
});

/* $(document).ready(function () { */
/* $('.delete').on('click', function () {
    var businessId = $(this).data('business-id');
    console.log('Business ID:', businessId); // Log the businessId to verify it's correct

    if (confirm('Are you sure you want to delete this business type?')) {
        $.ajax({
            type: 'POST',
            url: '/delete-business-type',
            data: {
                '_token': $('input[name=_token]').val(),
                'business_id': businessId
            },
            success: function (data) {
                if (data.success) {
                    console.log('Business type deleted successfully');
                    $('#cur_' + businessId).remove();
                    location.reload();
                } else {
                    console.error('Error deleting business type:', data.message);
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX request failed:', error);
                console.log(xhr.responseText);
            }
        });
    }
}); */




   /*  }); */


</script>

<script>

$('#accountcode').change(function(e) {
    var account_id = $('#accountcode').val();
    if (!account_id) {
        $('#account_name').val('');
        $('#account_belongs_to').val('');
        return; // Exit if no account is selected
    }

    $.ajax({
        type: "post",
        url: "{{ route('admin.accountcodedetail') }}",
        dataType: "json",
        data: {
            account_id: account_id,
            _token: "{{ csrf_token() }}" 
        },
        success: function(data) {
            $('#account_name').val(data.account_name || '');
            $('#account_belongs_to').val(data.account_belongs_to || '');
        },
        error: function(xhr, status, error) {
            console.error("Error: " + error);
            console.log(xhr.responseText);
            alert("An error occurred while fetching account details.");
        }
    });
});

 

     $(document).ready(function () {
        $('.addopt2_update').click(function () {
       
            var businesstypeId = $('#update_type_businessid').val();
            var updatedBusinesstype = $('#update_businesstype').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('empvendor-update') }}',
                data: {
                    '_token': $('input[name=_token]').val(),
                    'businesstypeId': businesstypeId,
                    'updatedBusinesstype': updatedBusinesstype
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Type Of Business updated successfully!');
                         $("#serv1111").load(" #serv1111 > *");
                          $('#per_' + businesstypeId).text(businesstypeId);

                         $('#basicExampleModal2_update').modal('hide');
                    } else {
                        console.error('Error updating method of payment');
                    }
                },
                error: function () {
                    console.error('AJAX request failed');
                }
            });
        });
         
    });


$(document).on('click','.basicExampleModal2_update' , function() {
     var id = $(this).attr('data-id');
     var period = $(this).attr('data-periodname');
     $('#update_type_businessid').val(id);
     $('#update_businesstype').val(period);
  });

  $(document).ready(function () {
        $(document).on('click', '.delete223', function (e) {
            e.preventDefault();
            var BusinesstypeId = $(this).data('id');
            
            if(confirm("Are you sure you want to delete this record?")) {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('empvendor.delete') }}',
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'BusinesstypeId': BusinesstypeId
                    },
                    success: function (data) {
                        if (data.status === 'success') {
                            alert('Record deleted successfully!');
                            $('#per_' + BusinesstypeId).remove(); // Remove the list item from the DOM
                            $("#serv1111").load(" #serv1111 > *");
                        } else {
                            console.error('Error deleting record');
                        }
                    },
                    error: function () {
                        console.error('AJAX request failed');
                    }
                });
            }
        });
    });

    $(document).ready(function () {
        $('#addservice').on('hidden.bs.modal', function (e) {
            console.log('Modal hidden event triggered');
        });
        
          $('.service_ajax').click(function () {
            
            var businessType = $('#serviceType').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('empvendors.add') }}',
                data: {
                    '_token': $('input[name=_token]').val(),
                    'businessType': businessType,
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Successfully added!');
                        
                        // Append the new option to the select box
                        $('#typeofservice').append('<option value=' + businessType + '>' + businessType + '</option>');
                        
                        // Optionally, you can clear the input field
                        $('#serviceType').val('');

                        $('#addservice').modal('hide');
                        $("#serv1111s").load(" #serv1111s > *");
                    } else {
                        console.error('Error adding business type');
                    }
                },
                error: function (data) {
                    console.error('AJAX request failed');
                }
            });
        });
    });

     $(document).ready(function () {
        $('.addopt2_supdate').click(function () {
       
            var businesstypeId = $('#update_type_sbusinessid').val();
            var updatedBusinesstype = $('#update_sbusinesstype').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('empvendors-update') }}',
                data: {
                    '_token': $('input[name=_token]').val(),
                    'businesstypeId': businesstypeId,
                    'updatedBusinesstype': updatedBusinesstype
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Type Of Business updated successfully!');
                         $("#serv1111s").load(" #serv1111s > *");
                          $('#pers_' + businesstypeId).text(businesstypeId);

                         $('#basicExampleModal2_supdate').modal('hide');
                    } else {
                        console.error('Error updating method of payment');
                    }
                },
                error: function () {
                    console.error('AJAX request failed');
                }
            });
        });
         
    });


$(document).on('click','.basicExampleModal2_supdate' , function() {
     var id = $(this).attr('data-sid');
     var period = $(this).attr('data-speriodname');
     
     $('#update_type_sbusinessid').val(id);
     $('#update_sbusinesstype').val(period);
  });

  $(document).ready(function () {
        $(document).on('click', '.delete22', function (e) {
            e.preventDefault();
            var BusinesstypeId = $(this).data('id');
            
            if(confirm("Are you sure you want to delete this record?")) {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('empvendors.delete') }}',
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'BusinesstypeId': BusinesstypeId
                    },
                    success: function (data) {
                        if (data.status === 'success') {
                            alert('Record deleted successfully!');
                            $('#pers_' + BusinesstypeId).remove(); // Remove the list item from the DOM
                            $("#serv1111s").load(" #serv1111s > *");
                        } else {
                            console.error('Error deleting record');
                        }
                    },
                    error: function () {
                        console.error('AJAX request failed');
                    }
                });
            }
        });
    });
  </script>

<script>

</script>

<script type="text/javascript">


 


 $('.btnPrevious').click(function(){
  $('.nav-pills > .active').prev('li').find('a').trigger('click');
});
</script>
<script type="text/javascript">
      function isNumber(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
          return false;
      }
      return true;
    }
  $.ajaxSetup({headers: {'X-CSRF-Token': $('input[name="_token"]').val()}});
  $(document).ready(function () {
    $.validator.addMethod("bankname", function (value, element) {
      return this.optional(element) || /^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/i.test(value);
  }, "Email Address is invalid: Please enter a valid email address.");
    var $validator = $("#bankingsetup_form").validate({
      rules: {
          entity: {
            required: true,                            
        },

       
    },
    messages: {
      entity: {
        required: "Please Select Type of Business",
    },
}
});
});

  $('document').ready(function () {
      $('#business_name').on('input', function () {
          var business_name=$('#business_name').val();
          if (this.value != '') {
            $(".btnNext1").css({"display": "block"});
        } else {
            $(".btnNext1").css({"display": "none"});
        }
    });

    $('#contact_last_name').on('input', function () {
          var contact_last_name=$('#contact_last_name').val();
          if (this.value != '') {
            $(".btnNext2").css({"display": "block"});
        } else {
            $(".btnNext2").css({"display": "none"});
        }
    });

    $('#typeofbusiness').on('input', function () {
          var typeofbusiness=$('#typeofbusiness').val();
          if (this.value != '') {
            $(".btnNext3").css({"display": "block"});
        } else {
            $(".btnNext3").css({"display": "none"});
        }
    });
  });



</script>
<script type="text/javascript">

  var flag = $("#hiddenflag").val();
  $('#addmore_Routing').click(function()
  {
     flag++;
     $('.Routing').append('<div class="row " id="row'+flag+'"> <div class="col-lg-8 col-md-6" style="width: 72%;margin-right: 3px;margin-left: 1%"><div class="form-group"> <input type="text" placeholder="Bank Routing Number" name="routingnumber[]" maxlength="9" minlength="2"class="form-control required routingnumber" id="routingnumber'+flag+'"></div></div><div class="col-lg-1 btnremove_Routing"><div class="form-group"><a id="bindAddMore" class="readmore1"><i class="btn btn-xs btn-danger"> Remove</i> </a></div></div></div>');
 });


  $('.add_Routing_form').on('click','.btnremove_Routing',function(e)
  {
     e.preventDefault();
     $(this).parent('div').remove();
 });


  $('#bankname').on('blur', function () {
    var bankname = $("#bankname").val();
    $.get('{!!URL::to('get_checkbankname_duplication')!!}?bankname=' + bankname, function (data) {
        if (data >0) {
            $('.errors_message').show();
            $('.btn_new_save').prop("disabled", true);
        } else {
          $('.errors_message').hide();
          $('.btn_new_save').prop("disabled", false);
      }
  });
});
  $(document).ready(function(){
    $(document).on('change','#bank_countryId', function()
    {
        //console.log('htm');
        var id = $(this).val();


      
      $.get('{!!URL::to('/getcountywise_state')!!}?id='+id, function(data)
      {  
        $('#bankstate').empty();
        $('#contact_state').empty();
        $('#bankstate').append('<option value="">Select</option>');
        $('#contact_state').append('<option value="">Select</option>');
        $.each(data, function(index, subcatobj)
        {
         $('#bankstate').append('<option value="'+subcatobj.state+'">'+subcatobj.state+'</option>');
         $('#contact_state').append('<option value="'+subcatobj.state+'">'+subcatobj.state+'</option>');
     })

    });

  });
});
</script>


<script>
$('#typeofbusiness').on('change', function () {
    var type = $(this).val(); // Get the selected value of the dropdown
    
    if (type == "Product") {
        $('.typeofservice').hide();
        $('.typeofproduct').show();
    } else if (type == "Service") {
        $('.typeofservice').show();
        $('.typeofproduct').hide();
    } else {
        // Handle any other cases or defaults here
        $('.typeofservice').hide();
        $('.typeofproduct').hide();
    }
});

   $(document).ready(function(){
    $('.how_bank').show();
   $(document).on('change','.entitys', function()
   {
       //serviceprovide,otherbusiness
       var thiss=$(this).val();

       if(thiss == 'Business')
       {
         $('.categoryshow').hide();
         $('.businessshow').show();
         $('.showinsurance').hide();
         $('.showutility').hide();
         $('.categorys2').attr('required',false);
         $('#business_catagory_name').attr('required',true);
       }
       else if(thiss == 'Other Business')
       {
           $('.categoryshow').show();
           $('.businessshow').hide();
           $('.categorys2').attr('required',true);
           $('#business_catagory_name').attr('required',false);
           $('.showutility').hide();
           $('.showinsurance').hide();
       }
       else
       {
           $('.categorys2').attr('required',false);
           $('#business_catagory_name').attr('required',false);
           $('.categoryshow').hide();
           $('.businessshow').hide();
           $('.showinsurance').hide();
           $('.showutility').hide();
    
       }
   });
   
       $(document).on('change','.categorys2', function()
   {
       var thiss=$(this).val();
       if(thiss =='Utility')
       {
           $('.showutility').show();
           $('.showinsurance').hide();
           
       }
       else if(thiss =='Insurance')
       {
           $('.showutility').hide();
           $('.showinsurance').show();
           
       } else if(thiss =='COAM Master License'){
        $('.COAM_Master_no').show();
        $('.how_bank').hide();
         $('.categorys2').attr('required',true);
          $("#howroshow").attr("onblur",'checkduplication()');
       }
       else
       {
           $('.showutility').hide();
           $('.showinsurance').hide();
           $('.COAM_Master_no').hide();
           
           $('.how_bank').show();
           $('.categorys2').attr('required',false);
            $("#howroshow").removeAttr("onblur",'checkduplication()');
           
       }
   });
   
       $(document).on('change','#business_catagory_name', function()
       {
         var id = $(this).val();
         $.get('{!!URL::to('getRequest_1')!!}?id='+id, function(data)
         { 
           if(data == "")
           {
           }
           else
           {
           }
           $('#image1').empty();
           $.each(data, function(index, subcatobj)
           {
             $('#image1').append('<img src="/public/category/'+subcatobj.business_cat_image+'" alt="" class="img-responsive">');
           })
         });
       });
   });
   $(document).ready(function(){
    $(".phone").keypress(function (e) {
      if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        return false;
      }
      var curchr = this.value.length;
      var curval = $(this).val();
      if (curchr == 3 && curval.indexOf("(") <= -1) {
        $(this).val("(" + curval + ")" + " ");
      } else if (curchr == 4 && curval.indexOf("(") > -1) {
        $(this).val(curval + ")-");
      } else if (curchr == 5 && curval.indexOf(")") > -1) {
        $(this).val(curval + "-");
      } else if (curchr == 9) {
        $(this).val(curval + "-");
        $(this).attr('maxlength', '14');
      }
    });
  });
   
</script>
<script>
   $(document).ready(function(){
       $("select#status").change(function(){
           var selectedCountry = $(this).children("option:selected").val();
           var color = $("option:selected", this).attr("class");
             $("#status").attr("class", color).addClass("form-control1 fsc-input");
       });
   });
</script>
<script>
   $(document).on("change", ".numeric1", function() {
   var sum = 0; 
   $(".numeric1").each(function(){
   sum += +$(this).val().replace("%", "");
   var num = parseFloat($(this).val());
   $(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"%");
   //$(".numeric2").val(num.toFixed(2)); 
   });
   if(sum > 100)
   {
   $(".total").val(sum.toFixed(2)+"%");
   $('.btn-primary1').addClass("disabled");
   $('#t1').show();
   }
   else if(sum < 100)
   {
   $(".total").val(sum.toFixed(2)+"%");
   $('.btn-primary1').addClass("disabled");
   $('#t1').show();
   }
   else if(sum = 100)
   {
   $(".total").val(sum.toFixed(2)+"%");
   $('.btn-primary1').removeClass("disabled");
   $('#t1').hide();
   }
   else
   {
   $(".total").val(sum.toFixed(2)+"%");
   $('.btn-primary1').removeClass("disabled");
   }
   });
</script>
<script>
 var date = $('#ext1').val();
 $('#telephone_type1').on('change', function() {

   if(this.value=='Technical Support')
   {
    document.getElementById('ext1').readOnly =true;
     $('#ext1').val();
     $('.showmanager').hide();
   }
   else if(this.value=='Customer Service')
   {
    document.getElementById('ext1').readOnly =true;
     $('#ext1').val();
     $('.showmanager').show();
   }
   
   else if(this.value=='Mobile')
   {
     document.getElementById('ext1').readOnly =true;
     $('#ext1').val();
     $('.showmanager').hide();

   }
   else
   {
    document.getElementById('ext1').removeAttribute('readonly');
     
     $('#ext1').val('');
    
   }
 }) ;
 $('#contact_telephoneNo1Type').on('change', function() {

   if(this.value=='Office')
   {
     document.getElementById('contact_ext1').removeAttribute('readonly');
     $('#contact_ext1').val();
    
   }
   else if(this.value=='Manager')
   {
     document.getElementById('contact_ext1').removeAttribute('readonly');
     $('#contact_ext1').val();
   
   }
   
   else if(this.value=='Business')
   {
     document.getElementById('contact_ext1').removeAttribute('readonly');
     $('#contact_ext1').val();
  

   }
   else
   {
     document.getElementById('contact_ext1').readOnly =true;
     $('#contact_ext1').val('');
    
   }
 })
</script> 
<script>
   var date = $('#ext2').val();
   $('#telephoneNo2Type').on('change', function() {
   
   if(this.value=='Technical Support')
   {
   document.getElementById('ext2').readOnly =true;
   $('#ext2').val();
   $('.showmanager2').hide();
       
   }
   else if(this.value=='Customer Service')
   {
    document.getElementById('ext2').readOnly =true;
   $('#ext2').val();
   $('.showmanager2').show();
   }
   
   else if(this.value=='Mobile')
   {
  document.getElementById('ext2').readOnly =true;
   $('#ext2').val();
   $('.showmanager2').hide();
   }
   else
   {
  
     document.getElementById('ext2').removeAttribute('readonly');
   $('#ext2').val('');
   $('.showmanager2').hide();
   }
   })
</script>
<script>
   var date = $('#contact_ext2').val();
   $('#contact_telephoneNo2Type').on('change', function() {
   
   if(this.value=='Home')
   {
   document.getElementById('contact_ext2').removeAttribute('readonly');
   $('#contact_ext2').val();
   }
   else
   {
   document.getElementById('contact_ext2').readOnly =true;
   $('#contact_ext2').val('');
   }
   });
    $(document).ready(function(){
   
});
    function faxbli233(f) {
            if (f.faxbli3.checked == true) {
              contact_address1= $('#address').val();

              $('#contact_address').val(contact_address1);
              $('#contact_address').attr('readonly', 'readonly');

              contact_address2= $('#address1').val();
              $('#contact_address1').val(contact_address2);
              $('#contact_address1').attr('readonly', 'readonly');


              city_1= $('#city').val();
              $('#contact_city').val(city_1);
              $('#contact_city').attr('readonly', 'readonly');


              f.contact_state.value = f.stateId.value;
              $('#contact_state').css('appearance', 'none');
              $('#contact_state').prop('disabled', true);
              $('#contact_state').attr('readonly', 'readonly');

             

              zip_1= $('#zip').val();
              $('#contact_zip').val(zip_1);
              $('#contact_zip').attr('readonly', 'readonly');

            } else {
                
             $('#contact_address1').val('');
             $('#contact_address1').removeAttr('readonly');
             
             $('#contact_address1').val('');
             $('#contact_address2').removeAttr('readonly');

             $('#contact_city').val('');
             $('#contact_city').removeAttr('readonly');
             
             $('#contact_state').val('');
             $('#contact_state').css('appearance', '');
             $('#contact_state').prop('disabled', false);
             $('#contact_state').removeAttr("readonly");

             $('#contact_zip').val('');
             $('#contact_zip').removeAttr('readonly');
            }
        }
</script>

<script>
   function FillBilling(f) {
   if(f.billingtoo.checked == true) {
  
   var business_fax = $('#business_fax').val();
      $('#contact_fax').val(business_fax);
      $('#contact_fax').attr('readonly', 'readonly');

   }
   else
   {
   $('#contact_fax').val('');
   $('#contact_fax').removeAttr('readonly');
   }
   }
   function emailbl12(f) {
     if(f.emailbli2.checked == true) 
     {
      var email_1 = $('#email').val();
      $('#contact_email').val(email_1);
      $('#contact_email').attr('readonly', 'readonly');
    }
    else
    {
     $('#contact_email').val('');
     $('#contact_email').removeAttr('readonly');
   }
 }

   function FillBilling123(f) {
   if(f.billingtoo123.checked == true) {
         contact_telephoneNo1Type = $('#telephone_type1').val();
      
       contact_telno1=  $('#motelephoneile').val();
       $('#contact_telno1').val(contact_telno1);
       $('#contact_telno1').attr('readonly', 'readonly');
       contact_telephoneNo1Type = $('#telephone_type1').val();
       $('#contact_telephoneNo1Type').attr('readonly', 'readonly');
       $('#contact_telephoneNo1Type').val(contact_telephoneNo1Type);
       $('#contact_telephoneNo1Type').css('appearance', 'none');
       $('#contact_telephoneNo1Type').prop('disabled', true);
       contact_ext1 =  $('#ext1').val();
       $('#contact_ext1').val(contact_ext1);
       $('#contact_ext1').attr('readonly', 'readonly');

       contact_telno2 =  $('#motelephoneile1').val();
       $('#contact_telno2').val(contact_telno2);
       $('#contact_telno2').attr('readonly', 'readonly');
       contact_telephoneNo2Type =  $('#telephoneNo2Type').val();
       $('#contact_telephoneNo2Type').val(contact_telephoneNo2Type);
       $('#contact_telephoneNo2Type').attr('readonly', 'readonly');
       $('#contact_telephoneNo2Type').css('appearance', 'none');
       $('#contact_telephoneNo2Type').prop('disabled', true);
       contact_ext2 =  $('#ext2').val();
       $('#contact_ext2').val(contact_ext2);
       $('#contact_ext2').attr('readonly', 'readonly');
   
   }
   else
   {
        $('.showcontactmanager1').hide();
           $('.showcontactmanager2').hide();

           $('#showcontactmanager1').hide();
           $('#showcontactmanager2').hide();

           $('#contact_telno1').val('');
           $('#contact_telephoneNo1Type').val('');
           $('#contact_telephoneNo1Type').css('appearance', '');
           $('#contact_telephoneNo1Type').prop('disabled', false);
           $('#contact_ext1').val('');
           $('#contact_telno2').val('');
           $('#contact_telephoneNo2Type').val('');
           $('#contact_telephoneNo2Type').css('appearance', '');
           $('#contact_telephoneNo2Type').prop('disabled', false);
           $('#contact_ext2').val('');

   }
   }
</script>
<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<!-- jQuery -->

<!-- DataTables JS -->
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function () {
        // Initialize DataTable with options
        $('#sampleTable3categroy').DataTable({
            paging: true, // Enable pagination
            searching: true, // Enable search
            order: [], // Disable initial sorting
        });
    });
</script>
<script>
    $(document).ready(function () {
        var currentTab = 1;

        // Function to show/hide buttons based on the current tab
        function updateButtons() {
            $('.btnNext1, .btnNext2, .btnPrevious').hide();

            if (currentTab === 1) {
                $('.btnNext1').hide();
            } else if (currentTab === 2) {
                $('.btnPrevious').show();
            } else if (currentTab === 3) {
                $('.btnPrevious').show();
            } else if (currentTab === 4) {
                $('.btnPrevious4').show();
            }
        }

        // Click event for Next button on tab1
        $('.btnNext1').on('click', function () {
            currentTab = 2;
            $('#mytabs li').removeClass('active');
            $('.resactab1').addClass('active');
            $('#tab1').removeClass('active');
            $('#tab2').addClass('active');
            
            updateButtons();
        });

        // Click event for Next button on tab2
        $('.btnNext2').on('click', function (event) {
          var fname = $('#contact_first_name').val();
          var lname = $('#contact_last_name').val();
          
          // Validate first name
          if (fname === "") {
              $('.t1').show();
              event.preventDefault(); // Prevent form submission if validation fails
          } else {
              $('.t1').hide();
          }

          // Validate last name
          if (lname === "") {
              $('.t2').show();
              event.preventDefault(); // Prevent form submission if validation fails
          } else {
              $('.t2').hide();
          }

          // If both fields are filled, proceed to next tab
          if (fname !== "" && lname !== "") {
              currentTab = 3;
              $('#mytabs li').removeClass('active');
              $('.resactab2').addClass('active');
              $('#tab2').removeClass('active');
              $('#tab3').addClass('active');
              $(".resactab1").addClass("selected-bg").removeClass("pointerevnent_none");
              $(".resactab2").addClass("selected-bg").removeClass("pointerevnent_none");
              updateButtons();
          }
      });

        $('.btnNext3').on('click', function () {
            currentTab = 4;
            $('#mytabs li').removeClass('active');
            $('.resactab3').addClass('active');
            $('#tab3').removeClass('active');
            $('#tab4').addClass('active');
            updateButtons();
        });

        // Click event for Previous button
        $('.btnPrevious').on('click', function () {
            if (currentTab > 1) {
                currentTab--;
                $('#mytabs li').removeClass('active');
                $('.resactab' + currentTab).addClass('active');
                $('#tab' + (currentTab + 1)).removeClass('active');
                $('#tab' + currentTab).addClass('active');
                updateButtons();
            }
        });

        // Initialize button visibility
        updateButtons();
    });
</script>
<script>
        $('#entity').change(function(e) {
        $('.purchase_estimate_date-asterisktype').hide();
    });
         $('#type_of_insurance_com').change(function(e) {
        $('.purchase_estimate_date-asteriskinsurance').hide();
    });
         $('#business_name').keyup(function(e) {
        $('.purchase_estimate_date-asteriskvendor').hide();
    });
          $('#bank_countryId').change(function(e) {
        $('.purchase_estimate_date-asteriskcountry').hide();
    });
           $('#motelephoneile').keyup(function(e) {
        $('.purchase_estimate_date-asterisktelephone1').hide();
    });
           $('#email').keyup(function(e) {
        $('.purchase_estimate_date-asteriskemail').hide();
    });
             
     $('#contact_last_name').keyup(function(e) {
        $('.purchase_estimate_date-asterisk1name').hide();
    });
    $('#typeofbusiness').change(function(e) {
        $('.purchase_estimate_date-asterisk2name').hide();
    });
    
</script>
    <script>

var highestNote = 0;

    function education_fields() {
        var objTo = document.getElementById('education_fields');
        
        var divtest = document.createElement("div");
        highestNote++;
        divtest.setAttribute("class", "form-group removeclass" + highestNote);
        divtest.innerHTML = '<label class="control-label col-lg-4 col-md-3 col-xs-12 nc-btn">Note :</label><div class="col-md-5 col-xs-10"><input name="notes[]" value="" type="text" id="notes" placeholder="Create Note" class=" form-control" /></div></div><div class="col-md-1 col-xs-2"> <button class="btn btn-success" type="button" onclick="remove_education_fields(' + highestNote + ');"><span class="fa fa-minus" aria-hidden="true"></span> </button></div></div></div>';
        objTo.appendChild(divtest);
        $(".effective_date").datepicker({
            autoclose: true,
            orientation: "top",
            endDate: "today"
        });
    }
  function remove_education_fields(rid) {
    $('.removeclass' + rid).remove();
    // Update highestNote if the removed note was the highest note
    if (rid == highestNote) {
        highestNote--;
    }
    };

    var highestconvsheet = 0;

    function education_con_fields() {
        var objTo = document.getElementById('education_con_fields');
        
        var divtest = document.createElement("div");
        highestconvsheet++;
        divtest.setAttribute("class", "form-group removeclass" + highestconvsheet);
        divtest.innerHTML = '<label class="control-label col-lg-4 col-md-3 col-xs-12 nc-btn">Conversation Sheet :</label><div class="col-md-5 col-xs-10"><input name="conversationsheet[]" value="" type="text" id="convsheet" placeholder="Create Note" class=" form-control" /></div></div><div class="col-md-1 col-xs-2"> <button class="btn btn-success" type="button" onclick="remove_education_fields(' + highestconvsheet + ');"><span class="fa fa-minus" aria-hidden="true"></span> </button></div></div></div>';
        objTo.appendChild(divtest);
        $(".effective_date").datepicker({
            autoclose: true,
            orientation: "top",
            endDate: "today"
        });
    }
  function remove_education_fields(rid) {
    $('.removeclass' + rid).remove();
    // Update highestNote if the removed note was the highest note
    if (rid == highestconvsheet) {
        highestconvsheet--;
    }
    };

    $(document).ready(function () {
        $('#addtitle').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#title_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var titleadd = $('#titleadd').val();
        
        if(titleadd != "")
        {
        $.ajax({
            type: 'POST',
            url: '{{ route('ftitle.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    $('#contact_title').append('<option value="' + titleadd + '" id="per_' + data.id + '">' + titleadd + '</option>');
                    $('#titleadd').val('');
                    $('#addtitle').modal('hide');
                    $("#servs1111").load(location.href + " #servs1111 > *");
                } else {
                    console.error('Error adding business type');
                }
            },
            error: function (data) {
                console.error('AJAX request failed');
            }
        });
        }
    });
});
$(document).ready(function () {
    $('.addopt2_update').click(function () {
    
        var update_titleid = $('#update_titleid').val();
        var updatetitle = $('#update_titles').val();

        $.ajax({
            type: 'POST',
            url: '{{ route('ftitle-update') }}',
            data: {
                '_token': $('input[name=_token]').val(),
                'update_titleid': update_titleid,
                'updatetitle': updatetitle
            },
            success: function (data) {
                if (data.status === 'success') {
                    alert('Title updated successfully!');
                        $("#servs1111").load(" #servs1111 > *");
                        $('#pert_' + update_titleid).text(updatetitle);

                        $('#basicExampleModal2_update123').modal('hide');
                } else {
                    console.error('Error updating method of payment');
                }
            },
            error: function () {
                console.error('AJAX request failed');
            }
        });
    });
        
});


$(document).on('click','.basicExampleModal2_update123' , function() {
    var id = $(this).attr('data-id');
    var period = $(this).attr('data-periodname');

    $('#update_titleid').val(id);
    $('#update_titles').val(period);
});

$(document).ready(function () {
    $(document).on('click', '.deletetitle2', function (e) {
        e.preventDefault();
        
        var BusinesstypeId = $(this).data('id');

        if (!BusinesstypeId) {
            console.error("No ID found for deletion");
            return;
        }

        if (confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                url: '{{ route('title.deletee') }}',
                type: 'POST',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': BusinesstypeId  // Make sure it matches the controller's expected parameter
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#per_' + BusinesstypeId).remove(); // Remove from DOM
                        $("#servs1111").load(" #servs1111 > *"); // Reload the section
                    } else {
                        alert('Error deleting record.');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', error);
                }
            });
        }
    });
});
</script>  

<script>
    $(document).ready(function() {
        $('#businessTypeTable').DataTable({
            pageLength: 10,
            lengthChange: false,
            ordering: false
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#businessTypeTables').DataTable({
            pageLength: 10,
            lengthChange: false,
            ordering: false
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('#titleTable').DataTable({
            paging: true,
            searching: true,
            info: true,
            lengthChange: false
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#businessTypeTableS').DataTable({
            pageLength: 10,
            lengthChange: false,
            ordering: false,
            info: true
        });
    });
</script>


<style>
    .dataTables_wrapper .dataTables_filter input {
    border: 1px solid #aaa;
    border-radius: 3px;
    padding: 5px;
    background-color: transparent;
    margin-left: 2px;
}
#businessTypeTables_wrapper .dataTables_filter label {
    margin-bottom: 7px;
    margin-left: -340px;
}

#businessTypeTableS_wrapper .dataTables_filter label {
    margin-bottom: 7px;
    margin-left: -340px;
}

</style>
    @endsection()