@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
<style>
    /* Apply styles to the label */
/* Style the label element */
label[for="same_as_mailing_address"] {
  /* Your CSS styles here */
  /* For example: */
  font-weight: bold;  width: 70% !important;  font-size: 14px !important;  color: #333;
  /* Add more styles as needed */
}

/* Add styles for the title attribute tooltip */
label[for="same_as_mailing_address"]:hover::before {
  content: attr(title);  background-color: #ddeffb;  color: #333;  border: 1px solid #ccc;  padding: 4px 8px;
  position: absolute;  z-index: 1;  left: 0;  top: 100%;  display: none;
}

label[for="same_as_mailing_address"]:hover::before {
  display: block;
}

/* Style the label element */
label[for="faxbli3"] {
  /* Your CSS styles here */
  /* For example: */
  font-weight: bold;  width: 100% !important;  font-size: 14px !important;  color: #333;
  /* Add more styles as needed */
}

/* Add styles for the title attribute tooltip */
label[for="faxbli3"]:hover::before {
  content: attr(title);  background-color: #ddeffb;  color: #333;  border: 1px solid #ccc;  padding: 4px 8px;
  position: absolute;  z-index: 1;  left: 0;  top: 100%;  display: none;
}

label[for="faxbli3"]:hover::before {
  display: block;
}

    .form-group.has-success label {
    color: #0e0e0e !important;
}
    .fontsize_14{
        font-size: 14px !important;
    }
  #CL {
    width: 500px;       
}
.bigdrop{
    width: 500px !important;

   }
    .select2-container--open .select2-dropdown{
         width: 200px !important;
    }
    .select2-selection .select2-selection--single{
         width: 200px !important;
    } 
 .select2 .select2-container .select2-container--default .select2-container--below{
         width: 200px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 26px;
    position: absolute;
    top: 1px;
    right: -90px;
     width: 200px; 
}
.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #aaa;
    border-radius: 4px;
    /*width: 200px !important;*/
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
    /* background: #fff2b3; */
    border: 2px solid #103b68;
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
    background: #fff2b3;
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
.breadcrumb li a {
    width: 95%;
    text-decoration: none;
    padding: 10px 0 10px 45px;
    position: relative;
    display: block;
    float: left;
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
.btn.btn-primary.btn_new_cancel {
	float: none;
}
.clientidbox {
    position: relative;
}

.tab-content > .tab-pane {
    padding: 10px 0 !important;
}
.breadcrumb > li + li:before {
    display: none;
}
textarea.form-control {
}
.breadcrumb li.actab a::before {border-left: 30px solid #fff;}
.mb-5{ margin-bottom:5px !important;}
.mb-15{ margin-bottom:15px !important;}
.mb-1{margin-top:10px !important; margin-bottom:5px !important;}
.font-s{ font-size:15px !important;}
.form-control[disabled], .form-control[readonly], fieldset[disabled] .form-control {font-size: 15px !important;}
.padd-0{padding:0 !important;}
.dis-w{ width:75% !important;}
.dis-w2 {width: 18% !important;padding-right: 0;}
.to-width {width: 21% !important;display: flex; margin-top: 10px;}
.total-r{margin-left: 121px !important;}
.total-r0{ margin-left: 182px !important;}
.total-w{padding-right:0px; text-align:right; width:18% !important;}
.total-w2{width: 20% !important;}
.w-29{width: 29% !important;}
.{width: 36% !important;}
.w-35{width: 35% !important;}
.form-horizontal .control-label.t-lable{padding-top: 7px !important;}
.add-60{ width: 60% !important;}
.width-t{width: 64% !important; text-align: right;}
.width-t2{padding-right:0px;text-align:right;width: 26% !important;}
.one-w{width: 75% !important;}
.one-w2{padding-right:0px; text-align:right; width:18%;}
.total-one{width: 75% !important;}
.total-one2{padding-right:0px; text-align:right; width:18%;}
.bg-4{
    display: block;
    width: 78px;
    font-size: 16px;
    font-weight: bold;
    height: 26px;
    line-height: 14px;
    border-radius: 7px;
    color: #FFF;
    padding: 5px 0;
    background: linear-gradient(-180deg, #a3dff3, #286db5);
    text-align: center;
    border-top: 1px solid #286db5;
    border-left: 1px solid #286db5;
    border-right: 1px solid #286db5;
    border-bottom: 2px solid #286db5;}

.bg-3 {
    display: block;
    width: 78px;
    font-size: 16px;
    font-weight: bold;
    color: #FFF;
    padding: 5px 0;
    height: 26px;
    line-height: 14px;
    border-radius: 7px;
    background: linear-gradient(-180deg, #e78585, #b38e08);
    text-align: center;
    border-top: 1px solid #545454;
    border-left: 1px solid #545454;
    border-right: 1px solid #545454;
    border-bottom: 2px solid #545454;}

.total-r01{margin: 0 !important;width: 42%;}
.total-w02{width: 24% !important;padding-right: 0;}
.total-w03{width: 27% !important;}
.total-qua1 {width: 54%;}
.total-qua2 {width: 20%;padding-right: 0;}
.total-qua3 {width: 21%;}
.total-r01l{width: 40%;}
.total-w02l{ width: 28%;}
.total-w03l{width: 25%;padding-left: 0;}
.to-width-i{width:37% !important;}
.to-width-m{width:10.5% !important;}
.to-width-n {width: 25.5% !important;display: flex;margin-top: 10px;}
.to-width-input{ width: 75%;}
.select2-container.glyphicon-ok:before {display: none !important;}
.select2-container--default .select2-selection--single .select2-selection__rendered {line-height: 23px;}
.to-flex{display: flex;justify-content: end;}
.to-label{padding:0;}
.t-right{ text-align: right;}
.ty-padd{padding:0;}

i.fa.fa-minus {position: relative;}
.comp-add{border: 1px solid;background: #e1fffc;margin: 15px 15px;width: 95%;display: inline-block;box-sizing: border-box;}
.form-horizontal .control-label.m-top{padding-top:5px !important;}

.form-control, .form-control-insu {
    height: 35px;
}

.add-f {display: flex;justify-content: flex-end;}
.pl-0{padding-left:0;}
.reg-pl{padding-left:0;}
.col-1{width: 28px;}
.select2-container .select2-selection--single{height:35px !important;}
.select2-container--default .select2-selection--single .select2-selection__rendered {line-height: 30px;}
.select2-container--default .select2-selection--single .select2-selection__arrow{ height: 30px;}
.breadcrumb {display: flex;	flex-wrap: wrap;}
.breadcrumb li a {float: none;	height: 100%;	display: flex;	justify-content: center;	align-items: center;}
.previous.previous1 a {color: #000;}
.btn_new_cancel {display: block;	width: 78px;	font-size: 16px;	border-radius: 7px;	height: 26px;	font-weight: bold;	color: #FFF;	background: linear-gradient(-180deg, #e78585, #b38e08);	margin-bottom: 20px;	text-align: center;	border-top: 1px solid #545454;	border-left: 1px solid #545454;	border-right: 1px solid #545454;	border-bottom: 2px solid #545454;}
.btn-box > ul {margin-bottom: 10px;}

@media (max-width: 1500px) {
    .total-r{margin-left: 101px !important;}
    .total-r0{ margin-left: 156px !important;}
    .to-width {width: 21.3% !important;}
}


@media (max-width: 1400px) {
    .breadcrumb li.actab1 {text-align: right;}

}
@media (max-width: 1340px) {
    .w-35 {width: 38% !important;}
    . {width: 33% !important;}
    .total-r0 {margin-left: 139px !important;}
    .to-width { width: 12% !important;margin-left: 4%;}
    .to-width-n {width: 28.5% !important;}
    .to-width-m {width: 8.5% !important;}
    .to-label0{text-align:left;}
    .breadcrumb li a {font-size: 14px;}
}

@media (max-width: 1200px) {
.w-29 {width: 28% !important;}
. {width: 30% !important;}
.w-35 {width: 42% !important;}
.total-r {margin-left: 82px !important;}
.to-width-m {width: 4.5% !important;}
.to-width-n {width: 31.9% !important;}
.dis-w {width: 74% !important;}

}

@media (max-width: 1100px) {
    .price-w{ text-align: right;padding-right: 0px;color: #fff !important;width: 17%;}
    .price-w2{width: 20%;}
    .cur-width{padding-right: 0px;color: #fff !important;width: 10%;padding-left: 0;text-align: left;}
    .cur-width2{width: 16%;}
    .ser-width{padding-right: 0px;color: #fff !important;width: 14%;padding-left: 0;}
    .ser-width2{width: 22%;}
    .breadcrumb {display: flex;flex-wrap: wrap;}
    .breadcrumb li {width: 49% !important;overflow: hidden;}
    .nav-pills > li + li {margin-left: 0;}
    .breadcrumb li a::after{left: auto;right: 3px;}
    .breadcrumb li a::before{left: auto;right: 2px;}
    .breadcrumb li a {width: 100%;}
    .breadcrumb li:first-child a {width: 100%;}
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


@media (max-width: 991px) {

. {width: 100% !important;}
.w-29 {width: 100% !important;}
.row.padd-1 { margin: 0;}
.to-width-input {width: 100%;}
.w-35 {width: 100% !important;}
.dis-w {width: 100% !important;text-align: left;}
.to-width-n {width: 100% !important;flex-direction: column;padding: 0;}
.t-lable {width: 100% !important;}
.dis-w2 {width: 100% !important;padding-right: 15px;}
.total-w { width: 100% !important;padding-right: 15px;}
.total-w2 {width: 100% !important;}
label.control-label.mb-5.t-lable {text-align: left;}
nav .col-md-2.col-xs-12 {width: 100% !important;padding-left: 15px !important;}
.total-qua1 {width: 100%;text-align: left;}
.total-qua2 {width: 100%;padding-right: 15px;}
.total-qua3 {width: 100%;}
.total-r01l {width: 100%;text-align: left;}
.total-w02l {width: 100%;}
.total-w03l {width: 100%;padding-left: 15px;}
.width-t2 {padding-right: 15px;width: 100% !important;text-align: left;}
.width-t { width: 100% !important;text-align: left;}
.one-w {width: 100%;text-align: left;}
.one-w2 {padding-right: 15px;text-align: left;width: 100%;}
.total-one {width: 100% !important;text-align: left;}
.total-one2 {padding-right: 15px;text-align: right;width: 100%;}
.ty-padd {padding: 0 15px;text-align: left;}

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

@media (max-width: 767px) {
    .padd-1{ margin: 0 !important;}
    .dis-w2 {width: 95% !important;}
    .dis-w {width: 100% !important;text-align: center;}
    .total-r {margin-left: 0px !important;text-align: center;}
    .total-w {padding-right: 0px;text-align: right;width: 95% !important;}
    .total-w2 {width: 100% !important;}
    .to-width {width: 100% !important;}
    .y-width{width: 100% !important; margin-left: 0 !important;}
    .per-w{width: 100% !important;margin-left: 0 !important;}
    .w-29{width: 100% !important;}
    .{width: 100% !important;}
    .w-35{width: 100% !important;}
    .total-r0 {margin-left: 0 !important;width: 100%;text-align: left;}

}

@media (max-width: 480px) {
    .padd-1{ margin-top:10px; margin-bottom:10px;}
    .dis-w2 {width: 95% !important;}
    .dis-w {width: 100% !important;text-align: center;}
    .total-r {margin-left: 0px !important;text-align: center;}
    .total-w {padding-right: 0px;text-align: right;width: 95% !important;}
    .total-w2 {width: 100% !important;}
    .to-width {width: 100% !important;}
    .y-width{width: 100% !important; margin-left: 0 !important;}
    .per-w{width: 100% !important;margin-left: 0 !important;}
    .w-29{width: 100% !important;}
    .{width: 100% !important;}
    .w-35{width: 100% !important;}
    .total-r0 {margin-left: 0 !important;width: 100%;text-align: left;}
    .width-t{width: 100% !important;}
    .width-t2{padding-right:0px;text-align:right;width: 100% !important;}
    .to-flex {display: flex;justify-content: end;flex-direction: column;}
    .to-label {padding: 0 15px;}
    .text-right {text-align: left;}
    .price-w{ text-align: left !important;padding-right: 0px;color: #fff !important;width: 100%;}
    .price-w2{width: 100%;}
   .cur-width{padding-right: 0px;color: #fff !important;width: 100%;padding-left: 15px;text-align: left !important;}
   .cur-width2{width: 100%;}
   .ser-width{padding-right: 0px;color: #fff !important;width: 100%;padding-left: 15px;}
   .ser-width2{width: 100%;}
   .breadcrumb li {width: 100%;margin: 0px !important;border: 1px solid;}
   .breadcrumb li a{width: 100%;}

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

.row.add-f .col-md-3 {width: 24%;}
.text-right {text-align: right;}
@media (max-width: 1440px) {
    .row.add-f .col-md-3 {width: 27.7%;}
    #tab3primary label {font-size: 13px;}
  
}
@media (max-width: 1200px) {
    .col-md-12 > .col-md-3.pl-0 {width: 100%;padding-left: 15px;}
    .col-md-3.pl-0.mb-0 {width: 100%;}
    .col-md-12 > .col-md-9 {width: 100%;}
    .col-md-6 > .row  .col-md-3 {width: 50%;}
    .col-md-6 > .row .col-md-9 {width: 50%;}
    .col-md-8 > .row .col-md-9 {width: 50%;}
    .col-md-8 > .row .col-md-3 {width: 50%;}
    .flex-sect > .col-md-9 {width: 100%;}
    .flex-sect {flex-wrap: wrap;}
    .col-md-12 > .col-md-9 {width: 100%;}  
    .col-md-12.add-padd-l .col-md-9{width: 100%;}
    .col-md-12 > .row > .col-md-9 {width: 100%;}
    .c-width12 > .col-md-9 {width: 100%;}
    .total_price.dis_service_div .col-md-9 {width: 100%;}    
    .col-md-12.row > div > .col-md-9 {width: 100%;margin-bottom: 10px;}
    .add-f {display: flex;flex-wrap: wrap;justify-content: flex-end;}
    .col-md-3 {width: 25%;}
}
@media (max-width: 1100px) {
    #regular > .row > .col-md-7 {width: 100%;}
    .row.col-md-12 > .col-md-3 {width: 100%;}
    .col-md-12 > .row > .col-md-3 {width: 100%;}
    .col-md-12.row > div > .col-md-9 > .row > .col-md-7 {width: 100%;}
    .total_price.dis_service_div .col-md-9  .row > .col-md-7 {width: 100%;}
    .row.flex-sect .col-md-7 {width: 100%;}
    .row.add-f {margin-top: 15px;}
}

@media (max-width: 991px) {
    .control-label.col-md-2.price-w0 {padding-left: 15px !important;width: 100%;}
    .cur-w2 {padding: 0 15px;}
    .col-md-9.text-right.t-55 {width: 100%;}
    .col-md-3.t-20 {width: 100% !important;} 
    .col-md-8 > .row .col-md-3 {width: 100%;}   
    .col-md-8 > .row .col-md-9 {width: 100%;}   
    .form-group > label {text-align: left !important;}
    .error {padding-left: 15px !important;margin-top: 5px;}
    .control-label.col-md-3.col-xs-12 {width: 100%;}
}

@media (max-width: 666px) {
  .content-header.page-title h2 {
    text-align: center;
  }
}

@media  only screen and (max-width: 600px) {
    .to-label0 {text-align: left !important;padding-left: 15px;}  
    .text-right {text-align: left;}
    .add-f {flex-direction: column;}   
    .flex-sect {flex-direction: column;}
    .flex-sect2 {flex-direction: column;}
    .col-md-6 > .row .col-md-9 {width: 100%;text-align: left;}
    .col-md-6 > .row .col-md-3 {width: 100%;}
    .row.col-md-12 > .col-md-3.add-p00 {width: 100%;padding-left: 30px;}
    .col-md-8 > .row .col-md-9 {width: 100%;}
    .col-md-8 > .row .col-md-3 {width: 100%;}
    .col-md-12 > .col-md-9 #regular .col-md-7{padding-left:15px !important;}
    .row.add-f .col-md-3 {width: 100%;}
    .col-md-3.add-p {padding: 0 15px !important;}
    .row.add-f.total-m0 .col-md-7 {padding-left: 15px !important;}
    .mResp > .col-md-7 {padding-left: 15px !important;}
    .row.add-f {margin-top: 0;}
    .breadcrumb li {width: 100% !important;  height: auto !important;border-bottom: 1px solid;}
    .breadcrumb li a {height: auto !important;  line-height: 1.5;}
}

.content-header {
    position: relative;
    padding: -3px 17px 1px 15px;
}

.page-title {
    margin-top: 0;
    margin-bottom: 3px;
    font-weight: 300;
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
            <a href="{{ url('Ganesh-Admin/Emailsenderinfo') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Email Sender Info</h3>
      </div>
   </div>
</section>
    <?php
    ?>
    <section class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

    <div class="col-md-12">

        

            @if ( session()->has('success') )
                <div class="box box-success">

                    <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                </div>				
                    @endif

                    @if ( session()->has('error') )

                    <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                    
            @endif  

            <div class="col-md-12">	
                            <form method="post" action="{{route('Emailsenderinfo.update',$emailsenderinfo->id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}} {{method_field('PATCH')}}
                               
                    <div class="panel-body">
                        <div class="tab-content">
                            <div class="tab-pane fade in active" data-step="0" id="tab1primary">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                
                                <div class="service_div" >
            
                                    <div class="form-group {{ $errors->has('sendermail') ? ' has-error' : '' }}">
                                        <label class="control-label col-lg-4 col-md-3 col-xs-12">Sender Email : <span class="tess"></span></label>

                                        <div class="col-lg-6 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                                            <input type="email" class="form-control fsc-input" placeholder="Please Enter Your Sender Mail" name="sendermail" id="sendermail" value="{{$emailsenderinfo->sendermail}}"  >
                                            
                                        </div>

                                        <!-- <div class="col-xs-1 sendermail-asterisk error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                    </div>

                                    <div class="form-group {{ $errors->has('receiveremail') ? ' has-error' : '' }}">
                                        <label class="control-label col-lg-4  col-md-3 col-xs-12">Receiver Email : <span class="tess"></span></label>

                                        <div class="col-lg-6 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                                            <input type="email" class="form-control fsc-input" placeholder="Please Enter Your Receiver Email" name="receiveremail" id="receiveremail"value="{{$emailsenderinfo->receiveremail}}"  >
                                            
                                        </div>

                                        <!-- <div class="col-xs-1 receiveremail-asterisk error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                    </div>


                                    <div class="form-group {{ $errors->has('subject') ? ' has-error' : '' }}">
                                        <label class="control-label col-lg-4  col-md-3 col-xs-12">Subject : <span class="tess"></span></label>

                                        <div class="col-lg-6 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                                            <input type="text" class="form-control fsc-input" placeholder="Please Enter Your Subject"name="subject" id="subject"value="{{$emailsenderinfo->subject}}"  >
                                        </div>

                                        <!-- <div class="col-xs-1 subject-asterisk error" style="padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                    </div>

                        
                        
                                <div class="form-group">
                                    <div class="col-xs-12">
                                        <div class="btn-box">
                                            <ul>
                                                <li><button type="submit" class="btn_new_save" style="width: 78px !important; height: 26px !important; padding:0px !important; border-radius: 7px !important;margin: 0;">Save</button></li>
                                                <li><a href="{{url('/fac-Bhavesh-0554/Emailsenderinfo')}}" class="btn_new_cancel" style="width: 78px !important; height: 26px !important; padding:0px !important; border-radius: 7px !important;margin: 0;">Cancel</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
            </div>
            </div>
            </div>
            </div>
            </form>
        </div>
        </div>
        </div>
        </div>
    </div>
</section>
<script>
 $("#telephone").mask("(999) 999-9999");

 function checkasterisk(value){

    if(value=="sendermail" ){
            clientid= $('#sendermail').val();
        
            if(clientid.length>0){
                $('.sendermail-asterisk').hide();
            }else{
             $('.sendermail-asterisk').show();
         } 
     }else if(value=="receiveremail" ) {
           address= $('#receiveremail').val();
           
            if(address.length>0){
                $('.receiveremail-asterisk').hide();
            }else{
             $('.receiveremail-asterisk').show();
         } 

     }
     else if(value=="subject" ) {
           address= $('#subject').val();
           
            if(address.length>0){
                $('.subject-asterisk').hide();
            }else{
             $('.subject-asterisk').show();
         } 

     }
     else if(value=="telephone" ) {
           address= $('#telephone').val();
           
            if(address.length>0){
                $('.telephone-asterisk').hide();
            }else{
             $('.telephone-asterisk').show();
         } 

     }else if(value=="City" || value=="stateId" || value=="zip") {
           city= $('#city').val();
            // stateId= $('#stateId').val();
            // clientid2= $('#clientid2').val();
            // zip= $('#zip').val();
            if(city.length>0){
                $('.city-asterisk').hide();
            }else{
             $('.city-asterisk').show();
         } 

     }
    
 }
 
$('#sendermail').keyup(function(e) {
    $('.sendermail-asterisk').hide();
});
$('#receiveremail').keyup(function(e) {
    $('.receiveremail-asterisk').hide();
});
$('#subject').keyup(function(e) {
    $('.subject-asterisk').hide();
});
 </script>

      
<!-- Admin Notes  End-->
</div>
 @endsection()