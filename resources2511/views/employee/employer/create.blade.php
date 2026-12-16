@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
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
.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    padding-left: 10px;
    height: 34px !important;
    user-select: none;
    -webkit-user-select: none;
}
    input[type=checkbox], input[type=radio] {
    margin: 4px 0 0;
    margin-top: 1px\9;
    line-height: normal;
    width: 20px;
    height: 20px;
    position: absolute;
}
    .per_right {
    display: flex;
}
    .btn_new_cancel{
        padding: 0px !important;
        width: 78px !important;
        height: 26px !important;
        border-radius: 7px !important;
        margin-left: 0 !important;
    }
    .pm-btn {
    display: flex;
    padding-left: 0;
    justify-content: end;
}
    .modal-dialog {
	max-width: 600px;
}
/* input[type="file"] {
opacity : 1 !important;
right: -50px !important;
min-width: 114% !important;
} */
ul.curency li {
    border: 1px solid;
    padding: 5px 10px;
    margin-bottom: 7px;
    list-style: none;
}
#listpservice ul.curency li{
	display: flex;
	justify-content: space-between;
	align-items: center;
}
.btnNext, .btnPrevious, .btnPrevious1, .btnPrevious2 {
    background: linear-gradient(to top, #ffcc99 0%, #ff6600 100%) !important;
    width: 125px !important;
    border: 1px solid #ddd !important;
    border-radius: 15px;
    color: #000 !important;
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

   ul.nav.nav-tabs.tabs1 {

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

    }

   .breadcrumb li.completed a:after {

   border-left: 30px solid hsla(153, 57%, 51%, 1);

   } 

   .breadcrumb li a {width: 95%;

   color: white;

   text-decoration: none; 

   padding: 5px 10px;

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

.Req_S {
    color: red;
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

.modal-dialog {
	width: 600px;
	margin: 30px auto;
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


.select2-container--default .select2-selection--multiple .select2-selection__rendered li {line-height: 1.7;	font-size: 14px !important;	color: #000;}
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

.p-0{
    padding: 0;
}
.form-tab-title, .Branch {
	padding: 4px 0px !important;
	width: 68% !important;
	margin-left: 16% !important;
	margin-right: 20% !important;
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
@media (max-width: 767px) {



    .tab_1 {



        line-height: 3;



    }
    .col-xs-4 {
        width: 100%;
        margin-bottom: 5px;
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


@media (max-width:991px) {
    #bcard-preview {max-width: 200px !important;margin-top: 15px;}
    .error {padding-left: 15px !important;margin-top: 5px;}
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

.btnNext, .btnPrevious, .btnPrevious1, .btnPrevious2 {
    padding: 9px 15px;
}


</style>



<script src="https://rawgit.com/RobinHerbots/Inputmask/4.x/dist/jquery.inputmask.bundle.js"></script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>



<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>



<script type="text/javascript"



src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>



<div class="main">



    <section class="content-header">
        <div class="row">
            <div class="pull-left" style="padding-left:15px;">
                <a href="{{url('employee/empresidentialLendor?tab=tab3primary')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
            </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Add Employer</h3>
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

    padding-top: 0px!important;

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

  .btn-1 {
        padding: 5px 9px;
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

    input[type="file"] {opacity: 1 !important;position: unset;text-align: left !important;}
    ul.d-flex.justify-between {display: flex;justify-content: space-between;padding: 0;margin: 0;list-style: none;align-items: center;}


    
@media (max-width: 1400px) and (min-width: 1200px) {
  .form-group > .col-lg-5 {width: 55%;}
}
@media (max-width: 1200px) {
  .breadcrumb > li{width: calc(50% - 2px) !important;margin-left: 1px !important;margin-right: 1px !important;}
  .breadcrumb > li>a{height: auto !important;width: 100%  !important;}
  .breadcrumb li a::before,.breadcrumb li a::after,.breadcrumb li.selected-bg a::after,.breadcrumb li.selected-bg a::before{display: none;}
}

@media (max-width: 500px) {
  .breadcrumb > li{width: calc(100% - 4px) !important;}
  .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9 {width: 100%;}
  .name-box .row .mf-box {padding-left: 15px !important;	padding-right: 15px !important;}
  .pm-btn {margin-top: 10px;}

}

</style>



<form method="post" id="bankingsetup_form" action="{{route('employeremp.store')}}"

class="form-horizontal" name="clientname" enctype="multipart/form-data">

{{csrf_field()}}

<input type="hidden" name="prevURL" value="{{$_REQUEST['prevPage']}}">
<div id="smartwizard" class="smartwizard21"  style="display: "; >

   <ul class="breadcrumb nav nav-pills"style="margin-bottom:0px !important;" id="mytabs">

      <li class="active resactab pointerevnent_none"><a href="#tab1" data-toggle="tab">  Step 1 -- Basic Info </a></li>

      <li class="resactab1 pointerevnent_none"><a href="#tab2" data-toggle="tab">Step: 2 --- Contacts</a></li>

      <li class="resactab2 pointerevnent_none"><a href="#tab3" data-toggle="tab"> <span class="servicenameget">Step: 3 --- Product</span> Information</a></li>

      <li class="resactab3 pointerevnent_none"><a href="#tab4" data-toggle="tab">Step: 4 --- Other</a></li>

  </ul>



  <div class="panel-body">

   <div class="tab-content">

      <div class="tab-pane  active" id="tab1">


          <div class="Branch" >

            <h4 style="margin: 0;">Basic Information</h4>

        </div>

        <br/>

      <div class="form-group {{ $errors->has('business_name') ? ' has-error' : '' }}">

  <label class="control-label col-lg-4 col-md-3">Employer Name :</label>

  <div class="col-lg-5 col-md-7 ac">

    <div class="">

      <div class="business_name">

        <input type="text" class="form-control" placeholder="Employer Name" id="business_name" name="business_name" required="">

      </div>



    </div>

  </div>

  @if ($errors->has('business_name'))

  <span class="help-block">

    <strong>{{ $errors->first('business_name') }}</strong>

  </span>

  @endif
<div class="col-xs-1 purchase_estimate_date-asteriskname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
</div>


<div class="form-group {{ $errors->has('federal_id') ? ' has-error' : '' }}">

  <label class="control-label col-lg-4 col-md-3">Federal ID : </label>

  <div class="col-lg-5 col-md-7 ac">

    <div class="">

      <div class="business_name">

        <input type="text" class="form-control" placeholder="Federal ID" id="federal_id" name="federal_id" onblur="getValidFederalID(this)">

      </div>



    </div>

  </div>

  
  <span id="federal_id_error_div" class="help-block">
      
      @if ($errors->has('federal_id'))
    <strong>{{ $errors->first('federal_id') }}</strong>
        @endif

  </span>

 <!-- <div class="col-lg-1 purchase_estimate_date-asteriskfederal error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->

</div>


<div class="form-group {{ $errors->has('typeofindustry') ? 'has-error' : ''}}">

  <label class="control-label col-lg-4 col-md-3">Type of Industry : </label>

  <div class="col-lg-5 col-md-7 ac">

        <div class="row">
            <div class="col-md-9">
           
              <?php $typeofBusiness =  DB::table('industry_type')->get(); ?>
                <select type="text" class="form-control fsc-input" placeholder="Type of Industry" name="typeofindustry" id="typeofindustry" >
                <option value="">-Select-</option>
                @foreach($typeofBusiness as $type)
                <option value="{{$type->typeofindustry}}" id="per_{{$type->id}}" >{{$type->typeofindustry}}</option>
                @endforeach
                </select>
        
                @if ($errors->has('typeofindustry'))
        
                <span class="help-block">
        
                    <strong>{{ $errors->first('typeofindustry') }}</strong>
        
                </span>
        
                @endif
            </div>
            <div class="col-md-3 pm-btn">
               <a href="#" data-toggle="modal" data-target="#addservice" class="btn btn-primary" style="margin-right:10px;"><i class="fa fa-plus"></i></a>
               <a href="#" data-toggle="modal" data-target="#listservice" class="btn btn-primary">
                   <i class="fa fa-minus"></i>
               </a>      
           </div>
        </div>


 </div>

</div>




 <div class="form-group {{ $errors->has('bankaddress') ? ' has-error' : '' }}">

    <label class="control-label col-lg-4 col-md-3"> Country : </label>

    <div class="col-lg-5 col-md-7">
        <div class="row">
            <div class="col-md-4">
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











<div class="form-group {{ $errors->has('address') ? 'has-error' : ''}}">

  <label class="control-label col-lg-4 col-md-3">Address 1 : </label>

  <div class="col-lg-5 col-md-7 ac">
    <div class="row">
        <div class="col-md-12">
            <input type="text" class="form-control fsc-input" placeholder="Address 1" name="address" id="address" >
         
            @if ($errors->has('address'))
         
            <span class="help-block">
         
              <strong>{{ $errors->first('address') }}</strong>
         
            </span>
         
            @endif
        </div>
    </div>


 </div>

</div>

<div class="form-group {{ $errors->has('address1') ? 'has-error' : ''}}">

  <label class="control-label col-lg-4 col-md-3">Address 2 : </label>

  <div class="col-lg-5 col-md-7 ac">
    <div class="row">
        <div class="col-md-12">
            <input type="text" class="form-control fsc-input" placeholder="Address 2" name="address1" id="address1">
        </div>
    </div>


 </div>

</div>





<div class="form-group {{ $errors->has('zip') ? 'has-error' : ''}} {{ $errors->has('stateId') ? 'has-error' : ''}} {{ $errors->has('city') ? 'has-error' : ''}}">

  <label class="control-label col-lg-4 col-md-3">City / State / Zip : </label>

  <div class="col-lg-5 col-md-7 ac">

   <div class="row">

    <div class="col-md-4 col-xs-4">

     <input type="text" class="form-control fsc-input" id="city" name="city" placeholder="City" value="">

     @if ($errors->has('city'))

     <span class="help-block">

       <strong>{{ $errors->first('city') }}</strong>

     </span>

     @endif                               

   </div>

   <div class="col-md-4 col-xs-4">

     <div class="dropdown" >

      <select name="stateId" id="bankstate" class="form-control fsc-input bfh-states"  data-country="countries_states1">

       <option value="">Select</option>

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

    <div class="col-md-4 col-xs-4">

     <input name="telephone" type="text" id="motelephoneile" class="form-control" 

     placeholder="(999) 999-9999" >

     @if ($errors->has('telephone'))

     <span class="help-block">

       <strong>{{ $errors->first('telephone') }}</strong>

     </span>

     @endif

   </div>

   <!-- <div class="col-lg-1 purchase_estimate_date-asterisktelephone error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->

   <div class="col-md-4 col-xs-4">

     <select name="telephoneNo1Type" id="telephoneNo1Type" class="form-control fsc-input">

      <option value="">Select</option>

      <option value="Business">Business</option>

      <option value="Office">Office</option>

      <option value="Technical Support">Tech. Supp.</option>

      <option value="Customer Service">CSR</option>

      <option value="Work">Work</option>

      <option value="Mobile">Mobile</option>

    </select>
    
  </div>
  <!-- <div class="col-lg-1 purchase_estimate_date-asteriskselect error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->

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

    <div class="col-md-4 col-xs-4">

     <input name="motelephoneile1" type="text" id="motelephoneile1" class="form-control" 

     placeholder="(999) 999-9999">

   </div>

   <div class="col-md-4 col-xs-4">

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

  <div class="col-md-4 col-xs-4">

   <input class="form-control fsc-input" id="ext2" maxlength="5" readonly name="ext2" placeholder="Ext" type="text">

 </div>

</div>

</div>

</div>

 

<div class="form-group {{ $errors->has('email') ? 'has-error' : ''}}">

  <label class="control-label col-lg-4 col-md-3">Email : </label>

  <div class="col-lg-5 col-md-7 ac">
    <div class="row">
        <div class="col-md-12">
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

      <div class="col-md-4">

       <input type="text" class="form-control fsc-input" id="business_fax" name="business_fax" placeholder="(999) 999-9999">

     </div>

   </div>

 </div>

</div>

<div class="form-group {{ $errors->has('website') ? 'has-error' : ''}}">

  <label class="control-label col-lg-4 col-md-3">Website : </label>

  <div class="col-lg-5 col-md-7 ac" >
    <div class="row">
        <div class="col-md-12">

            <input type="text" class="form-control fsc-input" id="website" value="" name="website" placeholder="Website address">
        </div>
    </div>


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

<ul class="d-flex justify-between">
        <li><span style="min-width: 124px;"></span></li>
        <li><a class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;" href="{{url('employee/empresidentialLendor?tab=tab3primary')}}">Cancel</a></li>
        <li><a class="next_btn btnNext btnNext1" style="display:none;">Next >></a></li>
    </ul>

</div>
<div class="tab-pane " id="tab2">
  <div class="Branch">
    <h4 style="margin: 0;">Contact Information</h4>
  </div>
 <div class="form-group personal name-box">
    <label class="control-label col-lg-4 col-md-3">Name :</label>
        <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
         <div class="row">
            <div class="col-lg-3 col-md-3 col-xs-3 fsc-form-col fsc-element-margin">
                    <select class="form-control fsc-input"
                    id="contact_nametype" onchange="checkasterisk('contact_nametype')"  name="contact_nametype"  required="">
                    <option value="">Select</option>
                    <option value="Mr.">Mr.</option>
                    <option value="Mrs.">Mrs.</option>
                    <option value="Miss.">Miss.</option>
                </select>
            </div>
            <div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">
                <input type="text"
                class="form-control  fsc-input textonly"
                id="contact_first_name" onkeyup="checkasterisk('contact_first_name')" name="contact_first_name"
                placeholder="First Name" required="">
            </div>
            <div class="col-lg-1 col-md-1 col-xs-1 fsc-element-margin mf-box p-0"
                style="">
                <input type="text"
                class="form-control fsc-input textonly"id="contact_middle_name" maxlength="1"
                name="contact_middle_name" placeholder="M" >
            </div>
            <div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">
                <input type="text"class="form-control fsc-input textonly" id="contact_last_name" onkeyup="checkasterisk('contact_last_name')" name="contact_last_name" placeholder="Last name" required="" >
            </div>
        </div>
        			
        </div>
        <div class="col-xs-1 businessasterisk error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
</div>

<?php $titles = DB::table('fin_title')->orderby('title','asc')->get(); ?>
<div class="form-group row">
  <label class="control-label col-lg-4 col-md-3">Title
  :</label>
  <div class="col-md-3" style="width: 24.5%;">
    <select type="text" class="form-control"id="contact_title" name="contact_title"
    value="">
        <option value="" >Select</option>
        @foreach ($titles as $title)
        <option value="{{ ucwords(strtoupper($title->title)) }}" id="pert_{{$title->id}}" >{{ ucwords(strtoupper($title->title)) }}	</option>
        @endforeach
    </select>
  </div>
  <div class="col-md-2" style="display: flex;justify-content: end;padding-right: 8px;">
    <a href="#" data-toggle="modal" data-target="#addtitle" class="btn btn-primary" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
    <a href="#" data-toggle="modal" data-target="#listtitle" class="btn btn-primary"><i class="fa fa-minus"></i></a>      
</div>
</div>
<div class="form-group" style="margin-bottom:0px;">
  <label class="control-label col-lg-4 col-md-3"></label>
  <div class="5 col-md-7">

    <input type="checkbox" class="" id="faxbli3" name="same_as_basic_address" value="1" onclick="faxbli233(this.form)">

     <label for="faxbli3" style="margin-left: 30px;margin-top: 3px;">Same As Basic Address</label>

  </div>

</div>

<div class="form-group {{ $errors->has('contact_address') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3"> Address 1 :
    <span class="star-required"></span></label>
    <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
       <div class="row">
          <div class="col-lg-12 col-xs-12">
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
        <div class="col-lg-12 col-xs-12">
           <input type="text"
           class="form-control fsc-input" id="contact_address1"name="contact_address1"  placeholder=" Address 2">
       </div>
   </div>
</div>
</div>
<div class="form-group {{ $errors->has('contact_city') ? 'has-error' : ''}} {{ $errors->has('contact_city') ? 'has-error' : ''}}{{ $errors->has('contact_city') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">City / State / Zip :
    <span class="star-required"></span></label>
    <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
       <div class="row">
        <div class="col-lg-4 col-md-4 col-xs-4">
         <input type="text"  class="form-control fsc-input"  id="contact_city" name="contact_city"   placeholder="City">
       </div>
         <div class="col-lg-4 col-md-4 col-xs-4">
           <div class="dropdown" >
             <select class="form-control" name="contact_state" id="contact_state" >

             </select>
            </div>
        </div>
      <div class="col-lg-4 col-md-4 col-xs-4">
         <input type="text"
         class="form-control fsc-input zip" id="contact_zip" name="contact_zip" maxlength="6" placeholder="Zip" >
     </div>
 </div>
</div>
</div>

<div class="form-group" style="margin-bottom:0px;">
 <label class="control-label col-lg-4 col-md-3"></label>
 <div class="5 col-md-7">
  <input type="checkbox" class="" id="bill1" name="billingtoo123" value="1" onclick="FillBilling123(this.form)"> <label for="bill1" style="margin-left: 30px;margin-top: 3px;">Same as Business Telephone</label>
</div>
</div>

<div class="form-group">
 <label class="control-label col-lg-4 col-md-3">Telephone 1 # :</label>
 <div class="col-lg-5 col-md-7">
   <div class="row">
     <div class="col-md-4 col-xs-4">
      <input name="contact_telno1"   type="tel" id="contact_telno1" class="form-control phone" placeholder="(999) 999-9999" />
    </div>
    <div class="col-md-4 col-xs-4">
      <select name="contact_telephoneNo1Type" id="contact_telephoneNo1Type" class="form-control fsc-input">
       <option value="">Select</option>
       <option value="Business">Business</option>
       <option value="Office">Office</option>
       <option value="Mobile">Mobile</option>
       <option value="Other">Other</option>
       <option value="Work">Work</option>
       <option value="Technical Support">Tech. Supp.</option>
       <option value="Customer Service">CSR</option>
     </select>
   </div>
   <div class="col-md-4 col-xs-4">
    <input class="form-control fsc-input" id="contact_ext1" maxlength="5" readonly  name="contact_ext1" placeholder="Ext" type="text">

    <div class="showguardian" style="display:none;">
        <select name="guardian" id="guardian"
        class="form-control fsc-input">
        <option value="">Select</option>
        <option value="Himself">Himself</option>
        <option value="Herself">Herself</option>
        <option value="Spouse">Spouse</option>
        <option value="Father">Father</option>
        <option value="Mother">Mother</option>
        <option value="Daughter">Daughter</option>
        <option value="Son">Son</option>
        <option value="Uncle">Uncle</option>
        <option value="Aunty">Aunty</option>
        <option value="Other">Other</option>
    </select>
</div>
  </div>
</div>
</div>
</div>


<div class="form-group">
 <label class="control-label col-lg-4 col-md-3">Telephone 2 # :</label>
 <div class="col-lg-5 col-md-7">
   <div class="row">
     <div class="col-md-4 col-xs-4">
      <input name="contact_telno2" type="tel" id="contact_telno2" class="form-control phone" placeholder="(999) 999-9999" />
    </div>
    <div class="col-md-4 col-xs-4">
      <select name="contact_telephoneNo2Type" id="contact_telephoneNo2Type" class="form-control fsc-input">
          <option value="">Select</option>
          <option value="Business">Business</option>
          <option value="Office">Office</option>
          <option value="Mobile">Mobile</option>
          <option value="Work">Work</option>
          <option value="Other">Other</option>
          <option value="Technical Support">Tech. Supp.</option>
          <option value="Customer Service">CSR</option>
      </select>
        <div class="showguardian2" style="display:none;">
                    <select name="guardian21" id="guardian2" class="form-control fsc-input">
                        <option value="">Select</option>
                        <option value="Himself">Himself</option>
                        <option value="Herself">Herself</option>
                        <option value="Spouse">Spouse</option>
                        <option value="Father">Father</option>
                        <option value="Mother">Mother</option>
                        <option value="Daughter">Daughter</option>
                        <option value="Son">Son</option>
                        <option value="Uncle">Uncle</option>
                        <option value="Aunty">Aunty</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
   </div>
   <div class="col-md-4 col-xs-4">
    <input class="form-control fsc-input" id="contact_ext2" maxlength="5" readonly  name="contact_ext2" placeholder="Ext" type="text">
  </div>
</div>
</div>
</div>

<div class="form-group" style="margin-bottom:0px;">
 <label class="control-label col-lg-4 col-md-3"></label>
 <div class="5 col-md-7">
  <input id="bill2" type="checkbox" class="" name="billingtoo" value="1" onclick="FillBilling(this.form)"> <label for="bill2" style="margin-left: 30px;margin-top: 3px;">Same As Above Business Fax</label>
</div> 
</div>
<div class="form-group {{ $errors->has('contact_fax') ? ' has-error' : '' }}">
 <label class="control-label col-lg-4 col-md-3">Fax No. :</label>
 <div class="col-lg-5 col-md-7">
   <div class="row">
     <div class="col-md-4">
      <input name="contact_fax_1"  type="tel" id="contact_fax" class="form-control" placeholder="(999) 999-9999" />
    </div>
  </div>
</div>
</div>

<div class="form-group" style="margin-bottom:0px;">
 <label class="control-label col-lg-4 col-md-3"></label>
 <div class="5 col-md-7">
  <input id="bill3" type="checkbox" class="" name="emailbli2" value="1" onclick="emailbl12(this.form)"> <label for="bill3" style="margin-left: 30px;margin-top: 3px;">Same As Above Email</label>
</div>
</div>
<div class="form-group ">
  <label class="control-label col-lg-4 col-md-3"><span class="bus"></span>
    Email : </label>
    <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
     <div class="row">
      <div class="col-lg-8 col-xs-12">
       <input type="email" class="form-control fsc-input valid" id="contact_email" name="contact_email" placeholder="Email ID" value="" aria-invalid="false">
   </div>
</div>
</div>
</div>

<ul class="d-flex justify-between"> 
    <li><a class="prev_btn btnPrevious1" ><< Previous</a></li>
    <li><a class="btn_new_cancel" style="margin-bottom:0px;" href="{{url('employee/empresidentialLendor?tab=tab3primary')}}">Cancel</a></li>
    <li><a class="next_btn btnNext btnNext2" style="display:none;" >Next >></a></li>
</ul>

<!-- <div><a class="btn_new_cancel" style="margin-left:830px;margin-top:30px;margin-bottom:-20px;" href="{{url('Ganesh-Admin/residentialLendor?tab=tab3primary')}}">Cancel</a> </div>

<a class="btn btn-primary btnNext btnNext2" style="display:none;" >Next >></a>
<a class="btn btn-primary btnPrevious1" ><< Previous</a> -->


</div>
<div class="tab-pane  " id="tab3">
  <div class="Branch" >
    <h4 style="margin: 0;">Product Information</h4>
     
  </div>
    @php
    $typeofbusiness = DB::table('typeofbusiness')->where('type','Employee')->get();
    @endphp
    <div class="form-group ">
     <label class="control-label col-lg-4 col-md-3">Type of Business : </label>
        <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
            <div class="row">   
                <div class="col-md-9">
                    <select name="business_type[]" id="business_type" required="" class="form-control fsc-input " multiple >
                        <option value=''>---Select---</option>
                        @foreach($typeofbusiness as $type)
                        <option value="{{$type->businessType}}" id="per_{{$type->id}}" >{{$type->businessType}}</option>
                        @endforeach
                    
                    </select>
                </div>
                <div class="col-md-3 pm-btn">
                    <a href="#" data-toggle="modal" data-target="#addpservice" class="btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
                    <a href="#" data-toggle="modal" data-target="#listpservice" class="btn btn-primary">
                        <i class="fa fa-minus"></i>
                    </a>      
                </div>
            </div>
        </div>
        <div class="col-xs-1 purchase_estimate_date-asteriskbusiness_type error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
    </div>
    
    <ul class="d-flex justify-between">
        <li><a class="prev_btn btnPrevious2" ><< Previous</a></li>
        <li><a class="btn_new_cancel" style="margin-bottom:0px;" href="{{url('employee/empresidentialLendor?tab=tab3primary')}}">Cancel</a></li>
        <li><a class="next_btn btnNext btnNext3" style="display:none;">Next >></a></li>
    </ul>

    <!-- <div><a class="btn_new_cancel" style="margin-left:830px;margin-top:56px;margin-bottom:-80px;" href="{{url('Ganesh-Admin/residentialLendor?tab=tab3primary')}}">Cancel</a> </div>

    <div style="margin: 5%"></div>

    <a class="btn btn-primary btnNext btnNext3" style="display:none;">Next >></a>
    <a class="btn btn-primary btnPrevious2" ><< Previous</a> -->
</div>

<div class="tab-pane  " id="tab4">

  <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="input_fields_wrap">
                <input name="noteid[]" value="" type="hidden"
                placeholder="Last Name" id="noteid"
                class="form-control">
                <input name="type" value="Other" type="hidden"
                class="form-control">
                <div class="form-group">
                    <label class="control-label col-lg-4 col-md-3 col-xs-12">Industry Detail:</label>
                    <div class="col-lg-5 col-md-7">
                        <div class="row">
                            <div class="col-md-10 col-xs-10">
                                <input name="notes[]" value="" type="text"
                                placeholder="Create Note" id="notes"
                                class="form-control">
                            </div>  
                            <div class="col-md-2 col-xs-2">
                                <button class="btn btn-success pm-btn" type="button"
                                onclick="education_fields();"><i
                                class="fa fa-plus"
                                aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="education_fields"></div>
            
          </div>
            <div class="card-footer">
                <div class="button-box">
                    <ul style="margin-bottom: 15px;">
                        <li>
                            <input class="btn_new_save btn" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">
                        </li>
                        <li>
                            <a class="btn_new_cancel" href="{{url('employee/eempresidentialLendor?tab=tab3primary')}}" style="margin: 0;padding:0;">Cancel</a> 
                        </li>
                    </ul>
                </div>

            </div>
<a class="btn btn-primary btnPrevious btnPrevious" ><< Previous</a>
</div>




</div> 

</div>



<!--Client Requirement tab End  -->

</div>

</div>

</div>

</form>
<div class="modal fade" id="addpservice" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment">
            <div class="modal-dialog" role="document" style="">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="businessofType">Type of Business </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="" method="post" id="business_pajax" >

                        {{ csrf_field() }}
                        <div class="modal-body" style="width:100%;">
                        <div class="">
                            <input type="text" id="businesspType" name="businesspType" class="form-control"
                                placeholder="Type of Business"  style="margin-left: 2px;">
                        </div>
                    </div>
                    <div class="modal-footer"style="border: none;padding-top: 0;">
                        <div class="btn-box">
                            <ul>
                                <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="margin-right: 20px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-bottom: 0;"></li>
                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button> </li>
                            </ul>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
         @php
         $typeofBusiness =  DB::table('typeofbusiness')->where('type','Employee')->get();
         @endphp
         <div class="modal fade" id="listpservice" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document">
               <div class="modal-content">
                  <div class="modal-header">
                     <h4
                     class="modal-title" id="exampleModalLabel" style="display: inline">List of Product</h4>
                     <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  <div class="modal-body" style="width:100%;">
                     <ul class="curency"  id="serv1111p" style="margin: 0;padding: 0;">
                        @foreach($typeofBusiness as $typeofBusiness)
                        
                        <li id="perp_{{$typeofBusiness->id}}">
                            
                            <span>{{$typeofBusiness->businessType}}</span>
                             
                            <div style="display:flex;">
                                <a href="#" data-toggle="modal" data-target="#basicExampleModal2_pupdate" class="basicExampleModal2_pupdate" data-id='{{$typeofBusiness->id}}' data-periodname='{{$typeofBusiness->businessType}}'>
                                    <span>
                                        <i class="fa fa-edit button_white_color" style=" "></i>
                                    </span>
                                </a>
                                <a  class="delete223" data-id="{{$typeofBusiness->id}}">
                                    <span>
                                        <i class="fa fa-trash button_white_colors" style=""></i>
                                    </span>
                                </a>
                              
                            </div>
                            
                        </li>

                        @endforeach
                     </ul>
                  </div>
                  <div class="modal-footer" style="border: none;padding-top: 0;">
                    <div class="btn-box">
                        <ul>
                            <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom: 0;">Cancel</button></li>
                        </ul>
                    </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal fade" id="basicExampleModal2_pupdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Type of Business</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_type_pbusiness">
            {{csrf_field()}}
            <div class="modal-body" style="width:100%;">
               <input type="hidden" id="update_type_pbusinessid" name="update_type_pbusinessid"  class="form-control" value="" />
               <input type="text" id="update_pbusinesstype" name="update_pbusinesstype"  class="form-control" value="" />
            </div>
            <div class="modal-footer"style="border: none; padding-top: 0;">
                <div class="btn-box">
                    <ul>
                        <li><button type="button" id="" class="btn_new_save btn-primary1  addopt2_pupdate"style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
                    </ul>
                </div>
               
               
            </div>
         </form>
      </div>
   </div>
</div>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/css/select2.min.css" rel="stylesheet" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6/js/select2.min.js"></script>







                        </div>



                    </div>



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
                        <div class="modal-body" style="display: flex; width:100%;">
                        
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
                <div class="modal-body" style="width:100%;">
                    <ul class="curency"  id="servs1111" style="padding: 0;">
                    @foreach($Titles as $Title)
                    
                    <li id="pert_{{$Title->id}}" style="display: flex;justify-content: space-between;align-items: center;">
                    {{ ucwords(strtoupper($Title->title)) }}
                        <div class="per_right">
                            
                        
                        <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123" class="basicExampleModal2_update123" data-id='{{$Title->id}}' data-periodname='{{$Title->title}}'>
                            <span><i class="fa fa-edit button_white_color" style="font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                        </a>
                        <a  class="deletetitle2" data-id="{{$Title->id}} =" style="margin-right: 5px;">
                            <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                        </a>
                        </div>    
                        
                    </li>

                    @endforeach
                    </ul>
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
                    <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="button-box">
                        <ul style="display: flex;list-style: none;justify-content: center;gap: 15px;padding: 0;">
                            <li>
                                <button type="button" id="" class="addopt2_update btn_new_save" style="margin: 0;">Save</button>
                            </li>
                            <li>
                                <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin: 0;">Cancel</button>
                            </li>
                        </ul>
                        </div>
                    </div>
                    </div>
                </form>
            </div>
        </div>
        </div>

        <div class="modal fade" id="otherbusinessModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

   <div class="modal-dialog" role="document">

      <div class="modal-content">

         <div class="modal-header">

            <h5 class="modal-title" id="exampleModalLabel">Other Business</h5>

            <button type="button" class="close" data-dismiss="modal" aria-label="Close">

            <span aria-hidden="true">&times;</span>

            </button>

         </div>

         <form action="" method="post" id="ajax4">

            {{csrf_field()}}

            <div class="modal-body">

               <input type="text" id="newopt4" name="newopt"  class="form-control" placeholder="Add Other Business"/>

            </div>

            <div class="modal-footer">

               <button type="button" id="addopt4" class="btn btn-primary">Save</button>

               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

            </div>

         </form>

      </div>

   </div>

</div>



<div class="modal fade" id="otherbusinessModal4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

   <div class="modal-dialog" role="document">

      <div class="modal-content">

         <div class="modal-header" style="background:#038ee0;">

            <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Other Business<button type="button" class="close" data-dismiss="modal" aria-label="Close">

               <span aria-hidden="true">&times;</span>

               </button>

            </h4>

         </div>

         <div class="modal-body" style="background:#ffff99;padding:0px !important;">

            <div class="curency curency_ref" id="div">

               @foreach($businesstypes as $cur)

               <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;background:#ffff99;">

                  <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">

                    <?php $businesstype_count= DB::table('employees')->where('categorys','=',$cur->businesstype)->count();?>

                    <?php if($businesstype_count==0){

                      $delete4="delete4";

                    }else{

                      $delete4="not_delete";

                    }?>

                     <a class="<?=$delete4?>" style="color:#000;" id="{{$cur->id}}">{{$cur->businesstype}} 

                     <span class="pull-right"><i class="fa fa-trash btn " style="padding:6px!important;padding-top: 6% !important;"></i></span></a>

                  </div>

               </div>

               @endforeach  

            </div>

         </div>

         <div class="modal-footer" style="text-align:center;">

            <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary" data-dismiss="modal">Close</button>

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

               <button type="button" id="addopt3" class="btn btn-primary">Save</button>

               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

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

               <button type="button" id="addopti" class="btn btn-primary">Save</button>

               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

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

               <button type="button" id="addoptp" class="btn btn-primary">Save</button>

               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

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

               <button type="button" id="addoptposition" class="btn btn-primary">Save</button>

               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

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

               <button type="button" id="addoptutility" class="btn btn-primary">Save</button>

               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

            </div>

         </form>

      </div>

   </div>

</div>



<div class="modal fade" id="basicExampleModal_utility" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

   <div class="modal-dialog" role="document">

      <div class="modal-content">

         <div class="modal-header" style="background:#038ee0;">

            <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">Utilities<button type="button" class="close" data-dismiss="modal" aria-label="Close">

               <span aria-hidden="true">&times;</span>

               </button>

            </h4>

         </div>

         <div class="modal-body" style="background:#ffff99;padding:0px !important;">

            <div class="curency curency_ref" id="div">

               @foreach($utilities as $cur)

               <div id="cur_{{$cur->id}}" class="col-md-12" style="border:1px solid;background:#ffff99;">

                  <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">

                     <a class="delete2" style="color:#000;" id="{{$cur->id}}">{{$cur->utilitiesname}}

                     <span class="pull-right"><i class="fa fa-trash btn btn-danger" style="padding:6px!important;"></i></span></a>

                  </div>

               </div>

               @endforeach  

            </div>

         </div>

         <div class="modal-footer" style="text-align:center;">

            <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary" data-dismiss="modal">Close</button>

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

                     <span class="pull-right"><i class="fa fa-trash btn btn-danger" style="padding:6px!important;"></i></span></a>

                  </div>

               </div>

               @endforeach  

            </div>

         </div>

         <div class="modal-footer" style="text-align:center;">

            <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary" data-dismiss="modal">Close</button>

         </div>

      </div>

   </div>

</div>



    </section>
<div class="modal fade" id="addservice" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document" style="">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="businessofType">Type of Industry </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="" method="post" id="business_ajax" >

                        {{ csrf_field() }}
                        <div class="modal-body" style="width:100%;">
                        <div class="col-md-12">
                            <input type="text" id="businessType" name="businessType" class="form-control"
                                placeholder="Type of Industry"  style="margin-left: 2px;">
                        </div>
                        </br></br> <br>
                        <div class="form-group row mb-m">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="margin-right: 20px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-bottom: 0;"></li>
                                    <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button> </li>
                                </ul>
                            </div>
                        </div>
                     </div>
                    </form>
                </div>
            </div>
        </div>
         @php
         $typeofBusiness =  DB::table('industry_type')->get();
         @endphp
         <div class="modal fade" id="listservice" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document">
               <div class="modal-content">
                  <div class="modal-header">
                     <h4
                     class="modal-title" id="exampleModalLabel" style="display: inline">List of Industry</h4>
                     <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  <div class="modal-body" style="width:100%;">
                     <ul class="curency"  id="serv1111" style="margin: 0;padding: 0;">
                        @foreach($typeofBusiness as $typeofBusiness)
                        <li id="per_{{$typeofBusiness->id}}" style="display: flex;justify-content: space-between;align-items: center;">
                        <span>{{$typeofBusiness->typeofindustry}}</span>
                            <div class="per_right">
                                
                            
                            <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update" class="basicExampleModal2_update" data-id='{{$typeofBusiness->id}}' data-periodname='{{$typeofBusiness->typeofindustry}}'>
                                <span><i class="fa fa-edit button_white_color" style="font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                            </a>
                            <a class="delete22" data-id="{{ $typeofBusiness->id }}" style="margin-right: 5px;">
                                <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                            </a>
                            </div>    
                            
                        </li>
                        <!-- <li id="per_{{$typeofBusiness->id}}">
                            
                            <span>{{$typeofBusiness->typeofindustry}}</span> -->
                             
                            
                            <!-- <a  class="delete22" data-id="{{$typeofBusiness->id}}">
                                <span>
                                    <i class="fa fa-trash button_white_color" style="border: 0px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;float: right;"></i>
                                </span>
                            </a> -->
                            <!-- <a class="delete22" data-id="{{ $typeofBusiness->id }}">
                                <span>
                                    <i class="fa fa-trash button_white_color" 
                                    style=""></i>
                                </span>
                            </a>
                          
                            <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update" class="basicExampleModal2_update" data-id='{{$typeofBusiness->id}}' data-periodname='{{$typeofBusiness->typeofindustry}}'>
                                <span>
                                    <i class="fa fa-edit button_white_color" style=""></i>
                                </span>
                            </a> &nbsp;&nbsp;&nbsp; -->
                        <!-- </li> -->

                        @endforeach
                     </ul>
                  </div>
                  <!-- <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div> -->
               </div>
            </div>
         </div>
         <div class="modal fade" id="basicExampleModal2_update" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Type of Industry</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_type_business">
            {{csrf_field()}}
            <div class="modal-body" style="width:100%;">
               <input type="hidden" id="update_type_businessid" name="update_type_businessid"  class="form-control" value="" />
               <input type="text" id="update_businesstype" name="update_businesstype"  class="form-control" value="" />
            </div>
            <div class="modal-footer">
                <div class="btn-box">
                    <ul>
                        <li><button type="button" id="" class="btn_new_save btn-primary1 addopt2_update"style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Close</button></li>
                    </ul>
                </div>
               
               
            </div>
         </form>
      </div>
   </div>
</div>
<script>

  $(".selectpicker").select2({

  })

</script>



<script type="text/javascript">

    $("#contactnumber").mask("(999) 999-9999");

    $("#support_contactnumber").mask("(999) 999-9999");

    $("#csr_contactnumber").mask("(999) 999-9999");

    $("#contact_telno1").mask("(999) 999-9999");

    $("#contact_telno2").mask("(999) 999-9999");



    $("#zip").mask("99999");

    $(".routingnumber").mask("999999999");



    // Initialize jQuery Validate before handling the wizard Next buttons.
    $(document).ready(function () {
        var $form = $('#bankingsetup_form');

        if (!$form.data('validator')) {
            $form.validate({
                // Hidden fields in other tabs should not block the current step.
                ignore: ':hidden'
            });
        }

        function validateActiveTab(button) {
            var validator = $form.data('validator');
            var $tab = $(button).closest('.tab-pane');

            if (!validator || !$tab.length) {
                console.error('Wizard validation setup failed: validator or current tab not found.');
                return false;
            }

            var valid = true;
            $tab.find(':input').filter(':enabled').each(function () {
                // Validate visible controls only; other tabs are hidden.
                if ($(this).is(':visible') && !validator.element(this)) {
                    valid = false;
                }
            });

            return valid;
        }

        $('.btnNext1').off('click.wizardNext').on('click.wizardNext', function (e) {
            e.preventDefault();
            if (validateActiveTab(this)) {
                $('#mytabs a[href="#tab2"]').tab('show');
                $('.resactab1, .resactab').removeClass('pointerevnent_none');
                $('.resactab1').addClass('selected-bg');
            }
        });

        $('.btnNext2').off('click.wizardNext').on('click.wizardNext', function (e) {
            e.preventDefault();
            if (validateActiveTab(this)) {
                $('#mytabs a[href="#tab3"]').tab('show');
                $('.resactab1, .resactab2').removeClass('pointerevnent_none').addClass('selected-bg');
            }
        });

        $('.btnNext3').off('click.wizardNext').on('click.wizardNext', function (e) {
            e.preventDefault();
            if (validateActiveTab(this)) {
                $('#mytabs a[href="#tab4"]').tab('show');
                $('.resactab1, .resactab2, .resactab3').removeClass('pointerevnent_none').addClass('selected-bg');
            }
        });

        // Support the Previous buttons used in this file: btnPrevious1/2 and btnPrevious.
        $('.btnPrevious, .btnPrevious1, .btnPrevious2').off('click.wizardPrevious').on('click.wizardPrevious', function (e) {
            e.preventDefault();
            var $active = $('#mytabs > li.active');
            if ($active.length) {
                $active.prev('li').find('a').tab('show');
            }
        });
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


});



  $('document').ready(function () {

      $('#entity').on('change', function () {

          var bankname=$('#entity').val();

          if (this.value != '') {

            $(".btnNext1").css({"display": "block"});

        } else {

            $(".btnNext1").css({"display": "none"});

        }

    });

  });







</script>

<script type="text/javascript">

  $('.js-example-tags').select2({

    tags: true,

    tokenSeparators: [",", " "]

});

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





        if(id == 233){

            $("#contactnumber").mask("(999) 999-9999");

            $("#support_contactnumber").mask("(999) 999-9999");

            $("#csr_contactnumber").mask("(999) 999-9999");

            $("#zip").mask("99999");

        }else if(id== 101){

          $("#contactnumber").mask("9999999999");

          $("#support_contactnumber").mask("9999999999");

          $("#csr_contactnumber").mask("9999999999");

          $("#zip").mask("999999");

      }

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

   $('.js-example-tags').select2({

       tags: true,

       tokenSeparators: [",", " "]

   });

   

   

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

</script>



<script>

   $(document).ready(function(){

    $('.how_bank').show();

   $(document).on('change','.entitys', function()

   {

       //serviceprovide,otherbusiness

       var thiss=$(this).val();



       if(thiss =='Business')

       {

         $('.categoryshow').hide();

         $('.businessshow').show();

         $('.showinsurance').hide();

         $('.showutility').hide();

         $('.categorys2').attr('required',false);

         $('#business_catagory_name').attr('required',true);

       }

       else if(thiss =='Other Business')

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

 $('#telephoneNo1Type').on('change', function() {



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

     $('#contact_ext1').val('');

    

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


              state_1= $('#bankstate').val();

              $('#contact_state').val(state_1);

              $('#contact_state').css("pointer-events", "none");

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

             $('#contact_state').css("pointer-events", "");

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
   $('#contact_fax').removeAttr("readonly");

   }

   }

   function emailbl12(f) {

     if(f.emailbli2.checked == true) 

     {

      var email_1 = $('#email').val();

      $('#contact_email').val(email_1);

    }

    else

    {

     $('#contact_email').val('');

   }

 }



   function FillBilling123(f) {

   if(f.billingtoo123.checked == true) {

         contact_telephoneNo1Type = $('#telephoneNo1Type').val();
         

      

       contact_telno1=  $('#motelephoneile').val();

       $('#contact_telno1').val(contact_telno1);
       $('#contact_telno1').attr('readonly', 'readonly');

       contact_telephoneNo1Type = $('#telephoneNo1Type').val();

       $('#contact_telephoneNo1Type').val(contact_telephoneNo1Type);
       $('#contact_telephoneNo1Type').prop('disabled', true);
       $('#contact_telephoneNo1Type').attr('readonly', 'readonly');
       $('#contact_telephoneNo1Type').css('appearance', 'none');

       contact_ext1 =  $('#ext1').val();

       $('#contact_ext1').val(contact_ext1);
       $('#contact_ext1').attr('readonly', 'readonly');

       contact_telno2 =  $('#motelephoneile1').val();

       $('#contact_telno2').val(contact_telno2);
       $('#contact_telno2').attr('readonly', 'readonly');

       contact_telephoneNo2Type =  $('#telephoneNo2Type').val();

       $('#contact_telephoneNo2Type').val(contact_telephoneNo2Type);
       $('#contact_telephoneNo2Type').prop('disabled', true);
       $('#contact_telephoneNo2Type').attr('readonly', 'readonly');
       $('#contact_telephoneNo2Type').css('appearance', 'none');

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
           $('#contact_telno1').removeAttr('readonly');

           $('#contact_telephoneNo1Type').val('');
           $('#contact_telephoneNo1Type').removeAttr('readonly');
           $('#contact_telephoneNo1Type').css('appearance', '');
           $('#contact_telephoneNo1Type').prop('disabled', false);

           $('#contact_ext1').val('');
           $('#contact_ext1').removeAttr('readonly');

           $('#contact_telno2').val('');
           $('#contact_telno2').removeAttr('readonly');

           $('#contact_telephoneNo2Type').val('');
           $('#contact_telephoneNo2Type').removeAttr('readonly');
           $('#contact_telephoneNo2Type').css('appearance', '');
           $('#contact_telephoneNo2Type').prop('disabled', false);

           $('#contact_ext2').val('');
           $('#contact_ext2').removeAttr('readonly');

   }

   }


function getValidFederalID(e) {
    //check-by-federalId
    const _token = $('#bankingsetup_form input[name="_token"]').val();
    $.ajax({
            url: "{{ route('empcheck-by-federalId') }}",
            method: "POST",
            data: { federal_id: e.value, _token },
            success: function (data) {
                if(data == '1'){
                    $('#federal_id_error_div').append('<b class="text-danger">Federal ID already available.</b>')
                    $('#bankingsetup_form input[type="submit"]').prop('disabled', true);
                }else{
                    $('#federal_id_error_div').html('')
                    $('#bankingsetup_form input[type="submit"]').prop('disabled', false);
                }
            },
            error: (error) => {
                $('#federal_id_error_div').html('')
                $('#bankingsetup_form input[type="submit"]').prop('disabled', false);
                console.log('>ee>', error);
            }
        });
}
</script>
<script>
        $('#business_name').keyup(function(e) {
        $('.purchase_estimate_date-asteriskname').hide();
    });
         $('#federal_id').keyup(function(e) {
        $('.purchase_estimate_date-asteriskfederal').hide();
    });
         $('#bank_countryId').change(function(e) {
        $('.purchase_estimate_date-asteriskcountry').hide();
    });
           $('#motelephoneile').keyup(function(e) {
        $('.purchase_estimate_date-asterisktelephone').hide();
    });
           $('#email').keyup(function(e) {
        $('.purchase_estimate_date-asteriskemail').hide();
    });
        $('#telephoneNo1Type').change(function(e) {
        $('.purchase_estimate_date-asteriskselect').hide();
    });    

     $('document').ready(function () {
      $('#business_name').on('input', function () {
          var bankname=$('#business_name').val();
          if (this.value != '') {
            $(".btnNext1").css({"display": "block"});
        } else {
            $(".btnNext1").css({"display": "none"});
        }
    });

    $('#contact_last_name').on('input', function () {
          var bankname=$('#contact_last_name').val();
          if (this.value != '') {
            $(".btnNext2").css({"display": "block"});
        } else {
            $(".btnNext2").css({"display": "none"});
        }
    });

  });   

$(document).ready(function () {
        $('#addservice').on('hidden.bs.modal', function (e) {
            console.log('Modal hidden event triggered');
        });
        
        $('#business_ajax').submit(function (e) {
            e.preventDefault(); // Prevent the form from submitting normally
            
            var businessType = $('#businessType').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('empindustry.add') }}',
                data: $(this).serialize(),
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Successfully added!');
                        
                        // Append the new option to the select box
                        $('#typeofindustry').append('<option value=' + businessType + '>' + businessType + '</option>');
                        
                        // Optionally, you can clear the input field
                        $('#businessType').val('');

                        $('#addservice').modal('hide');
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
        $('.addopt2_update').click(function () {
       
            var businesstypeId = $('#update_type_businessid').val();
            var updatedBusinesstype = $('#update_businesstype').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('empindustry-update') }}',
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
    $(document).on('click', '.delete22', function (e) {
        e.preventDefault();

        var BusinesstypeId = $(this).data('id');

        if (confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('empindustry.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'BusinesstypeId': BusinesstypeId
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert(data.message); // Show success message
                        $('#per_' + BusinesstypeId).remove(); // Remove the row or element
                        $("#serv1111").load(" #serv1111 > *"); // Reload the container (if necessary)
                    } else {
                        alert(data.message || 'Error deleting record');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX request failed:', error);
                    alert('An error occurred while trying to delete the record');
                }
            });
        }
    });
});


    function faxbli233(f) {
            if (f.faxbli3.checked == true) {
                f.contact_address.value = f.address.value;
                $('#contact_address').attr('readonly', 'readonly');
                f.contact_address1.value = f.address1.value;
                $('#contact_address1').attr('readonly', 'readonly');
                f.contact_city.value = f.city.value;
                $('#contact_city').attr('readonly', 'readonly');
                f.contact_state.value = f.stateId.value;
                $('#contact_state').css('appearance', 'none');
                $('#contact_state').prop('disabled', true);
                $('#contact_state').attr('readonly', 'readonly');
                f.contact_zip.value = f.zip.value;
                $('#contact_zip').attr('readonly', 'readonly');
            } else {
                f.contact_address1.value = '';
                $('#contact_address1').removeAttr('readonly');
                f.contact_address.value = '';
                $('#contact_address').removeAttr('readonly');
                f.contact_city.value = '';
                $('#contact_city').removeAttr('readonly');
                f.contact_state.value = '';
                $('#contact_state').removeAttr("readonly");
                $('#contact_state').val('');
                $('#contact_state').css('appearance', '');
                $('#contact_state').prop('disabled', false);
                f.contact_zip.value = '';
                $('#contact_zip').removeAttr('readonly');
            }
        }
         function faxbli233_g(f) {
                if (f.faxbli3_g.checked == true) {
                    document.getElementById('ext2_1').readOnly = true;
                    document.getElementById('ext2_2').readOnly = true;
                    
                    f.etelephone152.value = f.business_no.value;
                    $('#etelephone152').attr('readonly', 'readonly');
                    $('#etelephone152').removeAttr('maxLength');
                    f.mobiletype_1.value = f.telephoneNo1Type.value;
                    $('#mobiletype_1').attr('readonly', 'readonly');
                    f.eext1.value = f.businessext.value;
                    $('#eext1').attr('readonly', 'readonly');
                    f.mobile_2.value = f.motelephoneile1.value;
                    $('#mobile_2').attr('readonly', 'readonly');
                    f.mobiletype_2.value = f.telephoneNo2Type.value;
                    $('#mobiletype_2').attr('readonly', 'readonly');
                    f.ext2_2.value = f.ext2.value;
                    $('#ext2_2').attr('readonly', 'readonly');
                } else {
                    f.etelephone152.value = '';
                    $('#etelephone152').removeAttr('readonly');
                    $('#etelephone152').removeAttr('maxLength');
                    f.mobiletype_1.value = '';
                    $('#mobiletype_1').removeAttr('readonly');
                    f.eext1.value = '';
                    $('#eext1').removeAttr('readonly');
                    f.mobile_2.value = '';
                    $('#mobile_2').removeAttr('readonly');
                    f.mobiletype_2.value = '';
                    $('#mobiletype_2').removeAttr('readonly');
                    f.ext2_2.value = '';
                    $('#ext2_2').removeAttr('readonly');
                }
            }
            function emailbl12(f) { 
                if (f.emailbli2.checked == true) {
                    $('#contact_email').val(f.email.value);
                    $('#contact_email').attr('readonly', 'readonly');
                } else {
                    $('#contact_email').val('');
                    $('#contact_email').removeAttr('readonly');
                }
            }

            function FillBilling(f) {
             if(f.billingtoo.checked == true) {

                 var business_fax = $('#business_fax').val();
                 $('#contact_fax').val(business_fax);
                 $('#contact_fax').attr('readonly', 'readonly');
             }
             else
             {
                 $('#contact_fax').val('');
                 $('#contact_fax').removeAttr("readonly");
             }
         }

 $('.btnPrevious1').click(function(){
    $('#mytabs a[href="#tab1"]').tab('show');
    $(".resactab1").removeClass("selected-bg");
    $(".resactab2").removeClass("selected-bg");
    $(".resactab3").removeClass("selected-bg");

});

 $('.btnPrevious2').click(function(){
    $('#mytabs a[href="#tab2"]').tab('show');
    $(".resactab1").removeClass("selected-bg");
    $(".resactab2").removeClass("selected-bg");

});

     $('.btnPrevious').click(function(){
      $('.nav-pills > .active').prev('li').find('a').trigger('click');
  });

  $(document).ready(function () {
        $('#addpservice').on('hidden.bs.modal', function (e) {
            console.log('Modal hidden event triggered');
        });
        
        $('#business_pajax').submit(function (e) {
            e.preventDefault(); // Prevent the form from submitting normally
            
            var businessType = $('#businesspType').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('employee.add') }}',
                data: $(this).serialize(),
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Successfully added!');
                        
                        // Append the new option to the select box
                        $('#business_type').append('<option value=' + businessType + '>' + businessType + '</option>');
                        
                        // Optionally, you can clear the input field
                        $('#businesspType').val('');

                        $('#addpservice').modal('hide');
                        $("#serv1111p").load(" #serv1111p > *");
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
        $('.addopt2_pupdate').click(function () {
       
            var businesstypeId = $('#update_type_pbusinessid').val();
            var updatedBusinesstype = $('#update_pbusinesstype').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('employee-update') }}',
                data: {
                    '_token': $('input[name=_token]').val(),
                    'businesstypeId': businesstypeId,
                    'updatedBusinesstype': updatedBusinesstype
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Type Of Business updated successfully!');
                         $("#serv1111p").load(" #serv1111p > *");
                          $('#perp_' + businesstypeId).text(businesstypeId);

                         $('#basicExampleModal2_pupdate').modal('hide');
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


$(document).on('click','.basicExampleModal2_pupdate' , function() {
     var id = $(this).attr('data-id');
     var period = $(this).attr('data-periodname');
     $('#update_type_pbusinessid').val(id);
     $('#update_pbusinesstype').val(period);
  });

  $(document).ready(function () {
        $(document).on('click', '.delete223', function (e) {
            e.preventDefault();
            var BusinesstypeId = $(this).data('id');
            
            if(confirm("Are you sure you want to delete this record?")) {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('employee.delete') }}',
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'BusinesstypeId': BusinesstypeId
                    },
                    success: function (data) {
                        if (data.status === 'success') {
                            alert('Record deleted successfully!!');
                            $('#perp_' + BusinesstypeId).remove(); // Remove the list item from the DOM
                            $("#serv1111p").load(" #serv1111p > *");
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
    

   $("#business_type").select2({
  });

  var highestNote = 0;

    function education_fields() {
        var objTo = document.getElementById('education_fields');
        
        var divtest = document.createElement("div");
        highestNote++;
        divtest.setAttribute("class", "form-group removeclass" + highestNote);
        divtest.innerHTML = '<label class="control-label col-lg-4 col-md-3 col-xs-12">Industry Detail :</label><div class="col-lg-5 col-md-7"><div class="row"><div class="col-md-10 col-xs-10"><input name="notes[]" value="" type="text" id="notes" placeholder="Create Note" class=" form-control" /></div>  <div class="col-md-2 col-xs-2"> <button class="btn btn-danger pm-btn btn-1" type="button" onclick="remove_education_fields(' + highestNote + ');"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';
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
                    
                    // Append the new option to the select box
                    $('#contact_title').append('<option value="' + titleadd + '" id="pert_' + data.id + '">' + titleadd + '</option>');
                    
                    // Optionally, you can clear the input field
                    $('#title').val('');

                    $('#addtitle').modal('hide');
                    $("#servs1111").load(" #servs1111 > *");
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
        var Id = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('ftitle.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': Id
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#pert_' + Id).remove(); // Remove the list item from the DOM
                        $("#servs1111").load(" #servs1111 > *");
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

function checkasterisk(value) {
            if (value == "contact_nametype" || value == "contact_first_name" || value == "contact_last_name") {
                var contact_nametype = $('#contact_nametype').val();
                var contact_first_name = $('#contact_first_name').val();
                var contact_last_name = $('#contact_last_name').val();
                if (contact_nametype.length > 0 && contact_first_name.length > 0 && contact_last_name.length > 0) {
                    $('.businessasterisk').hide();
                } else {
                    $('.businessasterisk').show();
                }
            }
           
        }
				$(document).ready(function() {
            $('#contact_nametype').on('change', function() {
                checkasterisk('contact_nametype');
            });

            $('#contact_first_name').on('input', function() {
                checkasterisk('contact_first_name');
            });
             $('#contact_last_name').on('input', function() {
                checkasterisk('contact_last_name');
            });
            $('#business_type').change(function(e) {
        $('.purchase_estimate_date-asteriskbusiness_type').hide();
        $('.btnNext3').show();
    }); 
        });


        </script>
    @endsection()