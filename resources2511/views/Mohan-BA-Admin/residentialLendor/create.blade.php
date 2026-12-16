@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
    .pm-btn {
    display: flex;
    padding-left: 0;
    justify-content: end;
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
    .modal-dialog {
	max-width: 600px;
}
    .p-0{
    padding: 0;
}
.form-tab-title, .Branch {
	padding:4px 0px !important;
	width: 68% !important;
	margin-left: 16% !important;
	margin-right: 20% !important;
}
    .btn-1{
            padding: 5px 9px;
        }
input[type="file"] {
	opacity: 1 !important;
	position: unset;
	text-align: left !important;
}
ul.curency li {
    border: 1px solid;
    padding: 5px 10px;
    margin-bottom: 7px;
    list-style: none;
}
#listservice ul.curency li{
	display: flex;
	justify-content: space-between;
	align-items: center;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
	color: #484747;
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
ul#letype1 li a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-height: 27px;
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

ul.d-flex.justify-between {
	display: flex;
	justify-content: space-between;
	padding: 0;
	margin: 0;
	list-style: none;
	align-items: center;
}
.modal-dialog {
	width: 600px;
	margin: 30px auto;
}
@media (max-width: 1200px) {
    .error {width: 100% !important;max-width: 20px;display: flex;}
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
    .col-xs-3 {
        width: 100%;
        margin-bottom: 5px;
    }
    .col-xs-4 {
        width: 100%;
        margin-bottom: 5px;
    }
    .col-md-1 {
        width: 100% !important;
        margin-bottom: 5px;
    }
    .p-0{
        padding:0 15px;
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
.form-tab-title, .Branch {
	padding: auto;
	width: 68% !important;
	margin-left: 16% !important;
	margin-right: 20% !important;
}

 .btnNext,.btnPrevious,.btnPrevious1,.btnPrevious2{background: linear-gradient(to top, #ffcc99 0%, #ff6600 100%) !important;  width: 125px !important;  border: 1px solid #ddd !important;  border-radius: 15px;  color: #000 !important; }
 .select2-container--default .select2-selection--multiple {height: auto;}
 .select2-container--default .select2-selection--multiple .select2-selection__choice{font-size: 14px;}
 .breadcrumb li a:hover {border-radius: 0 !important;}


@media (max-width: 1400px) and (min-width: 1200px) {
    .form-group > .col-lg-5 {
        width: 55%;
    }
}
 @media (max-width: 1199px) {
    .breadcrumb > li {width: calc(50% - 3px) !important;margin-left: 1px !important;margin-right: 1px !important;}
    /* .breadcrumb > li {width: calc(50% - 2px) !important;} */
    .breadcrumb li a::before,.breadcrumb li a::after,.breadcrumb li.selected-bg a::after,.breadcrumb li.selected-bg a::before{display: none;}
    .breadcrumb > li >  a{height: auto !important; width: 100%;}
 }
 @media (max-width: 991px) {
    #tab4 label.col-md-3.col-xs-12 {text-align: left;}
    .minusPlus {margin: 15px 0;}
    .error {padding-left: 15px !important;}
 }

 @media (max-width: 666px) {
  .content-header.page-title h2 {
    text-align: center;
  }
}

 @media (max-width:550px) {
    .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9{width: 100%;    }
    .breadcrumb > li {width: calc(100% - 2px) !important;}
    .name-box > .fsc-element-margin .col-xs-1 {padding-left: 15px !important;padding-right: 15px !important;}
    .col-md-1.col-xs-2:has(.pm-btn) {margin-top: 5px;}

 }


</style>

<script src="https://rawgit.com/RobinHerbots/Inputmask/4.x/dist/jquery.inputmask.bundle.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>

<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>

<script type="text/javascript"

src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>

<div class="content-wrapper" style="margin: 0;">


    <section class="content-header">
   <div class="row">
        <div class="pull-left" style="padding-left:15px;">
            <a href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-7 text-right">
         <h3 style="margin:0;">Add Other Contact Information</h3>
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
    body{
        font-size: 13px !important;
    }
    
    .form-control, .form-control-insu{
        border: 1px solid #2fa6f2 !important;
    }
    .pointerevnent_none{
        pointer-events: none;
    }
</style>

<style>
    .select2-container--default .select2-selection--single .select2-selection__rendered{
        font-size:16px !important;
        padding:0;
        color:#000;
    }
    .p-l-10{ padding-left:10px;}
    .select2-container--default .select2-selection--single .select2-selection__arrow b{ border-color:#000 transparent transparent transparent; }
    .select2-container--default .select2-selection--single .select2-selection__arrow{ top:6px; right:4px; }
    .select2-container {
        box-sizing: border-box;
        display: inline-block;
        margin: 0;
        position: relative;
        vertical-align: middle;
        width: 100% !important;
        }.select2-container--default .select2-selection--single {
            background-color: #fff;
            /* border: 1px solid #aaa; */
            border-radius: 4px;
            border: 2px solid #2fa6f2;
            height:40px;
            padding:8px;
        }
        .Branch h4 {
        margin: 0;
    }
    </style>
<form method="post" id="bankingsetup_form" action="{{route('residentialLendor.store')}}"
class="form-horizontal" name="clientname" enctype="multipart/form-data">
{{csrf_field()}}
<div id="smartwizard" class="smartwizard21">
   <ul class="breadcrumb nav nav-pills"style="margin-bottom:0px !important;" id="mytabs">
      <li class="active resactab pointerevnent_none"><a href="#tab1" data-toggle="tab"> Step 1 -- Basic Info</a></li>
      <li class="resactab1 pointerevnent_none"><a href="#tab2" data-toggle="tab">Step: 2 --- Contacts</a></li>
      <li class="resactab2 pointerevnent_none"><a href="#tab3" data-toggle="tab">  <span class="servicenameget">Step: 3 --- Product / Service</span></a></li>
      <li class="resactab3 pointerevnent_none"><a href="#tab4" data-toggle="tab">Step: 4 --- Notes</a></li>
  </ul>

  <div class="panel-body">
   <div class="tab-content">
      <div class="tab-pane active " id="tab1">
          <div class="Branch" style=" margin-left: 5%;width: 85%;">
            <h4>Basic Information</h4>
        </div>
        <br/>
            <div class="form-group">
                <label class="control-label col-lg-4 col-md-3">Type : </label>
                <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
                    <div class="row">
                        <div class="col-md-10">
                            <select name="lendor_type" id="lendor_type" required="" class="form-control fsc-input ">
                                <option value=''>---Select---</option>
                                @foreach($lender_master as $lender_master1)
                                <option value="{{$lender_master1->id}}">{{$lender_master1->lendertype}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-2 pm-btn minusPlus" style="padding-left: 0px;display: flex;"><a href="#" data-toggle="modal" data-target="#basicExampleModal2" class="btn btn-primary"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;<a href="#" data-toggle="modal" data-target="#basicExampleModal5" class="btn btn-primary"><i class="fa fa-minus"></i></a></div>
                    </div>
                </div>
                <div class="col-lg-1 col-xs-1 purchase_estimate_date-asterisk1name error" style="padding: 0px;padding-left: 11px !important;"> <i class="fa fa-asterisk "></i> </div>
            </div>
            <div class="form-group {{ $errors->has('cname') ? ' has-error' : '' }}">
                <label class="control-label col-lg-4 col-md-3">Company Name : </label>
                <div class="col-lg-5 col-md-7">
                    <div class="row">
                        <div class="col-md-12">
                            <input name="cname" type="text" id="cname" class="form-control p-l-10" />                                                            
                                @if ($errors->has('cname'))
                                <span class="help-block">
                                <strong>{{ $errors->first('cname') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-1 purchase_estimate_date-asterisk2name error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
            </div>
            <div class="form-group {{ $errors->has('name') ? ' has-error' : '' }}">
                <label class="control-label col-lg-4 col-md-3"><span class="changelendername"></span>Person Name : </label>
                <div class="col-lg-5 col-md-7">
                    <div class="row">
                        <div class="col-md-6 col-xs-6">
                            <input name="name" type="text" id="name" class="form-control p-l-10" placeholder="First Name"/>                                                            
                            @if ($errors->has('name'))
                            <span class="help-block">
                                <strong>{{ $errors->first('name') }}</strong>
                            </span>
                            @endif
                        </div>
                        <div class="col-md-6 col-xs-6">
                            <input name="lname" type="text" id="lname" class="form-control p-l-10" placeholder="Last Name"/>                                                            
                            @if ($errors->has('lname'))
                            <span class="help-block">
                                <strong>{{ $errors->first('lname') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-1 purchase_estimate_date-asterisk5name error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
            </div>

            <div class="form-group {{ $errors->has('bankaddress') ? ' has-error' : '' }}">
                <label class="control-label col-lg-4 col-md-3"> Country : </label>
                <div class="col-lg-5 col-md-7">
                    <div class="row">
                        <div class="col-md-4">
                            <select class="form-control" name="countryId"  id="bank_countryId" required="" >
                                <option value="">Select</option>
                                @foreach($countriesmaster as $country)
                                <option value="{{$country->id}}">{{$country->iso3}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-lg-1 purchase_estimate_date-asterisk4name error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
            </div>
            <div class="form-group {{ $errors->has('address') ? 'has-error' : ''}}">
                <label class="control-label col-lg-4 col-md-3">Address 1 :</label>
                <div class="col-lg-5 col-md-7 ac">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="text" class="form-control fsc-input" placeholder="Address 1" name="address" id="address">
                        </div>
                    </div>
                </div>
                <div class="col-lg-1 purchase_estimate_date-asterisk3name error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
            </div>
            <div class="form-group {{ $errors->has('address2') ? 'has-error' : ''}}">
                <label class="control-label col-lg-4 col-md-3">Address 2 : </label>
                <div class="col-lg-5 col-md-7 ac">
                    <div class="row">
                        <div class="col-md-12">
                            <input type="text" class="form-control fsc-input" placeholder="Address 2" name="address2" id="address1">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group {{ $errors->has('zip') ? 'has-error' : ''}} {{ $errors->has('stateId') ? 'has-error' : ''}} {{ $errors->has('city') ? 'has-error' : ''}}">
                <label class="control-label col-lg-4  col-md-3">City / State / Zip : </label>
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
                            <div class="dropdown" style="margin-top: 1%;">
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
                            <input name="business_no" type="text" id="motelephoneile" class="form-control" 
                            placeholder="(999) 999-9999" required="">
                            @if ($errors->has('business_no'))
                            <span class="help-block">
                            <strong>{{ $errors->first('business_no') }}</strong>
                            </span>
                            @endif           
                        </div>
                        <div class="col-md-4 col-xs-4">
                        <select name="businesstype" id="telephoneNo1Type" class="form-control fsc-input" required="">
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
                            <input class="form-control fsc-input" id="ext1" maxlength="5" readonly name="businessext" value="" placeholder="Ext" type="text">
                        </div>
                    </div>
                </div>
                <div class="col-lg-1 purchase_estimate_date-asterisk6name error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div>                
            </div>                                   
            <div class="form-group">
                <label class="control-label col-lg-4  col-md-3">Telephone 2 # :</label>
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
                            <input type="email" class="form-control fsc-input" id="email" name='email' placeholder="Email ID" value="" required="">
                            @if ($errors->has('email'))
                            <span class="help-block">
                                <strong>{{ $errors->first('email') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-1 purchase_estimate_date-asterisk7name error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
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
<!-- <div class="card-footer">
    <div class="btn-box">
        <ul>
            <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}">Cancel</a></li>
        </ul>
    </div>
</div>

<a class="btn btn-primary btnNext btnNext1" style="display:none;">Next >></a> -->
    <ul class="d-flex justify-between">
        <li><span style="min-width: 124px;"></span></li>
        <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}" >Cancel</a></li>
        <li><a class="next_btn btnNext btnNext1" style="display:none; cursor: pointer;">Next >></a></li>
    </ul>
</div>
<div class="tab-pane " id="tab2">
  <div class="Branch">
    <h1>Contact Information</h1>
  </div>
  <div class="form-group" style="margin-bottom:0px;">
    <label class="control-label col-lg-4 col-md-3"></label>
    <div class="col-lg-5 col-md-7">
        <div class="row">
            <div class="col-md-12">
                <input type="checkbox" class="" id="billname" name="billingtooname" value="1" onclick="FillBillingname(this.form)"> <label for="billname" style="margin-left: 30px;margin-top: 3px;">Same as Main Contact</label>
            </div>
        </div>
    </div>
</div>
 <div class="form-group personal name-box">
        <label class="control-label col-lg-4 col-md-3">Name :  </label>
        <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
            <div class="row">
                <div class="col-lg-3 col-md-3 col-xs-3 fsc-form-col fsc-element-margin">
                        <select class="form-control fsc-input"
                        id="contact_nametype" name="contact_nametype"  required="">
                        <option value="">Select</option>
                        <option value="Mr.">Mr.</option>
                        <option value="Mrs.">Mrs.</option>
                        <option value="Miss.">Miss.</option>
                    </select>
                </div>
                <div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">
                    <input type="text"
                    class="form-control  fsc-input textonly"
                    id="contact_first_name" name="contact_first_name"
                    placeholder="First Name" required="">
                </div>
                <div class="col-lg-1 col-md-1 col-xs-1 fsc-element-margin p-0">
                    <input type="text"
                    class="form-control fsc-input textonly"id="contact_middle_name" maxlength="1"
                    name="contact_middle_name" placeholder="M" >
                </div>
                <div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">
                    <input type="text"class="form-control fsc-input textonly" id="contact_last_name" name="contact_last_name" placeholder="Last name" required="" >
                </div>
            </div>
        </div>
        <div class="col-lg-1 purchase_estimate_date-asterisk8name error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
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
  <div class="col-md-2" style="justify-content: end;display: flex;padding-right: 8px;">
    <a href="#" data-toggle="modal" data-target="#addtitle" class="btn btn-primary" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
    <a href="#" data-toggle="modal" data-target="#listtitle" class="btn btn-primary"><i class="fa fa-minus"></i></a>      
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
<div class="form-group {{ $errors->has('contact_city') ? 'has-error' : ''}} {{ $errors->has('contact_city') ? 'has-error' : ''}}{{ $errors->has('contact_city') ? 'has-error' : ''}}">
  <label class="control-label col-lg-4 col-md-3">City / State / Zip :
    <span class="star-required"></span></label>
    <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
       <div class="row">
        <div class="col-lg-4 col-md-4 col-xs-4">
         <input type="text"  class="form-control fsc-input"  id="contact_city" name="contact_city"   placeholder="City">
       </div>
         <div class="col-lg-4 col-md-4 col-xs-4">
           <div class="dropdown" style="margin-top: 1%;">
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
    <div class="col-lg-5 col-md-7">
        <div class="row">
            <div class="col-md-12">
                <input type="checkbox" class="" id="bill1" name="billingtoo123" value="1" onclick="FillBilling123(this.form)"> <label for="bill1" style="margin-left: 30px;margin-top: 3px;">Same as Business Telephone</label>
            </div>
        </div>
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
            <div class="col-lg-5 col-md-7">
                <div class="row">
                    <div class="col-md-12">
                        <input id="bill2" type="checkbox" class="" name="billingtoo" value="1" onclick="FillBilling(this.form)"> <label for="bill2" style="margin-left: 30px;margin-top: 3px;">Same As Above Business Fax</label>
                    </div>
                </div>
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

    <!-- <div><a class="btn_new_cancel"  >Cancel</a> </div> -->


<!-- <a class="btn btn-primary btnNext btnNext2 " style="display:none;">Next >></a>
<a class="btn btn-primary btnPrevious1" ><< Previous</a> -->
    <ul class="d-flex justify-between">
        <li>
            <a class="prev_btn btnPrevious1 prev_btn" style=" cursor: pointer; background: linear-gradient(to top, #ffcc99 0%, #ff6600 100%);width: 125px !important;border: 1px solid #ddd;border-radius: 15px; color: #000; "><<< Previous</a>
        </li>   
        <li class="cancelBtn">
            <a href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}" class="btn_new_cancel">Cancel</a>
        </li> 
        <li>
            <a class="next_btn btnNext btnNext2" style=" cursor: pointer; background: linear-gradient(to top, rgb(255, 204, 153) 0%, rgb(255, 102, 0) 100%); width: 125px !important; border: 1px solid rgb(221, 221, 221); border-radius: 15px; color: rgb(0, 0, 0);display:none;">Next >>></a>
        </li>
    </ul>
</div>
<div class="tab-pane  " id="tab3">
  <div class="Branch" >
    <h4>Product / Service Information</h4>
     
  </div>
    @php
    $typeofbusiness = DB::table('typeofbusiness')->where('type','Other')->get();
    @endphp
    <div class="form-group ">
        <label class="control-label col-lg-4 col-md-3" >Type of Business : </label>
        <div class="col-lg-5 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
            <div class="row">   
                <div class="col-md-9">
                    <select name="business_type[]" id="business_type" required="" class="form-control fsc-input select2" multiple >
                        <option value=''>---Select---</option>
                        @foreach($typeofbusiness as $type)
                        <option value="{{$type->businessType}}" id="per_{{$type->id}}" >{{$type->businessType}}</option>
                        @endforeach
                    
                    </select>
                </div>
                <div class="col-md-2 minusPlus " style="display: flex;" >
                    <a href="#" data-toggle="modal" data-target="#addservice" class="btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
                    <a href="#" data-toggle="modal" data-target="#listservice" class="btn btn-primary">
                        <i class="fa fa-minus"></i>
                    </a>      
                </div>
            </div>
        </div>
        <div class="col-lg-1 col-xs-1 purchase_estimate_date-asterisk9name error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
    </div>
    <!-- <div><a class="btn_new_cancel" style="margin-left:830px;margin-top:56px;margin-bottom:-80px;" href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}">Cancel</a> </div>

    <div style="margin: 5%"></div>

    <a class="btn btn-primary btnNext btnNext3 " style="display:none;">Next >></a>
    <a class="btn btn-primary btnPrevious2" ><< Previous</a> -->
    <ul class="d-flex justify-between">
        <li>
            <a class="prev_btn btnPrevious2" style="cursor: pointer; background: linear-gradient(to top, #ffcc99 0%, #ff6600 100%);width: 125px !important;border: 1px solid #ddd;border-radius: 15px; color: #000; "><<< Previous</a>
        </li>   
        <li class="cancelBtn">
            <a href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}" class="btn_new_cancel" style="width: 78px !important; height: 26px !important; padding:0px !important; border-radius: 7px !important; margin-bottom:0;font-size: 16px;border: 1px solid #545454;">Cancel</a>
        </li> 
        <li>
            <a class="next_btn btnNext btnNext3" style="cursor: pointer; background: linear-gradient(to top, rgb(255, 204, 153) 0%, rgb(255, 102, 0) 100%); width: 125px !important; border: 1px solid rgb(221, 221, 221); border-radius: 15px; color: rgb(0, 0, 0);display:none;">Next >>></a>
        </li>
    </ul>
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
                    <label class="control-label col-md-3 col-xs-12">Note:</label>
                    <div class="col-md-6 col-xs-10">
                        <input name="notes[]" value="" type="text"
                        placeholder="Create Note" id="notes"
                        class="form-control">
                    </div>  
                    <div class="col-md-1 col-xs-2">
                        <button class="btn btn-success pm-btn" type="button"
                        onclick="education_fields();"><i
                        class="fa fa-plus"
                        aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
            <div id="education_fields"></div>
            
          </div>
          <div class="card-footer col-md-12" style="margin-top: 10px;">
  <div class="btn-box">
    <ul>
      <li>  <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save"style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
      <li>  <a class="btn_new_cancel" href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}">Cancel</a> </li>
    </ul>
  </div>

</div>
<a class="prev_btn btnPrevious btnPrevious" ><< Previous</a>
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



                        </div>

                    </div>

                </div>

            </div>

        </div>

        

<!-- Add Lender Type  Start-->
<div class="modal fade" id="basicExampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content">
   <div class="modal-header">
    <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Type</h4>
    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<form action="" method="post" id="lendertype_ajax">
    {{csrf_field()}}
    <div class="modal-body" style="width:100%;">
     <input type="text" id="lendertype" name="lendertype"  class="form-control" placeholder="Enter Type" />
 </div>
 <div class="modal-footer" style="border: none;padding-top: 0;">
    <div class="button-box">
        <ul style=" margin: 0;">
            <li>
                <button type="button" id="addopt2" class="btn_new_save">Save</button>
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
<!-- Add Lender Type  End-->
<!-- Edit Lender Type  Start-->
<div class="modal fade" id="basicExampleModal5" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content">
   <div class="modal-header">
    <h4
    class="modal-title" id="exampleModalLabel" style="display: inline">Type of Contact</h4>
    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

    <div class="modal-body" style="width:100%">
        <div id="letype1">
    <table id="lenderTypeTable" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Lender Type</th>
                <th style="text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lender_master as $lender_master1)
                @php
                    $serviceperiod = DB::table('admin_lender')->where('lendor_type', $lender_master1->id)->count();
                @endphp
                <tr id="len_{{$lender_master1->id}}">
                    <td>{{ $lender_master1->lendertype }}</td>
                    <td style="text-align: center;">
                        @if($serviceperiod == 0)
                            <a href="#" class="delete2" id="{{ $lender_master1->id }}">
                                <i class="fa fa-trash"></i>
                            </a>
                        @else
                            <span class="text-muted"></span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<div class="modal-footer" style="border: none;padding-top: 0;">
   
</div>


</div>
</div>
</div>
</div>
<!-- Edit Lender Type  End-->
    </section>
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
                <div class="modal-body" style="display: flex;width:100%;">
                
                <div class="col-xs-12">
                    <input type="text"  name="title" id="titleadd" class="form-control"
                        placeholder="Title"  style="margin-left: 2px;">
                </div>               
                
                </div>
                <div class="modal-footer">
                <div class="col-xs-12">
                    <div class="btn-box">
                    <ul>
                        <li><input type="submit" value="Save" class="btn_new_save"></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button> </li>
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
        <!-- <div class="modal-body" style="width:100%;">
            <ul class="curency"  id="servs1111" style="padding: 0;">
            @foreach($Titles as $Title)
            
            <li id="pert_{{$Title->id}}" style="display: flex;justify-content: space-between;align-items: center;">
            {{ucwords(strtoupper($Title->title))}}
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
        </div> -->

        <div class="modal-body" style="width:100%;">
            <div id="servs1111">
            <table id="titlesTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th style="width: 100px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($Titles as $Title)
                    <tr id="pert_{{$Title->id}}">
                        <td>{{ ucwords(strtoupper($Title->title)) }}</td>
                        <td style="text-align: center; vertical-align: middle;">
                        <div style="display: inline-flex; align-items: center;">
                            <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123"
                                class="basicExampleModal2_update123"
                                data-id="{{ $Title->id }}"
                                data-periodname="{{ $Title->title }}">
                                <i class="fa fa-edit button_white_color" style="font-size: 15px; padding-top: 2px;"></i>
                            </a>
                            <a class="deletetitle2" data-id="{{ $Title->id }}" style="margin-left: 10px;">
                                <i class="fa fa-trash button_white_color" style="border: 1px solid #da0206; font-size: 15px; padding-top: 2px;"></i>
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
                <ul style="margin-top: 0;">
                    <li>
                        <button type="button" id="" class="addopt2_update btn_new_save">Save</button>
                    </li>
                    <li>
                        <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button>
                    </li>
                </ul>
                </div>
            </div>
            </div>
        </form>
    </div>
</div>
</div>

       <div class="modal fade" id="addservice" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document" style="">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="businessofType">Type of Business </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="" method="post" id="business_ajax" >

                        {{ csrf_field() }}
                    <div class="modal-body" style="width: 100%;">
                        <div class="">
                            <input type="text" id="businessType" name="businessType" class="form-control"
                                placeholder="Type of Business"  style="margin-left: 2px;">
                        </div>
                    </div>
                    <div class="modal-footer" style="border: none;padding-top: 0;">
                        <div class="btn-box">
                            <ul>
                                <li><input type="submit" value="Save" class="btn_new_save"></li>
                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button> </li>
                            </ul>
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
                     class="modal-title" id="exampleModalLabel" style="display: inline">List of Product</h4>
                     <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  @php
                    $typeofBusiness =  DB::table('typeofbusiness')->where('type','Other')->get();
                @endphp
                  <div class="modal-body" style="width:100%">
                    <div id="serv1111">
                    <table id="businessTypeTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Business Type</th>
                                <th style="width: 100px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($typeofBusiness as $business)
                            <tr id="per_{{$business->id}}">
                                <td>{{ $business->businessType }}</td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <div style="display: inline-flex; align-items: center;">
                                        <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update"
                                            class="basicExampleModal2_update"
                                            data-id="{{ $business->id }}"
                                            data-periodname="{{ $business->businessType }}">
                                            <i class="fa fa-edit button_white_color"></i>
                                        </a>
                                        <a class="delete22" data-id="{{ $business->id }}">
                                            <i class="fa fa-trash button_white_color"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                </div>

                  <div class="modal-footer" style="border: none;padding-top: 0;">
                  
                  </div>
               </div>
            </div>
         </div>
         <div class="modal fade" id="basicExampleModal2_update" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Type of Business</h4>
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
            <div class="modal-footer" style="border: none;padding-top: 0;">
                <div class="btn-box">
                    <ul>
                        <li><button type="button" id="" class="btn_new_save addopt2_update">Save</button></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button></li>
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


            $('.btnNext1').click(function(){
              var form = $(this).closest("form");
              var validator = form.data("validator");
              var section = $(this).closest("div");
              var fields = section.find(":input");

              if (fields.valid()){
                $('.nav-pills > .active').next('li').find('a').trigger('click');
                $(".resactab1").removeClass("selected-bg");
                $(".resactab").removeClass("pointerevnent_none");
            }
        });

         $('.btnNext2').click(function(){
          var form = $(this).closest("form");
          var validator = form.data("validator");
          var section = $(this).closest("div");
          var fields = section.find(":input");
          if (fields.valid()){
              $('#mytabs a[href="#tab3"]').tab('show');
              $(".resactab1").addClass("selected-bg");
              $(".resactab1").removeClass("pointerevnent_none");
              $(".resactab2").addClass("selected-bg");
              $(".resactab2").removeClass("pointerevnent_none");
          }
      });
     $('.btnNext3').click(function(){
      var form = $(this).closest("form");
      var validator = form.data("validator");
      var section = $(this).closest("div");
      var fields = section.find(":input");
      if (fields.valid()){
        $('#mytabs a[href="#tab4"]').tab('show');
              $(".resactab1").addClass("selected-bg");
              $(".resactab1").removeClass("pointerevnent_none");
    }

});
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
              lendor_type: {
                required: true,                            
            },
             cname: {
                required: true,                            
            },
             name: {
                required: true,                            
            },
            countryId: {
                required: true,                            
            },

        },
        messages: {
          lendor_type: {
            required: "Please Select Type ",
        },
        cname: {
            required: "Please Enter Company Name ",
        }, 
        name: {
            required: "Please Enter Name ",
        }, 
         countryId: {
            required: "Please Select Country ",
        }, 
    }
});
    });

  $('document').ready(function () {
      $('#email').on('input', function () {
          var bankname=$('#email').val();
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

    $('#business_type').on('change', function () {
          var business_type=$('#business_type').val();
          if (this.value != '') {
            $(".btnNext3").css({"display": "block"});
        } else {
            $(".btnNext3").css({"display": "none"});
        }
    });
  });



</script>
<script type="text/javascript">
  $('.js-example-tags').select2({
    tags: true,
    tokenSeparators: [",", " "]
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


<!-- old Script  Start-->
<script>
        $('#addopt2').click(function()
        {
           var newopt = $('#lendertype').val();
           if(newopt == '')
           {
             alert('Please enter something!');
             return;
         }
         $.ajax(
         {
             type: "post",
             url: "{{route('lender.addlendertype')}}",
             dataType: "json",
             data: $('#lendertype_ajax').serialize(),
             success: function(data)
             {
                if(data.status=='duplicate')
                {
                   alert('Duplicate option, Please enter new!');
                   return false; 
                }
               alert('Successfully Add');
                $('#lendor_type').append('<option value=' + data.lendertypeid +'>' + newopt + '</option>');
               $("#letype1").load(" #letype1 > *");
               $("#lendertype").val('');
           },
           error: function(data)
           {
            alert("Error")
        }   
    });
         $('#basicExampleModal2').modal('hide');
     });

        $(document).on('click', '.delete2', function()
        {
            var id = $(this).attr('id');
            if(confirm("Are you sure you want to Delete this data?"))
            {
                $.ajax(
                {
                    url: "{{route('lender.removeaddlendertype')}}",
                    mehtod: "get",
                    data:
                    {
                        id: id
                    },
                    success: function(data)
                    {
                        alert(data);
                        $('#len_' + id).remove();
                        $("#lendor_type").load(
                            " #lendor_type > *");
                    }
                })
            }
            else
            {
                return false;
            }
        });

         $('#addopt31').click(function()
        {
           var newopt = $('#lenderproduct').val();
           var totalproduct = $('#totalproduct').val();

           if(newopt == '')
           {
             alert('Please enter something!');
             return;
         }
         $.ajax(
         {
             type: "post",
             url: "{{route('lender.addlenderproduct')}}",
             dataType: "json",
             data: $('#lenderproduct_ajax').serialize(),
             success: function(data)
             {
                if(data.status=='duplicate')
                {
                   alert('Duplicate option, Please enter new!');
                   return false; 
                }
               alert('Successfully Add');
               totalproduct++;
                $('.leproduct').append('<div class="col-md-3"><input type="checkbox" value="1" id="lepro'+totalproduct+'" name="lenderproducts['+totalproduct+']"><label for="lepro'+totalproduct+'">'+data.lenderproduct+'</label><input type="hidden" name="productid['+totalproduct+']" value="'+data.lenderproductid+'"></div>');
                $('#totalproduct').val(totalproduct);
                
               $("#leproduct1").load(" #leproduct1 > *");
               // $("#service_period").val('');
           },
           error: function(data)
           {
            alert("Error")
        }   
    });
         $('#basicExampleModa31').modal('hide');
     });
         $(document).on('click', '.delete61', function()
        {
            var id = $(this).attr('id');
            if(confirm("Are you sure you want to Delete this data?"))
            {
                $.ajax(
                {
                    url: "{{route('lender.removeaddlenderproduct')}}",
                    mehtod: "get",
                    data:
                    {
                        id: id
                    },
                    success: function(data)
                    {
                        alert(data);
                        $('#lenproduct_' + id).remove();
                        $(".lenderproductdata").load(
                            " .lenderproductdata > *");
                    }
                })
            }
            else
            {
                return false;
            }
        });
    </script>


    <script>
        $('.js-example-tags').select2({
            tags: true,
            tokenSeparators: [",", " "]
        });
        $(document).ready(function ()
        {
            $(document).on('change', '#lendor_type', function ()
            {
             var service_id = $(this).val();
             
        });
        });

        $(document).on('change', '#telephoneNo1Type', function ()
        {
         var mobiletype = $(this).val();
         if (mobiletype == 'Office' || mobiletype == 'Business') 
         {
            document.getElementById('ext1').removeAttribute('readonly');
        }
        else 
        {
            document.getElementById('ext1').readOnly = true;
            $('#ext1').val('');
        }  
    });
        $(document).on('change', '#telephoneNo2Type', function ()
        {
         var mobiletype = $(this).val();
         if (mobiletype == 'Office' || mobiletype == 'Business') 
         {
            document.getElementById('ext2').removeAttribute('readonly');
        }
        else 
        {
            document.getElementById('ext2').readOnly = true;
            $('#ext2').val('');
        }  
    });
        $(document).on('change', '#mobiletype_1', function ()
        {
         var mobiletype = $(this).val();
         if (mobiletype == 'Office' || mobiletype == 'Business') 
         {
            document.getElementById('ext2_1').removeAttribute('readonly');
        }
        else 
        {
            document.getElementById('ext2_1').readOnly = true;
            $('#ext2_1').val('');
        }  
    });
        $(document).on('change', '#mobiletype_2', function ()
        {
         var mobiletype = $(this).val();
         if (mobiletype == 'Office' || mobiletype == 'Business') 
         {
            document.getElementById('ext2_2').removeAttribute('readonly');
        }
        else 
        {
            document.getElementById('ext2_2').readOnly = true;
            $('#ext2_2').val('');
        }  
    });

        function faxbli233(f) {
            if (f.faxbli3.checked == true) {
                f.contact_address.value = f.address.value;
                $('#contact_address').attr('readonly', 'readonly');
                f.contact_address1.value = f.address2.value;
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
             }
             else
             {
                 $('#contact_fax').val('');
             }
         }

         function FillBillingname(f) {
             if(f.billingtooname.checked == true) {
             

                 var name = $('#name').val();
                 var lname = $('#lname').val();
                 $('#contact_first_name').val(name);
                 $('#contact_first_name').attr('readonly', 'readonly');
                 $('#contact_last_name').val(lname);
                 $('#contact_last_name').attr('readonly', 'readonly');
                 $('.purchase_estimate_date-asterisk8name').hide();
                 $(".btnNext2").css({"display": "block"});
             }
             else
             {
                 $('#contact_first_name').val('');
                 $('#contact_first_name').removeAttr('readonly');
                 $('#contact_last_name').val('');
                 $('#contact_last_name').removeAttr('readonly');
                 $('.purchase_estimate_date-asterisk8name').show();
                 $(".btnNext2").css({"display": "none"});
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
               $('#contact_telephoneNo1Type').attr('readonly', 'readonly');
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
            
            $('#contact_telno1').removeAttr('readonly');
            $('#contact_telephoneNo1Type').removeAttr('readonly');
            $('#contact_telephoneNo1Type').val('');
            $('#contact_telephoneNo1Type').css('appearance', '');
            $('#contact_telephoneNo1Type').prop('disabled', false);
            $('#contact_ext1').removeAttr('readonly');
            $('#contact_telno2').removeAttr('readonly');
            $('#contact_telephoneNo2Type').removeAttr('readonly');
            $('#contact_telephoneNo2Type').val('');
            $('#contact_telephoneNo2Type').css('appearance', '');
            $('#contact_telephoneNo2Type').prop('disabled', false);
            $('#contact_ext2').removeAttr('readonly');

            $('.showcontactmanager1').hide();
            $('.showcontactmanager2').hide();

            $('#showcontactmanager1').hide();
            $('#showcontactmanager2').hide();

            $('#contact_telno1').val('');
            $('#contact_telephoneNo1Type').val('');
            $('#contact_ext1').val('');
            $('#contact_telno2').val('');
            $('#contact_telephoneNo2Type').val('');
            $('#contact_ext2').val('');

        }
    }
    </script>
    <script>
    $(document).ready(function () {
        $('#addservice').on('hidden.bs.modal', function (e) {
            console.log('Modal hidden event triggered');
        });
        
        $('#business_ajax').submit(function (e) {
            e.preventDefault(); // Prevent the form from submitting normally
            
            var businessType = $('#businessType').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('business.add') }}',
                data: $(this).serialize(),
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Successfully added!');
                        
                        // Append the new option to the select box
                        $('#business_type').append('<option value=' + businessType + '>' + businessType + '</option>');
                        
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
                url: '{{ route('business-update') }}',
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
            
            if(confirm("Are you sure you want to delete this record?")) {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('business.delete') }}',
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
    
    </script>
    <script>
        $('.select2').select2();
    </script>
    <script>

 var highestNote = 0;

    function education_fields() {
        var objTo = document.getElementById('education_fields');
        
        var divtest = document.createElement("div");
        highestNote++;
        divtest.setAttribute("class", "form-group removeclass" + highestNote);
        divtest.innerHTML = '<label class="control-label col-md-3 col-xs-12">Note :</label><div class="col-md-6 col-xs-10"><input name="notes[]" value="" type="text" id="notes" placeholder="Create Note" class=" form-control" /></div></div><div class="col-md-1 col-xs-2"> <button class="btn btn-1 btn-danger pm-btn" type="button" onclick="remove_education_fields(' + highestNote + ');"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';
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
                    $('#titleadd').val('');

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
<!-- old Script  End-->
<script>
    $('#lendor_type').change(function(e) {
        $('.purchase_estimate_date-asterisk1name').hide();
    });
    $('#cname').keyup(function(e) {
        $('.purchase_estimate_date-asterisk2name').hide();
    });
    $('#address').keyup(function(e) {
        $('.purchase_estimate_date-asterisk3name').hide();
    });
    $('#bank_countryId').change(function(e) {
        $('.purchase_estimate_date-asterisk4name').hide();
    });
    $('#lname').keyup(function(e) {
        $('.purchase_estimate_date-asterisk5name').hide();
    });
    $('#telephoneNo1Type').change(function(e) {
        $('.purchase_estimate_date-asterisk6name').hide();
    });
    $('#email').keyup(function(e) {
        $('.purchase_estimate_date-asterisk7name').hide();
    });
    $('#contact_last_name').keyup(function(e) {
        $('.purchase_estimate_date-asterisk8name').hide();
    });
    $('#business_type').change(function(e) {
        $('.purchase_estimate_date-asterisk9name').hide();
    });
</script>

<script>
    $(document).ready(function () {
        $('#lenderTypeTable').DataTable({
            pageLength: 10,
            lengthChange: false,
            ordering: false,
            info: true
        });
    });
</script>

<script>
$(document).ready(function () {
    $('#titlesTable').DataTable({
        paging: true,
        lengthChange: false,
        pageLength: 10,
        searching: true,
        ordering: false,
        info: true,
        autoWidth: false,
    });
});
</script>

<script>
$(document).ready(function () {
    $('#businessTypeTable').DataTable({
        paging: true,
        pageLength: 10,
        searching: true,
        ordering: false,
        info: true,
        autoWidth: false,
    });
});
</script>


@endsection()