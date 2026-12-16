@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>


  label {
    float: right
  }

  .ui-timepicker-container {
    z-index: 999999 !important
  }

  .dd {
    border: transparent;

  }

  #sch_pay_date,
  #sch_start_date,
  #sch_end_date,
  #schedule_in_time,
  #schedule_out_time {
    text-align: center;
  }

  .mb-4 {
    margin-bottom: 4%;
  }

  .mb-3 {
    margin-bottom: 3%;
  }

  .mt-3 {
    margin-top: 25px;
  }

  span.space-gap {
    padding-right: 22px;
  }

  .for-title {
    font-size: 17px;
    font-weight: 700;
    text-align: center;
  }

  input[type=number]::-webkit-inner-spin-button,
  input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0;
  }

  input.bg1 {
    background: #548dbf;
    color: #fff;
  }

  input.bg1:focus {
    color: #000;
  }

  .for-title {
    font-size: 17px;
    font-weight: 700;
    text-align: center;
    padding: 4px 10px;
    width: 100%;
    display: inline-block;
    max-width: 260px;
    color: #103b68;
    border: 1px solid #103b68;
    border-radius: 5px;
    background: rgb(253, 227, 129);
    background: linear-gradient(90deg, rgba(253, 227, 129, 1) 0%, rgba(255, 255, 255, 1) 53%, rgba(253, 227, 129, 1) 100%);
  }

  span.for-title.bg-n {
    background: #e0b003;
    width: 250px;
    display: inline-block;
    color: #fff;
  }

  .color-w {
    width: 90%;
  }

  .input-w {
    width: 150px;
  }

  .b-size {
    width: 78px;
    float: left;
    height: 26px;
    line-height: 14px;
    border-radius: 7px;padding:0;
  }

  .c-size {
    width: 78px;
    float: left;
    height: 26px;
    line-height: 22px;
    border-radius: 7px;padding: 0;
  }

  .bg-2 {
    font-size: 16px;
    color: #fff;
    line-height: 23px;
    text-align: center;
    font-weight: bold;
    border-top: 1px solid #545454;
    border-left: 1px solid #545454;
    border-right: 1px solid #545454;
    border-bottom: 2px solid #545454;
  }

  .bg-2:hover {
    color: #fff;
  }

  .bg-3 {
    font-size: 16px;
    color: #fff;
    line-height: 23px;
    text-align: center;
    font-weight: bold;
    border-top: 1px solid #545454;
    border-left: 1px solid #545454;
    border-right: 1px solid #545454;
    border-bottom: 2px solid #545454;
  }

  .bg-3:hover {
    color: #fff;
  }

  .bg-4 {
    font-size: 16px;
    color: #fff;
    line-height: 14px;
    text-align: center;
    font-weight: bold;
    border-top: 1px solid #286db5;
    border-left: 1px solid #286db5;
    border-right: 1px solid #286db5;
    border-bottom: 2px solid #286db5;
  }

  .bg-4:hover {
    color: #fff;
  }

  .row-flex {
    display: flex;
    justify-content: space-between;
  }

  .col-1 {
    width: 28%;
   
  }

  .col-2 {
    width: 51%;
    margin:0 1%;
  }

  .col-3 {
    width: 34%;
  }

  .row-flex2 {
    display: flex;
    justify-content: space-between;
  }

  .col-l {
    width: 49% !important;
    margin-right: 1%;
  }

  .col-r {
    width: 50% !important;
  }

  .form-control {
    font-size: 15px !important; font-weight: 400;
  }

  .col-l.add-w {
    width: 55%;
  }

  .col-r.add-r {
    width: 40%;
  }

  .l-row {
    display: flex;
  }

  .l-col {
    /* width: 50% ; */
    margin-right: 10px;
  }

  .l-col:last-child {
    margin-right: 0;
  }

  .divider {
    border-bottom: 2px dashed #4588c4;
    margin-bottom: 16px;
  }



  /* next-and prev-function-css */
  /* #prev {
    float: left;
    margin-right: 10px;
    width: 112px;
    height: 30px;
    background: #006eb0;
    color: #fff;
    border: none;
    font-weight: 400;
    position: absolute;
    bottom: 67px;
    left: 30px;
}

  #next {
    float: left;
    width: 112px;
    height: 30px;
    background: #006eb0;
    color: #fff;
    border: none;
    font-weight: 400;
    text-align: center;
    line-height: 30px;
    position: absolute;
    right: 20px;
    bottom: 60px;
} */

  #div2,
  #div3 {
    display: none;
  }

  #prev {
    display: none;
    float: left;
  }

  .clear {
    clear: both
  }

  .active {
    font-weight: bold;
  }

  .active1 {
    background-color: green;
  }

  .field_wrapper.field-sect {
    float: right;
    padding: 20px 20px;
    /* position: absolute;
    bottom: 5px;
    left: 57%; */
}

.mb-add{ margin:-15px 0 10px !important;}
.custom-add{ margin-bottom:30px; display:inline-block;}


 /* Pagination -css add */
 .col-1.col-m {margin-left: 0;width: 17%;}
.add-d{display: flex;justify-content: space-around;width: 100%;align-items: center;}
span.first.paginate_button {margin-right: 10px !important;}
.col-2.col-g {width: 20%;text-align: center;}
.col-l.col-h {width: 100%;text-align: left;}
.input-now{ width: 100px;margin-right: 10px; margin-left: 10px;}
.show-add{text-align: center;float: none; display: inline-block;}
.col-3.col-d {width: auto;text-align: center; margin-right:30px;}
.page-now{ display: flex !important;justify-content: space-between;align-items: center;}
.span.first.paginate_button {margin-right: 10px !important;}
span.previous.paginate_button {margin-right: 10px !important;}
input.paginate_input {width: 50px;text-align: center;margin: 0 16px !important;}
span.paginate_total {margin-left: 10px;}
span.next.paginate_button {margin-left: 10px !important;margin-right: 5px !important;}
.inner-now1{text-align: center;margin:0 0 25px 20px;}
.page-box{border: 2px solid #2fa6f2;padding: 20px 0 10px;border-radius: 3px;}
input.paginate_input {
    width: 50px;
    text-align: center;
}
span.first.paginate_button {
    margin-right: 6px;
    padding: 6px 12px;
    line-height: 1.42857143;
    color: #3e3e3e;
    text-decoration: none;
    background-color: #efefef;
    border: 1px solid #c7c7c7;
    cursor:pointer;
}
span.last.paginate_button {
    margin-left: 6px;
    padding: 6px 12px;
    line-height: 1.42857143;
    color: #3e3e3e;
    text-decoration: none;
    background-color: #efefef;
    border: 1px solid #c7c7c7;
    cursor:pointer;
}
span.previous.paginate_button {
    margin-right: 6px;
    padding: 6px 12px;
    line-height: 1.42857143;
    color: #ffffff;
    text-decoration: none;
    background-color: #006eb0;
    border: 1px solid #c7c7c7;
    cursor:pointer;
}
span.next.paginate_button{
    margin-left: 6px;
    padding: 6px 12px;
    line-height: 1.42857143;
    color: #ffffff;
    text-decoration: none;
    background-color: #006eb0;
    border: 1px solid #c7c7c7;
    cursor:pointer;
}
 /* Pagination -css add */




  /* next-and prev-function-css */

  @media only screen and (max-width: 1500px) {}

  @media only screen and (max-width: 991px) {
    .row-flex {
      display: flex;
      justify-content: space-between;
      flex-direction: column;
    }

    .col-1 {
      width: 100%;
      margin-right: 0;
    }

    .col-2 {
      width: 100%;
    }

    .col-3 {
      width: 100%;
    }

    .row-flex2 {
      display: flex;
      justify-content: space-between;
      flex-direction: column;
    }

    .col-l {
      width: 100%;
      margin-right: 0;
    }

    .col-r {
      width: 100%;
    }

    .color-w {
      width: 100%;
    }

    .col-l.add-w {
      width: 100%;
    }

    .col-r.add-r {
      width: 100%;
    }

  }

  @media only screen and (max-width: 480px) {
    label {
      float: left;
    }

    .content {
      margin-top: 15px !important;
    }

    .main-header .navbar-right {
      margin: 0px 0px 12px 0px !important;
    }

    .color-w {
      width: 100%;
    }

    .input-w {
      width: 100%;
    }

    .mb-g {
      margin-top: 10px;
    }

    #next {position: relative;right: 0;bottom: 20px;}
    #prev {margin-right: 0;position: relative;bottom: 0;left: 0;}
        
        /* Pagination -css add */
    .inner-now1 {text-align: center; margin: 0 0 25px 0;}
    .col-1.col-m {margin-left: 0;width: 100%;}
    .col-2.col-g {width: 100%;text-align: center;}
    .show-add {width: 100%;margin-bottom: 14px !important;}
    .col-3.col-d {width: 100%;text-align: center;}
    .page-now {flex-direction: column; float:none;}
    span.first.paginate_button{ margin-bottom:10px;}
    span.previous.paginate_button { margin-bottom: 10px; margin-right:0 !important;}
    input.paginate_input { margin: 10px 0px !important;}
    span.paginate_total {margin-left: 0; margin-bottom: 10px;}
    span.next.paginate_button {margin: 5px 0 10px 0 !important;}
    span.last.paginate_button {margin: 2px 0 2px 0;}
 /* Pagination -css add */
  }


  .arrow-remove::-webkit-outer-spin-button,
  .arrow-remove::-webkit-inner-spin-button
  { 
    -webkit-appearance: none;
    margin: 0;
  }

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}

.padd{
  padding: 0 !important;
}

.white-text {
  color: #fff !important;
}
.my-btn {
  width: 112px !important;
  height: 30px !important;
  color: #fff;
  border: none;
  font-weight: 400;
  text-align: center;
  line-height: 30px;
  display: block;
}
.col-3.last-col .n-flex {
  width: 100%;
  display: flex;
  /* align-items: center; */
}
.col-3.last-col .col-r {
    width: 49%;
    margin-left:1%;
  }
textarea {
  width: 100%;
}
.left-lable{
  float: none;
}
.check-box{
  transform: scale(1.3);
}
.flex{
  display: flex !important;
  justify-content: center;
}

.col-l.col-add{
  display: flex;
  justify-content: end;
}
.row-flex2.mb-3.flex .col-l {
  display: flex;
  justify-content: end;
}
.fa-edit, .fa-trash {
  margin-left: 0px;
}
@media (max-width:1500px) {
.form-horizontal .control-label {
    font-size: 14px !important;
  }
}
@media (max-width:1400px) {
  

  .col-2 {
  width: 40%;
}
}
@media (max-width:1399px) and (min-width:992px){
.row-flex2,.col-3.last-col .n-flex  {
    display: block;
}

.col-l,.col-r{
  width: 100% !important;
}
.row-flex2.mb-4 .col-l {
  margin-bottom: 3px !important;
}
label {
  float: none;
}
.col-3.last-col .col-r {
  width: 100% !important;
}
.row-flex2.mb-3.flex {
  justify-content: start;
}
.row-flex2.mb-3.flex .col-l,.row-flex2.mb-3.flex .col-r{
  width: auto !important;
}
.requ{ text-align: right; margin-top: 5px;}
.requ > a {	width: 40px !important;	margin-left: auto !important;}

.col-2 .color-w {width: 90%;	margin: auto;}
.col-2 .col-l .control-label{padding-left: 5%;}
.col-2 .row-flex2.mb-3.flex {width: 90%;	margin: auto;}
.final-box .col-l,.final-box .col-r {	width: auto !important;}
.col-2 .final-box, .col-2 .preview-box {	width: 90%;	margin: auto;}
.col-2  .preview-box > .col-l,.col-2  .preview-box > .col-r {	width: auto !important;}
.col-2 .preview-box .control-label {	padding-left: 0;}
}

@media (max-width:991px){
  .col-l,.col-r {
    width: 50% !important;
  }
  .row-flex2 {
    flex-direction: row;
    justify-content: center;
  }
  .col-r input, .col-r select {
    width: 65% !important;
  }
  .col-2 {
  width: 100%;
}
/* .row-flex2.mb-3.flex .col-l,.row-flex2.mb-3.flex .col-r {
  width: fit-content !important;
}
.row-flex2.mb-3.flex .col-l{
  width: auto !important;
} */
.mb-3,.mb-4 {
  margin-bottom: 8px;
}
.row-flex2.mb-3.flex .col-r input {
  width: unset !important;
}
.divider {
  margin-bottom: 10px;
}
}

@media (max-width: 500px){
    .row-flex2 {
    display: flex;
    flex-direction: column;
  }
  .col-l, .col-r {
    width: 100% !important;
  }
  .col-r input, .col-r select {
    width: 100% !important;
  }
  .row-flex2.mb-3.flex {

    justify-content: start !important;
    flex-direction: row;
  }
  .row-flex2.mb-3.flex .col-l,.row-flex2.mb-3.flex .col-r,
  .c-btn .col-l,.c-btn .col-r{
    width: auto !important;
  }
  .c-btn {
    display: flex;
    align-items: center;
    flex-direction: row;
    justify-content: start;
  }
  .c-btn input {
    margin: 0;
  }
  .col-3.last-col .n-flex {
    display: block;
  }
  .sc-btn .col-r .my-btn {
    margin: 0;
  }

}

/* Next page css start */
#div2.n-page{}

#div2.n-page .col-l.col-h {width: 100% !important;}
#div2.n-page .col-r {display: flex;justify-content: space-between;}
#div2.n-page .row-flex2{ align-items: center;}
#div2.n-page .col-r .top-l1 {width: 30%;}
#div2.n-page .col-r .top-l1 label {float: none;}
#div2.n-page .col-1 .col-l label {margin-top: 25px !important;}
#div2.n-page  .row-flex2 .n-flex {display: flex;width:100% !important;}
#div2.n-page .row-flex2 .n-flex .col-l.col-m { width: 14% !important;}
#div2.n-page .note-text{ width: 89.5% !important;}
#div2.n-page .note-label .control-label span {display: none;}
#div2.n-page .row-flex {align-items: center;}
#div2.n-page .row-flex.page-box {padding: 20px 0;padding-left: 30px; }
#div2.n-page .row-flex.page-box #example_length .add-d {margin-bottom: 0;}
#div2.n-page .row-flex.page-box .col-l.col-h .control-label.show-add {margin-top: 0 !important;}
#div2.n-page .row-flex.page-box .col-1.col-m .row-flex2 .col-l {display: none;}
#div2.n-page .row-flex .col-1 .col-l {width: 40% !important;}
#div2.n-page .row-flex .col-1 .col-r {width: 60% !important;}
#div2.n-page .row-flex .col-1 {width: auto !important;}
.dataTables_length, .dataTables_info {width: auto !important;display: inline-block;}

@media (max-width:1399px) {
  
  /* #div2.n-page .row-flex.page-box{display: flex; flex-wrap: wrap;}
  #div2.n-page .row-flex.page-box .col-2.col-g{width: 30%;}
  #div2.n-page .row-flex.page-box .col-3.col-d {width: 100%;margin-top: 10px;}
  #div2.n-page .row-flex.page-box .col-2.col-g .col-l.col-h {text-align: right;padding-right: 12px;}
  #div2.n-page .col-r .top-l1 input,#div2.n-page .col-r .top-l1 select  { padding: 0 5px;} */

  #div2.n-page .row-flex > .col-1 > .row-flex2 {display: flex;}
  #div2.n-page .row-flex > .col-1 > .row-flex2 > .col-l {display: flex;justify-content: end;}
}

@media (max-width:1300px) {
  #div2.n-page .row-flex.page-box{flex-wrap: wrap;row-gap: 10px;}
  #div2.n-page .row-flex.page-box .col-3.col-d {width: 100%;margin: 0 1%;}
  #div2.n-page .row-flex.page-box #example_paginate > .pagination {margin: 0;}
  #div2.n-page .first-page-box > .col-1.col-m {width: 50% !important;}
  #div2.n-page .first-page-box > .col-2.col-g {	width: calc(50% - 2%) !important;}
  #div2.n-page .first-page-box > .col-2.col-g > div{	text-align: right;}
  #div2.n-page .sec-page-box > .col-2.col-g label {white-space: nowrap;}
  #div2.n-page .sec-page-box > .col-2.col-g {width: auto;}
}


@media (max-width:1200px) {
  #div2.n-page .row-flex .row-flex2 {display: flex;}
  #div2.n-page .row-flex .col-1 .col-l {text-align: right;}
}

@media (max-width: 1100px) {
  /* #div2.n-page .row-flex .col-1 .col-l {width: 30% !important;} */
  /* #div2.n-page .col-r .top-l1 {width: 33%;} */
  #div2.n-page .row-flex.data-table:has(> .col-1) {flex-direction: column;}
  #div2.n-page .row-flex.data-table >.col-1 {width: 70% !important;}
  #div2.n-page .row-flex.data-table > .col-1 .w-40 {width: 30% !important; margin-right: 1% !important;}
  #div2.n-page .row-flex.data-table > .col-1 .w-60 {width: 70% !important;}
  #div2.n-page .col-md-12 > .col-md > .row-flex2.mb-3.col-f > .n-flex {display: flex;width: 70% !important;margin: 0 auto;}
  #div2.n-page .col-md-12 > .col-md > .row-flex2.mb-3.col-f > .n-flex .note-label {	width: 30% !important;margin-right: 1% !important;}
  #div2.n-page .col-md-12 > .col-md > .row-flex2.mb-3.col-f > .n-flex .note-text {width: 70% !important;}
}

@media (max-width:991px) {
      /* #div2.n-page .col-r .top-l1 {width: 33%;} */
  #div2.n-page .row-flex.page-box .col-r.add-w { width: 100% !important;margin-bottom: 10px;}
  #div2.n-page .row-flex.page-box {padding: 30px;}
  #div2.n-page .row-flex.page-box .col-3.col-d {display: flex;justify-content: end;}
  /* #div2.n-page .row-flex.page-box .col-2.col-g {width: 100%;} */
  #div2.n-page .row-flex.page-box .col-2.col-g .col-l.col-h {text-align: center;padding-right: 0px;}
      #div2.n-page .row-flex .col-1 .col-l {width: 30% !important;}
  #div2.n-page .row-flex2 .n-flex .col-l.col-m {width: 33% !important;margin-right: 10px;}
  #div2.n-page .row-flex2 .n-flex {width: unset !important;}
  #div2.n-page .row-flex2 .n-flex .col-l.col-m {width: 53px !important;margin-right: 10px;}
  #div2.n-page .field_wrapper {display: block;margin-top: 30px !important;}
  #prev {bottom: 59px;}
  #div2.n-page .first-page-box {flex-direction: row;display: flex;padding: 15px !important;}
  #div2.n-page .first-page-box > .col-2.col-g > div {	text-align: right !important;}
  #div2.n-page .sec-page-box {flex-direction: row;display: flex;padding: 15px !important;}
  #div2.n-page .row-flex.data-table > .col-1 .w-60 input,#div2.n-page .row-flex.data-table > .col-1 .w-60 select {width: 100% !important;}
  #div2.n-page .row-flex.data-table .mb-4 {margin-bottom: 4%;}
  #div2.n-page .sec-page-box #customPagination {margin-top: 0 !important;}

}

@media (max-width: 767px) {

  #div2.n-page .row-flex.page-box { padding: 20px;}

  #div2.n-page .row-flex .row-flex2 { display: flex; flex-direction: row;}
  #div2.n-page .row-flex .col-1 .col-l {display: flex;justify-content: end;}
  #div2.n-page .col-r .top-l1 {text-align: center;display: flex;flex-direction: column;justify-content: center;align-items: center;}
  #prev {bottom: 0;}
  input.paginate_input {margin: 0 10px !important;}
  #div2.n-page .page-now {	/* flex-direction: column; */	row-gap: 5px;	flex-wrap: wrap;	justify-content: end;}
  #div2.n-page .page-now span {margin-bottom: 0 !important;}

}

@media (max-width: 600px) {
  #div2.n-page .row-flex.data-table >.col-1 {width: 100% !important;}
  #div2.n-page .col-md-12 > .col-md > .row-flex2.mb-3.col-f > .n-flex {width: 100% !important;}
}

@media  (max-width: 480px){
  #div2.n-page .first-page-box .page-now { flex-direction: unset; }
  #div2.n-page .first-page-box > .col-1.col-m {width: 100% !important;}
}


@media (min-width:1200px) and (max-width: 1399px) {
  /* #div2.n-page .row-flex .col-1 .col-l {	width: 60% !important;	margin: auto;}
  #div2.n-page .row-flex .col-1 .col-r {	margin: auto;}
  #div2.n-page .row-flex2 .n-flex .col-l.col-m {	text-align: right;width: 5.6% !important;}
  #div2.n-page .note-text {	width: 87% !important;} */
}

/* ================= */



.col-r > input[type="color"] {padding: 0 !important;}
.requ {	margin-left: 10px;}
.requ > a {margin-right: 0;}
.finel-btn {	float: left;}
.reqFormat .row-flex2 {	max-width: 500px;	margin-top: 15px;	align-items: center; margin-left:auto ; margin-right: auto;}
.modal-body {	width: 100%;}
#next {position: unset !important;}
.button-box ul {padding-top: 0px;}
.final-box .col-l label {	white-space: nowrap;}
.final-box {	display: flex;	justify-content: start !important;}
.preview-box {display: flex;	justify-content: start;	align-items: center;}
#div2.n-page .row-flex2 .n-flex .col-l.col-m {	text-align: right;}
.table > thead > tr > th{ white-space: nowrap;}
#div2.n-page .row-flex2 .n-flex .col-l.col-m .control-label {	float: none;}
.PN-btn {	position: relative;	width: 100%;	float: none !important;	padding: 0 !important;	display: block;}
.PN-btn > #next {	float: none;	float: right;	margin-right: 20px;margin-bottom: 15px;}
.PN-btn > #prev {	float: none;	float: left !important;	margin-left: 30px;	margin-bottom: 15px;	position: unset;}
a.btn-action:has(> i) ,a.view-btn:has(> i) {cursor: pointer;}

.bradius-0{border-radius: 0 !important;} 
/* .btn_new_save, .btn_new_cancel{margin: 0 !important;} */





@media (max-width: 1199px) {
 
  .final-box {	display: flex;	justify-content: start;}
  .final-box > div {	width: auto !important;}
  .requ{ text-align: right; margin-top: 5px;}
  .requ > a {	width: 40px !important;	margin-left: auto !important;}
}

@media (max-width:991px) {
  .final-box > div {	width: 50% !important;}
  .final-box input {	width: 100% !important;}
  /* #div2.n-page .row-flex .col-1 {	width: 100% !important;	max-width: 600px;} */
  #div2.n-page .row-flex2 .n-flex {	width: 100% !important;	max-width: 600px;}
  #div2.n-page .row-flex2 .n-flex .col-l.col-m {	width: 34% !important;}
  #div2.n-page .note-text {	width: 53% !important;}
  
}

@media (max-width: 650px) {
  .PN-btn{
    margin-top: 15px;
    margin-bottom: 15px;
  }
}


@media (max-width:500px) {
  .final-box {	display: flex;	justify-content: start;	flex-direction: row;}
  .final-box > div {width: auto !important;}
  #next {	bottom: 0px;}
  .reqFormat .row-flex2 {	padding-left: 15px;	padding-right: 15px;}
  .row-flex2 > .col-l > label,.row-flex2 > .n-flex > .col-l > label {	float: left;}
}

</style>




<div class="content-wrapper" style="margin: 0;margin-top: 6px;">
  <!-- Content Header (Page header) -->
  <section class="page-title content-header mb-add">
    <h1> Class Code Setting</h1>
  </section>
  <!-- Main content -->
  <section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

						<div class="col-md-12">		
          <div id="div1" class="col-md-12 first current">
            <form method="post" action="{{route('generalsetting.update',$general_setting->id)}}" class="form-horizontal"
              id="content" name="content" enctype="multipart/form-data">
              {{csrf_field()}} {{method_field('PATCH')}}
              <div class="row-flex">
                <div class="col-1">
                  <div class="row mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">Format ( USA )</span></div>
                  </div>
                  
                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Date ( USA ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="type" style="text-align:<?php echo  $general_setting->usa_date_Alignment ;?>;"  class="form-control txtOnly fsc-input bg1" value="MM/DD/YYYY"
                        id="dateformate" name='dateformate' placeholder="dateformate"></div>
                        <div class="requ">
                      <a data-toggle="modal" data-target="#basicModal4" class="btn btn-info" style="background-color: #dd4b39 !important;padding: 4px 15px; width:100%">
                        R
                      </a>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Amount ( USA ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text"  style="text-align:<?php echo  $general_setting->usa_Amount_Alignment ;?>;"  class="form-control txtOnly fsc-input bg1" id="Amount"
                        value="{{$general_setting->Amount}}" name='Amount' placeholder="0.00" min="0"></div>
                        <div class="requ">
                          <a data-toggle="modal" data-target="#amountModal4" class="btn btn-info" style="background-color: #dd4b39 !important;padding: 4px 15px; width:100%">
                            R
                          </a>
                    </div>
                  </div>


                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Zip Code ( USA ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="number" style="text-align:<?php echo  $general_setting->usa_ZipCode_Alignment ;?>;" class="form-control txtOnly fsc-input bg1 arrow-remove" 
                        id="Zip_Code_Format" name='Zip_Code_Format' value="{{$general_setting->Zip_Code_Format}}"
                        placeholder="Zip Code" oninput="javascript: if (this.value.length > 5) this.value = this.value.slice(0, 5);"></div>
                         <div class="requ">
                      <a data-toggle="modal" data-target="#zipModal4" class="btn btn-info" style="background-color: #dd4b39 !important;padding: 4px 15px; width:100%">
                        R
                      </a>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Telephone ( USA ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text" style="text-align:<?php echo  $general_setting->usa_Telephone_Alignment ;?>;" class="form-control txtOnly fsc-input bg1"
                        id="Telephone_Format" value="{{$general_setting->Telephone_Format}}" name='Telephone_Format'
                        placeholder="Telephone"></div>
                         <div class="requ">
                      <a data-toggle="modal" data-target="#teleModal4" class="btn btn-info" style="background-color: #dd4b39 !important;padding: 4px 15px; width:100%">
                        R
                      </a>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">Format ( INDIA )</span></div>
                  </div>
                  <!-- <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Alignment ( IND ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><select class="form-control bg1" id="Alignment_ind" name="Alignment_ind">
                    <option value="right" {{$general_setting->Alignment_ind == 'right' ? 'selected' : ''}}>Right
                          </option>
                          <option value="left" {{$general_setting->Alignment_ind == 'left' ? 'selected' : ''}}>Left
                          </option>
                          <option value="center" {{$general_setting->Alignment_ind == 'center' ? 'selected' : ''}}>Center
                          </option>
                          Add more date formats as needed
                      </select></div>
                  </div> -->
                
                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Date ( IND ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="type" style="text-align:<?php echo  $general_setting->ind_date_Alignment ;?>;" class="form-control txtOnly fsc-input bg1" value="DD/MM/YYYY"
                        id="dateformate_ind" name='dateformate_ind' placeholder="dateformate"></div>
                        <div class="requ">
                      <a data-toggle="modal" data-target="#date_indModal4" class="btn btn-info" style="background-color: #dd4b39 !important;padding: 4px 15px; width:100%">
                        R
                      </a>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Amount ( IND ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text" style="text-align:<?php echo  $general_setting->ind_Amount_Alignment ;?>;"   class="form-control txtOnly fsc-input bg1" id="Amount_ind"
                        value="{{$general_setting->Amount_ind}}" name='Amount_ind' placeholder="0.00" min="0"></div>
                        <div class="requ">
                      <a data-toggle="modal" data-target="#amount_indModal4" class="btn btn-info" style="background-color: #dd4b39 !important;padding: 4px 15px; width:100%">
                        R
                      </a>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Zip Code ( IND ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="number" style="text-align:<?php echo  $general_setting->ind_ZipCode_Alignment ;?>;"  class="form-control txtOnly fsc-input bg1 arrow-remove"
                        id="Zip_Code_Format_ind" name='Zip_Code_Format_ind'
                        value="{{$general_setting->Zip_Code_Format_ind}}" placeholder="Zip Code" oninput="javascript: if (this.value.length > 5) this.value = this.value.slice(0, 6);"></div>
                        <div class="requ">
                      <a data-toggle="modal" data-target="#zip_indModal4" class="btn btn-info" style="background-color: #dd4b39 !important;padding: 4px 15px; width:100%">
                        R
                      </a>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Telephone ( IND ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text" style="text-align:<?php echo  $general_setting->ind_Telephone_Alignment ;?>;"  class="form-control txtOnly fsc-input bg1"
                        id="Telephone_Format_ind" value="{{$general_setting->Telephone_Format_ind}}"
                        name='Telephone_Format_ind' placeholder="Telephone"></div>
                        <div class="requ">
                      <a data-toggle="modal" data-target="#tele_indModal4" class="btn btn-info" style="background-color: #dd4b39 !important;padding: 4px 15px; width:100%">
                        R
                      </a>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">General Format</span></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Type of Calendar : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input   name="effective_date"  value="{{$general_setting->effective_date}}" maxlength="10" type="text" placeholder=""
                    id="startdate1"  class="txtOnly form-control effective_date_sharholder purchase_estimate_date_ opendate"></div>
                  </div>
                  <div class="divider"></div>
                  <div class="row-flex2 mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">Priority colour</span></div>
                  </div>
                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label"> Very Urgent : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input padd" id="views_Icon_Color"
                        value="{{$general_setting->veryurgent}}" name='veryurgent'
                        placeholder="Preview">
                    </div>
                  </div>
                  <div class="row-flex2 mb-3 c-btn">
                    <div class="col-l"><label class="control-label">Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <input class="v_urgant_btn"
                            type="submit" name="submit" value="Very Urgent">
                        </div>
                      </div>
                    </div>
                   
                  </div>

                  <div class="row-flex2 mb-3 flex final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox left-lable">
                                <input type="checkbox" class="check-box" @if($general_setting->viewsfinal == '1') checked="checked" @endif name="viewsfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>
                        <div class="divider"></div>
                        <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label"> Urgent : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input padd" id="views_Icon_Color"
                        value="{{$general_setting->Urgent}}" name='Urgent'
                        placeholder="Preview">
                    </div>
                  </div>
                  <div class="row-flex2 mb-3 c-btn">
                    <div class="col-l"><label class="control-label">Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <input class="urgant_btn"
                            type="submit" name="submit" value="Urgent">
                        </div>
                      </div>
                    </div>
                   
                  </div>

                  <div class="row-flex2 mb-3 flex  final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox left-lable">
                                <input type="checkbox" class="check-box" @if($general_setting->viewsfinal == '1') checked="checked" @endif name="viewsfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>
                        <div class="divider"></div>
                        <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label"> Regular : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input padd" id="views_Icon_Color"
                        value="{{$general_setting->Regular}}" name='Regular'
                        placeholder="Preview">
                    </div>
                  </div>
                  <div class="row-flex2 mb-3 c-btn">
                    <div class="col-l"><label class="control-label">Preview :
                        <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <input class="regular_btn"
                            type="submit" name="submit" value="Regular">
                        </div>
                      </div>
                    </div>
                   
                  </div>

                  <div class="row-flex2 mb-3 flex final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox left-lable">
                                <input type="checkbox" class="check-box"  @if($general_setting->viewsfinal == '1') checked="checked" @endif name="viewsfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>
                        <div class="divider"></div>
                        <div class="row-flex2 mb-4">
                          <div class="col-l"> <label class="control-label">Personal Property Tax (PPT)  : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r"><input type="color" class="form-control txtOnly fsc-input" id="views_Icon_Color"
                              value="{{$general_setting->PPT_color}}" name='PPT_color'
                              placeholder="Preview">
                          </div>
                        </div>
                        <div class="row-flex2 mb-3">
                          <div class="col-l"><label class="control-label">Preview :
                              <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                            <div class="l-row">
                              <div class="l-col" style="margin-bottom: 0;">
                                <input class="ppt_btn"
                                  type="submit" name="submit" value="PPT">
                              </div>
                            </div>
                          </div>
                         
                        </div>
                         <div class="row-flex2 mb-3 final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox">
                                <input type="checkbox" @if($general_setting->PPTviewsfinal == '1') checked="checked" @endif name="PPTviewsfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>
                        <div class="divider"></div>
                        <div class="row-flex2 mb-4">
                          <div class="col-l"> <label class="control-label">Business Income Tax Return (BITR)  : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r"><input type="color" class="form-control txtOnly fsc-input" id="views_Icon_Color"
                              value="{{$general_setting->BITR_color}}" name='BITR_color'
                              placeholder="Preview">
                          </div>
                        </div>
                        <div class="row-flex2 mb-3">
                          <div class="col-l"><label class="control-label">Preview :
                              <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                            <div class="l-row">
                              <div class="l-col" style="margin-bottom: 0;">
                                <input class="bitr_btn" 
                                  type="submit" name="submit" value="BITR Return">
                              </div>
                            </div>
                          </div>
                         
                        </div>
                         <div class="row-flex2 mb-3 final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox">
                                <input type="checkbox" @if($general_setting->BITRviewsfinal == '1') checked="checked" @endif name="BITRviewsfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>
                        
                        <div class="divider"></div>
                        <div class="row-flex2 mb-4">
                          <div class="col-l"> <label class="control-label">Corporation Renewal  : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r"><input type="color" class="form-control txtOnly fsc-input" id="views_Icon_Color"
                              value="{{$general_setting->Corp_ren_color}}" name='Corp_ren_color'
                              placeholder="Preview">
                          </div>
                        </div>
                        <div class="row-flex2 mb-3">
                          <div class="col-l"><label class="control-label">Preview :
                              <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                            <div class="l-row">
                              <div class="l-col" style="margin-bottom: 0;">
                                <input class="Corp_btn"
                                  type="submit" name="submit" value="Corporation Renewal">
                              </div>
                            </div>
                          </div>
                         
                        </div>
                         <div class="row-flex2 mb-3 final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox">
                                <input type="checkbox" @if($general_setting->BITRviewsfinal == '1') checked="checked" @endif name="BITRviewsfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>



                         <div class="divider"></div>
                        <div class="row-flex2 mb-4">
                          <div class="col-l"> <label class="control-label">Active Button color  : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r"><input type="color" class="form-control txtOnly fsc-input" id="views_Icon_Color"
                              value="{{$general_setting->activecolorbutton}}" name='activecolorbutton'
                              placeholder="Preview">
                          </div>
                        </div>
                        <div class="row-flex2 mb-3">
                          <div class="col-l"><label class="control-label">Preview :
                              <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                            <div class="l-row">
                              <div class="l-col" style="margin-bottom: 0;">
                                <input class=""
                                  type="submit" name="submit" value="Active Button color" style="background:<?php echo $general_setting->activecolorbutton;?>;color: white;">
                              </div>
                            </div>
                          </div>
                         
                        </div>
                         <div class="row-flex2 mb-3 final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox">
                                <input type="checkbox" @if($general_setting->activefinalcolor == '1') checked="checked" @endif name="activefinalcolor" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>


                        <div class="divider"></div>
                        <div class="row-flex2 mb-4">
                          <div class="col-l"> <label class="control-label">InActive Button color  : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r"><input type="color" class="form-control txtOnly fsc-input" id="views_Icon_Color"
                              value="{{$general_setting->inactivecolorbutton}}" name='inactivecolorbutton'
                              placeholder="Preview">
                          </div>
                        </div>
                        <div class="row-flex2 mb-3">
                          <div class="col-l"><label class="control-label">Preview :
                              <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                            <div class="l-row">
                              <div class="l-col" style="margin-bottom: 0;">
                                <input class=""
                                  type="submit" name="submit" value="InActive Button color" style="background:<?php echo $general_setting->inactivecolorbutton;?>;color: white;">
                              </div>
                            </div>
                          </div>
                         
                        </div>
                         <div class="row-flex2 mb-3 final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox">
                                <input type="checkbox" @if($general_setting->inactivefinalcolor == '1') checked="checked" @endif name="inactivefinalcolor" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>

                        <div class="divider"></div>
                        <div class="row-flex2 mb-4">
                          <div class="col-l"> <label class="control-label">Font Size  : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                             <select class="form-control trans_from" id="fontSize" name="fontsize" >
                             <option value="">Select</option>
                                <option value="12px" @if($general_setting->fontsize == '12px') selected @endif >12px</option>
                                <option value="14px" @if($general_setting->fontsize == '14px') selected @endif>14px</option>
                                <option value="16px" @if($general_setting->fontsize == '16px') selected @endif>16px</option>
                                <option value="18px" @if($general_setting->fontsize == '18px') selected @endif>18px</option>
                                <option value="20px" @if($general_setting->fontsize == '20px') selected @endif>20px</option>
                                <option value="24px" @if($general_setting->fontsize == '24px') selected @endif>24px</option>
                                <option value="28px" @if($general_setting->fontsize == '28px') selected @endif>28px</option>
                                <option value="32px" @if($general_setting->fontsize == '32px') selected @endif>32px</option>
                                <option value="36px" @if($general_setting->fontsize == '36px') selected @endif>36px</option>
                            </select>
                          </div>
                        </div>

                        
                        
                         <div class="row-flex2 mb-3">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox">
                                <input type="checkbox" @if($general_setting->fontsizefinal == '1') checked="checked" @endif name="fontsizefinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>


                        <div class="divider"></div>
                        <div class="row-flex2 mb-4">
                          <div class="col-l"> <label class="control-label">Font Family  : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                             <select class="form-control trans_from" id="fontSize" name="fontfamily" >
                                  <option value="">Select</option>
                                 <option value="Arial, sans-serif" @if($general_setting->fontfamily == 'Arial, sans-serif') selected @endif>Arial</option>
                                 <option value="Times New Roman, serif" @if($general_setting->fontfamily == 'Times New Roman, serif') selected @endif>Times New Roman</option>
                                 <option value="Courier New, monospace" @if($general_setting->fontfamily == 'Courier New, monospace') selected @endif>Courier New</option>
                                 <option value="Georgia, serif" @if($general_setting->fontfamily == 'Georgia, serif') selected @endif>Georgia</option>
                                 <option value="Comic Sans MS, cursive" @if($general_setting->fontfamily == 'Comic Sans MS, cursive') selected @endif>Comic Sans MS</option>
                                 <option value="Lucida Console, monospace" @if($general_setting->fontfamily == 'Lucida Console, monospace') selected @endif>Lucida Console</option>
                            </select>
                          </div>
                        </div>
                        <div class="row-flex2 mb-4">
                          <div class="col-l"> <label class="control-label">Note  : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                      
                              <textarea name="notrfontfamily"
                                class="m-height">{{$general_setting->notrfontfamily}} </textarea>
                          </div>
                        </div>
                         <div class="row-flex2 mb-3">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox">
                                <input type="checkbox" @if($general_setting->fontfamilyfinal == '1') checked="checked" @endif name="fontfamilyfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>

                </div>
                <div class="col-2">

                  <div class="row mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title bg-n"> Color </span></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Planning : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaning" name='Work_Status_ColorPlaning'
                        value="{{$general_setting->Work_Status_ColorPlaning}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Send : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningsend" name='Work_Status_ColorPlaningsend'
                        value="{{$general_setting->Work_Status_ColorPlaningsend}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Received : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningreceived" name='Work_Status_ColorPlaningreceived'
                        value="{{$general_setting->Work_Status_ColorPlaningreceived}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Under Process : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningunder_process" name='Work_Status_ColorPlaningunder_process'
                        value="{{$general_setting->Work_Status_ColorPlaningunder_process}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Waiting : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningwaiting" name='Work_Status_ColorPlaningwaiting'
                        value="{{$general_setting->Work_Status_ColorPlaningwaiting}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Done : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningwaitingdone" name='Work_Status_ColorPlaningwaitingdone'
                        value="{{$general_setting->Work_Status_ColorPlaningwaitingdone}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- On Hold : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorOn_Hold" name="Work_Status_ColorOn_Hold"
                        value="{{$general_setting->Work_Status_ColorOn_Hold}}" placeholder="Work Status ColorOn Hold">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Work Allocated : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorWork_Alocated" name='Work_Status_ColorWork_Alocated'
                        value="{{$general_setting->Work_Status_ColorWork_Alocated}}"
                        placeholder="Work Status ColorWork Alocated">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Work U/P : <span
                          class="star-required">&nbsp;&nbsp;</span></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorWork_U_P" name='Work_Status_ColorWork_U_P'
                        value="{{$general_setting->Work_Status_ColorWork_U_P}}" placeholder="Work Status ColorWork U/P">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"> <label class="control-label">Work Status -- Correction : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorCorrection" name='Work_Status_ColorCorrection'
                        value="{{$general_setting->Work_Status_ColorCorrection}}"
                        placeholder="Work Status ColorCorrection">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Ready For Final Check : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorReady_fro_Final_Check" name='Work_Status_ColorReady_fro_Final_Check'
                        value="{{$general_setting->Work_Status_ColorReady_fro_Final_Check}}"
                        placeholder="Work Status ColorReady fro Final Check">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Live Successfully : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorLive_Successfully" name='Work_Status_ColorLive_Successfully'
                        value="{{$general_setting->Work_Status_ColorLive_Successfully}}"
                        placeholder="Work Status ColorLive Successfully ">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Priority -- Code Regular : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Priority_Color_CodeRegular" name='Work_Priority_Color_CodeRegular'
                        value="{{$general_setting->Work_Priority_Color_CodeRegular}}"
                        placeholder="Work Priority Color CodeRegular">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Priority -- Code Urgent : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Priority_Color_CodeUregent" name='Work_Priority_Color_CodeUregent'
                        value="{{$general_setting->Work_Priority_Color_CodeUregent}}"
                        placeholder="Work Priority Color CodeUregent">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Priority -- Code Very Urgent : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Priority_Color_CodeVery_Urgent" name='Work_Priority_Color_CodeVery_Urgent'
                        value="{{$general_setting->Work_Priority_Color_CodeVery_Urgent}}"
                        placeholder="Work Priority Color CodeVery Urgent">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Expired : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_expired_Color_CodeVery_Urgent" name='Work_expired_Color_CodeVery_Urgent'
                        value="{{$general_setting->workexpired}}"
                        placeholder="Expired">
                    </div>
                  </div>

                  <div class="divider"></div>

                        <div class="row mb-4" style="text-align: center;">
                          <div class="col-md-12"><span class="for-title">Icon -- color</span></div>
                        </div>

                        <div class="row-flex2 mb-4">
                          <div class="col-l"><label class="control-label">Edit Icon -- Color : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                              id="Edit_icon_Color" name='Edit_icon_Color' value="{{$general_setting->Edit_icon_Color}}"
                              placeholder="Edit Icon Color">
                          </div>
                        </div>

                        <div class="row-flex2 mb-3 flex">
                          <div class="col-l"><label class="control-label">Edit Icon -- Preview : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                            <div class="l-row">
                              <div class="l-col" style="margin-bottom: 0;">
                                <a class="btn-action btn-view-edit mb-g"><i class="fa fa-edit"></i></a>
                              </div>
                            </div>
                          </div>

                        </div>

                        <div class="row-flex2 mb-3 flex final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox left-lable">
                                <input type="checkbox"  class="check-box" @if($general_setting->iconfinal == '1') checked="checked" @endif name="iconfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>
                        <div class="divider"></div>

                          <div class="row-flex2 mb-4">
                            <div class="col-l"> <label class="control-label">Delete Icon -- Color: <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><input type="color" class="form-control txtOnly fsc-input padd color-w "
                                id="Delete_Icon_Color" value="{{$general_setting->Delete_Icon_Color}}"
                                name='Delete_Icon_Color' placeholder="Delete Icon Color">
                            </div>
                          </div>

                          <div class="row-flex2 mb-3 flex">
                            <div class="col-l"><label class="control-label">Delete Icon -- Preview : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r">
                              <div class="l-row">
                                <div class="l-col" style="margin-bottom: 0;">
                                  <a class="btn-action btn-delete mb-g" href=""><i class="fa fa-trash"
                                      ></i></a>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="row-flex2 mb-3 flex final-box">
                            <div class="col-l col-add">
                              <label class="control-label">Final :</label>
                              <span class="star-required">&nbsp;&nbsp;</span>
                            </div>
                            <div class="col-r">
                              <div class="finel-btn">
                                <label class="container-checkbox left-lable">
                                  <input type="checkbox" class="check-box"  @if($general_setting->deletefinal == '1') checked="checked" @endif name="deletefinal" value="1">
                                  <span class="checkmark"></span>
                                </label>
                              </div>
                            </div>
                        </div>
                        <div class="divider"></div>

                        <div class="row-flex2 mb-4">
                          <div class="col-l"> <label class="control-label">View Icon -- Color: <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r"><input type="color" class="form-control txtOnly fsc-input  padd  color-w"
                              id="views_Icon_Color" value="{{$general_setting->views_Icon_Color}}"
                              name='views_Icon_Color' placeholder="Edit_icon_Color">
                          </div>
                        </div>

                        <div class="row-flex2 mb-3 flex">
                          <div class="col-l"><label class="control-label">View Icon -- Preview : <span
                                class="star-required">&nbsp;&nbsp;</span></label></div>
                          <div class="col-r">
                            <div class="l-row">
                              <div class="l-col" style="margin-bottom: 0;">
                                <a class="view-btn"><i class="fa fa-eye" aria-hidden="true"></i></a>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="row-flex2 mb-3 flex final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox left-lable" >
                                <input type="checkbox" class="check-box"  @if($general_setting->viewsfinal == '1') checked="checked" @endif name="viewsfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div> 
                        <div class="divider"></div>
                              <div class="row mb-4" style="text-align: center;">
                                <div class="col-md-12"><span class="for-title">Link / Jump --- Size / Color</span></div>
                              </div>
                              
                              <div class="row-flex2 mb-4">
                                <div class="col-l"> <label class="control-label">Link / Jump -- Size : <span
                                      class="star-required">&nbsp;&nbsp;</span></label></div>
                                <div class="col-r"><input type="text" class="form-control txtOnly fsc-input padd  color-w" id="Link_jump_to_Size"
                                    name='Link_jump_to_Size' value="{{$general_setting->Link_jump_to_Size}}"
                                    placeholder="Link jump to Size"></div>
                              </div>

                              <div class="row-flex2 mb-4">
                                <div class="col-l"> <label class="control-label">Link / Jump -- Color : <span
                                      class="star-required">&nbsp;&nbsp;</span></label></div>
                                <div class="col-r"><input type="color" class="form-control txtOnly fsc-input padd  color-w"
                                    id="Link_jump_to_Color" name='Link_jump_to_Color'
                                    value="{{$general_setting->Link_jump_to_Color}}" placeholder="Link jump to Color"></div>
                              </div>

                              <div class="row-flex2 mb-4 flex preview-box">
                                <div class="col-l"> <label class="control-label">Preview Images : <span
                                      class="star-required">&nbsp;&nbsp;</span></label></div>
                                <div class="col-r"><img src="{{asset('/storage/insuranceCompanylogo/Conv.png')}}"
                                    style="height: 20px;margin-top: 6px;"></div>
                              </div>

                              <div class="row-flex2 mb-3 flex final-box">
                                <div class="col-l col-48">
                                  <label class="control-label">Final :</label>
                                  <span class="star-required">&nbsp;&nbsp;</span>
                                </div>
                                <div class="col-r">
                                  <div class="finel-btn">
                                    <label class="container-checkbox left-lable">
                                      <input type="checkbox"  class="check-box" checked="checked">
                                      <span class="checkmark"></span>
                                    </label>
                                  </div>
                                </div>
                              </div>
                              <div class="divider"></div>
                              <div class="row mb-4" style="text-align: center;">
                                <div class="col-md-12"><span class="for-title">Sign plus(+)--- Size / Color</span></div>
                              </div>
                              
                              <div class="row-flex2 mb-4">
                                <div class="col-l"> <label class="control-label">Sign plus(+) -- Size : <span
                                      class="star-required">&nbsp;&nbsp;</span></label></div>
                                <div class="col-r"><input type="text" class="form-control txtOnly fsc-input  color-w" id="signplus_to_Size"
                                    name='signplus_to_Size' value="{{$general_setting->signplus_to_Size}}"
                                    placeholder="sign plus size"></div>
                              </div>

                              <div class="row-flex2 mb-4">
                                <div class="col-l"> <label class="control-label">Sign plus(+) -- Color : <span
                                      class="star-required">&nbsp;&nbsp;</span></label></div>
                                <div class="col-r"><input type="color" class="form-control txtOnly fsc-input  color-w"
                                    id="signplus_Color" name='signplus_Color'
                                    value="{{$general_setting->signplus_Color}}" placeholder="sign plus to Color"></div>
                              </div>

                              <div class="row-flex2 mb-4 preview-box">
                                <div class="col-l"> <label class="control-label">Preview Images : <span
                                      class="star-required">&nbsp;&nbsp;</span></label></div>
                                <div class="col-r"><a class="plus-btn"  style=""><span class=" glyphicon glyphicon-plus"></span></a></div>
                              </div>

                              <div class="row-flex2 mb-3 final-box">
                                <div class="col-l col-48">
                                  <label class="control-label">Final :</label>
                                  <span class="star-required">&nbsp;&nbsp;</span>
                                </div>
                                <div class="col-r">
                                  <div class="finel-btn">
                                    <label class="container-checkbox">
                                      <input type="checkbox" checked="checked">
                                      <span class="checkmark"></span>
                                    </label>
                                  </div>
                                </div>
                              </div>
                              <div class="divider"></div>
                              <div class="row mb-4" style="text-align: center;">
                                <div class="col-md-12"><span class="for-title">Sign minus (-)--- Size / Color</span></div>
                              </div>
                              
                              <div class="row-flex2 mb-4">
                                <div class="col-l"> <label class="control-label">Sign minus (-) -- Size : <span
                                      class="star-required">&nbsp;&nbsp;</span></label></div>
                                <div class="col-r"><input type="text" class="form-control txtOnly fsc-input  color-w" id="signminus_to_Size"
                                    name='signminus_to_Size' value="{{$general_setting->signminus_to_Size}}"
                                    placeholder="sign plus size"></div>
                              </div>

                              <div class="row-flex2 mb-4">
                                <div class="col-l"> <label class="control-label">Sign minus (-) -- Color : <span
                                      class="star-required">&nbsp;&nbsp;</span></label></div>
                                <div class="col-r"><input type="color" class="form-control txtOnly fsc-input  color-w"
                                    id="signminus_Color" name='signminus_Color'
                                    value="{{$general_setting->signminus_Color}}" placeholder="sign plus to Color"></div>
                              </div>

                              <div class="row-flex2 mb-4 preview-box">
                                <div class="col-l"> <label class="control-label">Preview Images : <span
                                      class="star-required">&nbsp;&nbsp;</span></label></div>
                                <div class="col-r"><a class="minus-btn"><span class=" glyphicon glyphicon-minus"></span></a></div>
                              </div>

                              <div class="row-flex2 mb-3 final-box">
                                <div class="col-l col-48">
                                  <label class="control-label">Final :</label>
                                  <span class="star-required">&nbsp;&nbsp;</span>
                                </div>
                                <div class="col-r">
                                  <div class="finel-btn">
                                    <label class="container-checkbox">
                                      <input type="checkbox" checked="checked">
                                      <span class="checkmark"></span>
                                    </label>
                                  </div>
                                </div>
                              </div>
                </div>

                <div class="col-3  last-col">
                  <div class="row mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">Button -- Size / Color</span></div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Save Button -- Size : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Save_ButtoN_Size"
                            name='Save_ButtoN_Size' value="{{$general_setting->Save_ButtoN_Size}}"
                            placeholder="Save ButtoN Size">
                        </div>

                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Save_ButtoN_Size"
                            name='Save_ButtoN_height' value="{{$general_setting->Save_ButtoN_height}}"
                            placeholder="Save ButtoN Size">
                        </div>
                      </div>
                    </div>

                  </div>
                  @if($general_setting->customsavebutton == '1')
                        <div class="row-flex2 mb-3 flex">
                          <div class="col-l">
                            <label class="control-label">Custom Button:</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <input type="checkbox"  class="check-box" id="vehicle1checkdata" name="customsavebutton" value="1"
                              style="opacity: 1;/* position: relative; */" checked>


                          </div>
                        </div>
                        @else
                        <div class="row-flex2 mb-3 flex">
                          <div class="col-l">
                            <label class="control-label">Custom Button:</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <input type="checkbox" id="vehicle1checkdata" name="customsavebutton" value="1"
                              style="opacity: 1;/* position: relative; */">


                          </div>
                        </div>
                        @endif
                        @if($general_setting->customsavebutton == '1')
                        <div class="row-flex2 mb-3 showcolor" style="display: none;">
                          <div class="n-flex">
                            <div class="col-l"><label class="control-label">Save Button -- Color : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><input type="color" class="form-control txtOnly fsc-input"
                                id="Save_Button_Color" name='Save_Button_Color'
                                value="{{$general_setting->Save_Button_Color}}" placeholder="Save Button Color">
                            </div>
                          </div>

                        </div>

                        <div class="row-flex2 mb-3 showcolortest">
                          <div class="n-flex">
                            <div class="col-l"><label class="control-label">Save Button -- Color : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><textarea name="Save_Button_Color"
                                class="m-height" style="max-width: 100% !important;">{{$general_setting->Save_Button_Color}} </textarea>
                            </div>
                          </div>
                        </div>
                        @else
                        

                        <div class="row-flex2 mb-3 showcolortest" style="display: none;">
                          <div class="n-flex">
                            <div class="col-l"><label class="control-label">Save Button -- Color : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><textarea name="Save_Button_Color" style="max-width: 100% !important;"></textarea>
                            </div>
                          </div>
                        </div>
                        @endif


                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Save Button -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <input class="btn_new_save" type="submit"
                            name="submit" value="Save">
                        </div>
                      </div>
                    </div>

                  </div>
                  <div class="row-flex2 mb-3 flex final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox left-lable">
                                <input type="checkbox"  class="check-box" @if($general_setting->savebuttonfinal == '1') checked="checked" @endif name="savebuttonfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>

                  <div class="divider"></div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"> <label class="control-label">Cancel Button -- Size : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Cancel_Button_Size"
                            name='Cancel_Button_Size' value="{{$general_setting->Cancel_Button_Size}}"
                            placeholder="Cancel Button Size">
                        </div>

                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Cancel_Button_Size"
                            name='Cancel_Button_height' value="{{$general_setting->Cancel_Button_height}}"
                            placeholder="Cancel Button Size">
                        </div>
                      </div>

                    </div>
                  </div>
                  @if($general_setting->customCancelbutton == '1')
                        <div class="row-flex2 mb-3 flex">
                          <div class="col-l">
                            <label class="control-label">Custom Button:</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <input type="checkbox" class="check-box"  id="vehicle1checkdatacancle" name="customCancelbutton" value="1"
                              style="opacity: 1;/* position: relative; */" checked>
                          </div>
                        </div>
                        @else
                        <div class="row-flex2 mb-3 flex">
                          <div class="col-l">
                            <label class="control-label">Custom Button:</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <input type="checkbox"  class="check-box" id="vehicle1checkdatacancle" name="customCancelbutton" value="1"
                              style="opacity: 1;/* position: relative; */">


                          </div>
                        </div>
                        @endif

                        @if($general_setting->customCancelbutton == '1')

                        <div class="row-flex2 mb-3 showcolorcancle" style="display: none;">
                          <div class="n-flex">
                            <div class="col-l"> <label class="control-label">Cancel Button -- Color : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><input type="color" class="form-control txtOnly fsc-input"
                                id="Cancel_Button_Color" value="{{$general_setting->Cancel_Button_Color}}"
                                name='Cancel_Button_Color' placeholder="Cancel Button Size">
                            </div>
                          </div>
                        </div>

                        <div class="row-flex2 mb-3 showcolortestcancle">
                          <div class="n-flex">
                            <div class="col-l"><label class="control-label">Cancel Button -- Color : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><textarea name="Cancel_Button_Color"
                                class="m-height" style="max-width: 100% !important;">{{$general_setting->Cancel_Button_Color}} </textarea>
                            </div>
                          </div>
                        </div>
                        @else
                        <div class="row-flex2 mb-3 showcolorcancle">
                          <div class="n-flex">
                            <div class="col-l"> <label class="control-label">Cancel Button -- Color : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><input type="color" class="form-control txtOnly fsc-input"
                                id="Cancel_Button_Color" value="{{$general_setting->Cancel_Button_Color}}"
                                name='Cancel_Button_Color' placeholder="Cancel Button Size">
                            </div>
                          </div>
                        </div>

                        <div class="row-flex2 mb-3 showcolortestcancle" style="display: none;">
                          <div class="n-flex">
                            <div class="col-l"><label class="control-label">Cancel Button -- Color : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><textarea name="Cancel_Button_Color" style="max-width: 100% !important;"></textarea>
                            </div>
                          </div>
                        </div>
                        @endif

                  

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Cancel Button -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <a class="btn_new_cancel" >Cancel</a>
                        </div>
                      </div>
                    </div>

                  </div>
                  <div class="row-flex2 mb-3 flex final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox left-lable">
                                <input type="checkbox" class="check-box"  @if($general_setting->cancelbuttonfinal == '1') checked="checked" @endif name="cancelbuttonfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>

                  <div class="divider"></div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label">Send Button -- Size : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Send_Button_Size"
                            name='Send_Button_Size' value="{{$general_setting->Send_Button_Size}}"
                            placeholder="Send Button Size">
                        </div>

                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Send_Button_Size"
                            name='Send_Button_height' value="{{$general_setting->Send_Button_height}}"
                            placeholder="Send Button Size">
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label">Send Button -- Color : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input padd" id="Send_Button_Color"
                        name='Send_Button_Color' value="{{$general_setting->Send_Button_Color}}"
                        placeholder="Send Button Color">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Send Button -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <a class="send_btn">Send</a>
                        </div>
                      </div>
                    </div>

                  </div>
                  <div class="row-flex2 mb-3 flex final-box">
                          <div class="col-l col-add">
                            <label class="control-label">Final :</label>
                            <span class="star-required">&nbsp;&nbsp;</span>
                          </div>
                          <div class="col-r">
                            <div class="finel-btn">
                              <label class="container-checkbox left-lable">
                                <input type="checkbox"  class="check-box" @if($general_setting->senbuttonfinal == '1') checked="checked" @endif name="senbuttonfinal" value="1">
                                <span class="checkmark"></span>
                              </label>
                            </div>
                          </div>
                        </div>

                  <div class="divider"></div>
                  
                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label"> Space Between Save and Cancel : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text" class="form-control txtOnly fsc-input" id="views_Icon_Color"
                        value="{{$general_setting->Save_and_Cancel_between_space}}" name='Save_and_Cancel_between_space'
                        placeholder="Preview">
                    </div>
                  </div>
                  <div class="row-flex2 mb-3 sc-btn">
                    <div class="col-l"><label class="control-label">Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r col-60">
                      <div class="l-row l-r0">
                        <div class="l-col l-n0" style="margin-bottom: 0; width:100%">
                          <div class="button-box">
                            <ul>
                              <li><input class="btn_new_save" class="" type="submit" name="submit" value="Save"></li>
                              <li><a class="btn_new_cancel">Cancel</a></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                

                  </div>
                   <div class="divider"></div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l add-w"> <label class="control-label">Add client -- Size : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r">
                      <div class="l-row color-w">
                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Add_client_Size"
                            name='Add_client_Size' value="{{$general_setting->Add_client_Size}}"
                            placeholder="client Size">
                        </div>

                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Add_client_height"
                            name='Add_client_height' value="{{$general_setting->Add_client_height}}"
                            placeholder="client height">
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l add-w"> <label class="control-label">Add client -- Color : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Add_client_Color" name='Add_client_Color' value="{{$general_setting->Add_client_Color}}"
                        placeholder="client Color">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l add-w"><label class="control-label">Add client -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <a class="add_client">Add
                            Client</a>
                        </div>
                      </div>
                    </div>

                  </div>
                  <div class="row-flex2 mb-3 flex final-box">
                    <div class="col-l add-53">
                      <label class="control-label">Final :</label>
                      <span class="star-required">&nbsp;&nbsp;</span>
                    </div>
                    <div class="col-r add-r">
                      <div class="finel-btn gap-m">
                        <label class="container-checkbox left-lable">
                          <input type="checkbox"  class="check-box" @if($general_setting->addclientfinal == '1') checked="checked" @endif name="addclientfinal" value="1">
                          <span class="checkmark"></span>
                        </label>
                      </div>
                    </div>
                  </div>

                      <div class="divider"></div>
                      <div class="row-flex2 mb-3">
                        <div class="col-l add-w"> <label class="control-label"> Next Button-- Size: <span
                              class="star-required">&nbsp;&nbsp;</span></label></div>
                        <div class="col-r add-r"><input type="text" class="form-control txtOnly fsc-input color-w"
                            id="views_Icon_Color" value="{{$general_setting->Next_Size}}" name='Next_Size'
                            placeholder="Next">
                        </div>
                      </div>

                      <div class="row-flex2 mb-3">
                        <div class="col-l add-w"> <label class="control-label">Next Button -- Color : <span
                              class="star-required">&nbsp;&nbsp;</span></label></div>
                        <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                            id="nextbutton_Color" name='nextbutton_Color' value="{{$general_setting->nextbutton_Color}}"
                            placeholder="client Color">
                        </div>
                      </div>

                     <div class="row-flex2 mb-3 showcolortest">
                          <div class="n-flex">
                            <div class="col-l"><label class="control-label">Next Button -- Color -- Css : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><textarea name="nextbuttoncss"
                                class="m-height" style="max-width: 100% !important;">{{$general_setting->nextbuttoncss}} </textarea>
                            </div>
                          </div>
                        </div>
                      <div class="row-flex2 mb-3">
                        <div class="col-l"><label class="control-label">Next Button -- Preview : <span
                              class="star-required">&nbsp;&nbsp;</span></label></div>
                        <div class="col-r add-r">
                          <div class="l-row">
                            <div class="l-col" style="margin-bottom: 0;">
                              <a class="next_btn" >Next >>></a>
                            </div>
                          </div>
                        </div>

                      </div>
                      <div class="row-flex2 mb-3 flex final-box">
                    <div class="col-l add-53">
                      <label class="control-label">Final :</label>
                      <span class="star-required">&nbsp;&nbsp;</span>
                    </div>
                    <div class="col-r add-r">
                      <div class="finel-btn gap-m">
                        <label class="container-checkbox left-lable">
                          <input type="checkbox"  class="check-box" @if($general_setting->nextfinal == '1') checked="checked" @endif name="nextfinal" value="1">
                          <span class="checkmark"></span>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="divider"></div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l add-w"> <label class="control-label"> Previous Button-- Size: <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="text" class="form-control txtOnly fsc-input color-w"
                        id="views_Icon_Color" value="{{$general_setting->Preview_Size}}" name='Preview_Size'
                        placeholder="Preview">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l add-w"> <label class="control-label">Previous Button -- Color : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="previewbutton_Color" name='previewbutton_Color'
                        value="{{$general_setting->previewbutton_Color}}" placeholder="client Color">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3 showcolortest">
                          <div class="n-flex">
                            <div class="col-l"><label class="control-label">Previous Button -- Color -- Css : <span
                                  class="star-required">&nbsp;&nbsp;</span></label></div>
                            <div class="col-r"><textarea name="previousbuttoncss"
                                class="m-height">{{$general_setting->previousbuttoncss}} </textarea>
                            </div>
                          </div>
                        </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l add-w"><label class="control-label">Previous Button -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <a class="prev_btn" >
                            <<< Previous</a> </div> </div> </div> </div>
                             <div class="row-flex2 mb-3  flex final-box">
                              <div class="col-l add-53">
                                <label class="control-label">Final :</label>
                                <span class="star-required">&nbsp;&nbsp;</span>
                              </div>
                              <div class="col-r add-r">
                                <div class="finel-btn gap-m">
                                  <label class="container-checkbox left-lable">
                                    <input type="checkbox" class="check-box"  @if($general_setting->previewsfinal == '1') checked="checked" @endif name="previewsfinal" value="1">
                                    <span class="checkmark"></span>
                                  </label>
                                </div>
                              </div>
                        </div>
                        <div class="divider"></div>

<div class="row-flex2 mb-3">
  <div class="col-l add-w"> <label class="control-label"> Reset Button-- Size: <span
        class="star-required">&nbsp;&nbsp;</span></label></div>
  <div class="col-r add-r"><input type="text" class="form-control txtOnly fsc-input color-w"
      id="views_Icon_Color" value="{{$general_setting->Reset_Size}}" name='Reset_Size'
      placeholder="Reset">
  </div>
</div>

<div class="row-flex2 mb-3">
  <div class="col-l add-w"> <label class="control-label">Reset Button -- Color : <span
        class="star-required">&nbsp;&nbsp;</span></label></div>
  <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
      id="resetbutton_Color" name='resetbutton_Color'
      value="{{$general_setting->resetbutton_Color}}" placeholder="client Color">
  </div>
</div>

<div class="row-flex2 mb-3">
  <div class="col-l add-w"><label class="control-label">Reset Button -- Preview : <span
        class="star-required">&nbsp;&nbsp;</span></label></div>
  <div class="col-r add-r">
    <div class="l-row">
      <div class="l-col" style="margin-bottom: 0;">
        <a class="reset_btn"
          style="">
           Reset</a> </div> </div> </div> </div> <div class="row-flex2 mb-3 final-box">
            <div class="col-l col-add">
              <label class="control-label">Final :</label>
              <span class="star-required">&nbsp;&nbsp;</span>
            </div>
            <div class="col-r add-r">
              <div class="finel-btn gap-m">
                <label class="container-checkbox">
                  <input type="checkbox" @if($general_setting->resetfinal == '1') checked="checked" @endif name="resetfinal" value="1">
                  <span class="checkmark"></span>
                </label>
              </div>
            </div>
      </div>
      <div class="divider"></div>

               

<div class="row-flex2 mb-3">
  <div class="col-l add-w"> <label class="control-label">Refresh Button -- Color : <span
        class="star-required">&nbsp;&nbsp;</span></label></div>
  <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
      id="Refreshbutton_Color" name='Refreshbutton_Color'
      value="{{$general_setting->Refreshbutton_Color}}" placeholder="client Color">
  </div>
</div>

<div class="row-flex2 mb-3">
  <div class="col-l add-w"><label class="control-label">Refresh Button -- Preview : <span
        class="star-required">&nbsp;&nbsp;</span></label></div>
  <div class="col-r add-r">
    <div class="l-row">
      <div class="l-col" style="margin-bottom: 0;">
        <a class="refresh_btn" style="">
           R</a> 
          </div> 
        </div>
       </div>
       </div>
        <div class="row-flex2 mb-3  final-box">
            <div class="col-l col-add">
              <label class="control-label">Final :</label>
              <span class="star-required">&nbsp;&nbsp;</span>
            </div>
            <div class="col-r add-r">
              <div class="finel-btn gap-m">
                <label class="container-checkbox">
                  <input type="checkbox" @if($general_setting->refreshfinal == '1') checked="checked" @endif name="refreshfinal" value="1">
                  <span class="checkmark"></span>
                </label>
              </div>
            </div>
      </div>


      <div class="divider"></div>



    <div class="row-flex2 mb-3">
      <div class="col-l add-w"> <label class="control-label">Static content Button -- Color : <span
            class="star-required">&nbsp;&nbsp;</span></label></div>
      <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
          id="staticcolor" name='staticcolor'
          value="{{$general_setting->staticcolor}}" placeholder="client Color">
      </div>
    </div>

    <div class="row-flex2 mb-3">
      <div class="col-l add-w"><label class="control-label">Static content Button -- Preview : <span
            class="star-required">&nbsp;&nbsp;</span></label></div>
      <div class="col-r add-r">
        <div class="l-row">
          <div class="l-col" style="margin-bottom: 0;">
            <a class="static_btn"
              style="">
              S</a>
             </div> 
            </div> 
          </div> 
        </div> 
        <div class="row-flex2 mb-3 final-box">
                <div class="col-l col-add">
                  <label class="control-label">Final :</label>
                  <span class="star-required">&nbsp;&nbsp;</span>
                </div>
                <div class="col-r add-r">
                  <div class="finel-btn gap-m">
                    <label class="container-checkbox">
                      <input type="checkbox" @if($general_setting->staticfinal == '1') checked="checked" @endif name="staticfinal" value="1">
                      <span class="checkmark"></span>
                    </label>
                  </div>
                </div>
          </div>


                  <!-- <div class="row mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">Link / Jump --- Size / Color</span></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label">Link / Jump -- Size : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text" class="form-control txtOnly fsc-input" id="Link_jump_to_Size"
                        name='Link_jump_to_Size' value="{{$general_setting->Link_jump_to_Size}}"
                        placeholder="Link jump to Size"></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label">Link / Jump -- Color : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input"
                        id="Link_jump_to_Color" name='Link_jump_to_Color'
                        value="{{$general_setting->Link_jump_to_Color}}" placeholder="Link jump to Color"></div>
                  </div> -->

                </div>
              </div>

              <div class="field_wrapper">
                <dissv class="card-footer">
                  <div class="col-md-12" style="margin-top:1%;">
                    <!-- <div class="col-md-5"></div> -->
                    <div class="col-xs-12">
                      <div class="btn-box">
                        <ul>
                          <li><input class="btn_new_save btn-primary1 b-size" type="submit" name="submit" value="Save"></li>
                          <li><a class="btn_new_cancel c-size" href="{{url('Ganesh-Admin/generalsetting/2/edit')}}">Cancel</a></li>
                        </ul>
                      </div>
               
                    </div>
                  </div>
              </div>

              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="" id="Register"></div>
              </div>
            </form>

          </div>

          <div id="div2" class="col-md-12 n-page">
            <form method="post" action="{{route('generalsettingsecound',$general_setting->id)}}" class="form-horizontal"
              id="content" name="content" enctype="multipart/form-data">
              {{csrf_field()}} {{method_field('POST')}}
              
              <div class="row inner-now1">
                    <div class="col-md-12"><span class="for-title">Pagination (Small Data)</span></div>
                  </div>

              <div class="row-flex page-box first-page-box">
                <div class="col-1 col-m">
                  <div class="row-flex2">
                    <div class="col-l"> <label class="control-label"> <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-w"><div class="dataTables_length" id="example_length"><label class="add-d">Show <select name="example_length" aria-controls="example" class="form-control input-sm input-now"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select> entries</label></div></div>
                  </div>

                </div>
                <div class="col-2 col-g"><div class="col-l col-h"> <label class="control-label show-add">Showing 1 to 10 of 20 entries : </label>
                        </div></div>
                        <div id="customPagination" style="float: right;margin-left: 510px;">
                  <label style="float: left;" for="pageInput">Page: </label>
                  <input type="number" id="pageInput" min="1" value="1" style="width:50px;">
                  <button id="goToPage">Go</button>
                </div>
                <div class="col-3 col-d"><div class="dataTables_paginate paging_input page-now" id="example_paginate">
                          
                          <ul class="pagination"><li class="paginate_button first disabled" id="example_first"><a href="#" aria-controls="example" data-dt-idx="0" tabindex="0">First</a></li><li class="paginate_button previous disabled" id="example_previous"><a href="#" aria-controls="example" data-dt-idx="1" tabindex="0">Previous</a></li><li class="paginate_button active"><a href="#" aria-controls="example" data-dt-idx="2" tabindex="0">1</a></li><li class="paginate_button "><a href="#" aria-controls="example" data-dt-idx="3" tabindex="0">2</a></li><li class="paginate_button next" id="example_next"><a href="#" aria-controls="example" data-dt-idx="4" tabindex="0">Next</a></li><li class="paginate_button last" id="example_last"><a href="#" aria-controls="example" data-dt-idx="5" tabindex="0">Last</a></li></ul>
                        </div></div>
              </div>
              <div class="row inner-now1"><br /><br />
                <div class="col-md-12"><span class="for-title">Pagination Second (Big Data)</span></div>
              </div>

              <div class="row-flex page-box  sec-page-box">
                <div class="col-1 col-m">
                  <div class="row-flex2">
                    <div class="col-l"> <label class="control-label"> <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-w">
                      <div class="dataTables_length" id="example_length"><label class="add-d">Show <select
                            name="example_length" aria-controls="example" class="form-control input-sm input-now">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                          </select> entries</label></div>
                    </div>

                  </div>

                </div>
                <div class="col-2 col-g">
                  <div class="col-l col-h"> <label class="control-label show-add">Showing 1 to 10 of 20 entries : </label>
                  </div>
                </div>
                <div id="customPagination" style="float: right;margin-top: 23px;margin-right: 11px;">
                  <label style="float: left;" for="pageInput">Page: </label>
                  <input type="number" id="pageInput" min="1" value="1" style="width:50px;">
                  <button id="goToPage">Go</button>
                </div>
                <div class="col-3 col-d">
                  <div class="dataTables_paginate paging_input page-now" id="example_paginate">
                  <ul class="pagination">
                  <li class="paginate_button page-item first" id="tableFirst"><a href="#" class="page-link"><<</a></li>
                    <li class="paginate_button page-item"><a href="#" class="page-link">1</a></li>
                    <li class="paginate_button page-item"><a href="#" class="page-link">2</a></li>
                    <li class="paginate_button page-item"><a href="#" class="page-link">3</a></li>
                    <li class="paginate_button page-item next" id="tableNext"><a href="#" class="page-link">>></a></li>
                </ul>
                  </div>
                </div>

              </div>
              <div class="row inner-now1"><br /><br />
                <div class="col-md-12"><span class="for-title"> Data Table Sample</span></div>
              </div>
              <div class="row-flex data-table">
                <div class="col-1">
                  <div class="row-flex2 mb-4 al-center">
                    <div class="col-l w-40"> <label class="control-label mb-t">No: <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r col-top w-60">
                      <div class="top-l1 ">
                        <label class="control-label add-l">Width <span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="Number_width" name='Number_width'
                          value="{{$general_setting->Number_width}}" placeholder="w"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Height<span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="Number_height"
                          name='Number_height' value="{{$general_setting->Number_height}}" placeholder="h"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Align<span class="star-required"></span></label>
                        <select class="form-control txtOnly fsc-input" id="Number" name="Number_Alignment">
                          <option value="right" {{$general_setting->Number_Alignment == 'right' ? 'selected' : ''}}>R
                          </option>
                          <option value="left" {{$general_setting->Number_Alignment == 'left' ? 'selected' : ''}}>L
                          </option>
                          <option value="center" {{$general_setting->Number_Alignment == 'center' ? 'selected' : ''}}>C
                          </option>
                          <!-- Add more options if needed -->
                        </select></div>

                    </div>
                  </div>

                  <div class="row-flex2 mb-4 al-center">
                    <div class="col-l w-40"> <label class="control-label mb-t"> Telephone No : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r col-top w-60">
                      <div class="top-l1">
                        <label class="control-label add-l">Width <span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="NTelephone_widthumber"
                          name='Telephone_width' value="{{$general_setting->Telephone_width}}" placeholder="w"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Height<span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="Telephone_height"
                          name='Telephone_height' value="{{$general_setting->Telephone_height}}" placeholder="h"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Align<span class="star-required"></span></label>
                        <select class="form-control txtOnly fsc-input" id="Telephone_Alignment"
                          name="Telephone_Alignment">
                          <option value="right" {{$general_setting->Telephone_Alignment == 'right' ? 'selected' : ''}}>R
                          </option>
                          <option value="left" {{$general_setting->Telephone_Alignment == 'left' ? 'selected' : ''}}>L
                          </option>
                          <option value="center"
                            {{$general_setting->clienTelephone_Alignmentt_Alignment == 'center' ? 'selected' : ''}}>C
                          </option>
                          <!-- Add more options if needed -->
                        </select></div>
                    </div>
                  </div>

                                    <!-- <div class="row-flex2 mb-4">
                    <div class="col-l">
                      <label class="control-label">With Alignment: <span class="star-required">&nbsp;&nbsp;</span></label>
                    </div>
                    <div class="col-r">
                      <select class="form-control txtOnly fsc-input" id="Width_Alignment" name='Width_Alignment'>
                        <option value="Right">Right</option>
                        <option value="Left">Left</option>
                        <option value="Center">Center</option>
                      
                      </select>
                    </div>
                  </div> -->

                </div>
                <div class="col-1">
                  <div class="row-flex2 mb-4 al-center">
                    <div class="col-l w-40"> <label class="control-label mb-t">Client ID : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r col-top w-60">
                      <div class="top-l1">
                        <label class="control-label add-l">Width <span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="client_width" name='client_width'
                          value="{{$general_setting->client_width}}" placeholder="w"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Height<span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="client_height"
                          name='client_height' value="{{$general_setting->client_height}}" placeholder="h"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Align<span class="star-required"></span></label>
                        <select class="form-control txtOnly fsc-input" id="client_Alignment" name="client_Alignment">
                          <option value="right" {{$general_setting->client_Alignment == 'right' ? 'selected' : ''}}>R
                          </option>
                          <option value="left" {{$general_setting->client_Alignment == 'left' ? 'selected' : ''}}>L
                          </option>
                          <option value="center" {{$general_setting->client_Alignment == 'center' ? 'selected' : ''}}>C
                          </option>
                          <!-- Add more options if needed -->
                        </select></div>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4 al-center">
                    <div class="col-l w-40"> <label class="control-label mb-t">Email Id : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r col-top w-60">
                      <div class="top-l1">
                        <label class="control-label add-l">Width<span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="email_width" name='email_width'
                          value="{{$general_setting->email_width}}" placeholder="w"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Height<span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="email_height" name='email_height'
                          value="{{$general_setting->email_height}}" placeholder="h"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Align<span class="star-required"></span></label>
                        <select class="form-control txtOnly fsc-input" id="email_Alignment" name="email_Alignment">
                          <option value="right" {{$general_setting->email_Alignment == 'right' ? 'selected' : ''}}>R
                          </option>
                          <option value="left" {{$general_setting->email_Alignment == 'left' ? 'selected' : ''}}>L
                          </option>
                          <option value="center" {{$general_setting->email_Alignment == 'center' ? 'selected' : ''}}>C
                          </option>
                          <!-- Add more options if needed -->
                        </select></div>
                    </div>
                  </div>



                </div>
                <div class="col-1">

                  <div class="row-flex2 mb-4 al-center">
                    <div class="col-l w-40"> <label class="control-label mb-t">Date : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r col-top w-60">
                      <div class="top-l1 ">
                        <label class="control-label add-l">Width <span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="date_width" name='date_width'
                          value="{{$general_setting->date_width}}" placeholder="w"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Height<span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="date_height" name='date_height'
                          value="{{$general_setting->date_height}}" placeholder="h"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Align<span class="star-required"></span></label>
                        <select class="form-control txtOnly fsc-input" id="Number" name="date_Alignment">
                          <option value="right" {{$general_setting->date_Alignment == 'right' ? 'selected' : ''}}>R
                          </option>
                          <option value="left" {{$general_setting->date_Alignment == 'left' ? 'selected' : ''}}>L
                          </option>
                          <option value="center" {{$general_setting->date_Alignment == 'center' ? 'selected' : ''}}>C
                          </option>
                          <!-- Add more options if needed -->
                        </select></div>
                    </div>
                  </div>




                  <div class="row-flex2 mb-4 al-center">
                    <div class="col-l w-40">
                      <label class="control-label mb-t">Action : <span class="star-required">&nbsp;&nbsp;</span></label>
                    </div>
                    <div class="col-r col-top w-60">
                      <div class="top-l1 ">
                        <label class="control-label add-l">Width <span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="action_width" name='action_width'
                          value="{{$general_setting->action_width}}" placeholder="w"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Height<span class="star-required"></span></label>
                        <input type="text" class="form-control txtOnly fsc-input" id="action_height"
                          name='action_height' value="{{$general_setting->action_height}}" placeholder="h"></div>

                      <div class="top-l1">
                        <label class="control-label add-l">Align<span class="star-required"></span></label>
                        <select class="form-control txtOnly fsc-input" id="action_Alignment" name="action_Alignment">
                          <option value="right" {{$general_setting->action_Alignment == 'right' ? 'selected' : ''}}>R
                          </option>
                          <option value="left" {{$general_setting->action_Alignment == 'left' ? 'selected' : ''}}>L
                          </option>
                          <option value="center" {{$general_setting->action_Alignment == 'center' ? 'selected' : ''}}>C
                          </option>
                          <!-- Add more options if needed -->
                        </select></div>
                    </div>
                  </div>

                </div>
              </div>

              <div class="col-md-12" style="padding:0 ">
                <div class="col-md">
                  <div class="row-flex2 mb-3 col-f">
                    <div class="n-flex">
                      <div class="col-l col-m note-label"><label class="control-label">Note : <span
                            class="star-required">&nbsp;&nbsp;</span></label></div>
                      <div class="col-r note-text col-100"><textarea class="m-height w-90" name="tablenote"> {{$general_setting->tablenote}}</textarea>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-12" style="padding: 0;">

                @if ( session()->has('success') )
                <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                @endif
                @if ( session()->has('error') )
                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                @endif
                <div class="table-responsive">
                  <table class="table table-hover table-bordered" id="example">
                    <thead>
                      <tr>
                        <th
                          style="width:<?php echo  $general_setting->Number_width;?>; height:<?php echo  $general_setting->Number_height;?>;">
                          No</th>

                        <th
                          style="width:<?php echo  $general_setting->client_width;?>; height:<?php echo  $general_setting->client_height;?>;">
                          Client ID </th>

                        <th
                          style="width:<?php echo  $general_setting->date_width;?>; height:<?php echo  $general_setting->date_height;?>;">
                          Date </th>

                        <th
                          style="width:<?php echo  $general_setting->Telephone_width;?>; height:<?php echo  $general_setting->Telephone_height;?>;">
                          Telephone No </th>

                        <th
                          style="width:<?php echo  $general_setting->email_width;?>; height:<?php echo  $general_setting->email_height;?>;">
                          Email Id </th>

                        <th
                          style="width:<?php echo  $general_setting->action_width;?>; height:<?php echo  $general_setting->action_height;?>;">
                          Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      

                      <tr>
                        <td style="text-align:<?php echo  $general_setting->Number_Alignment ;?>;">
                          1 </td>
                        <td style="text-align:<?php echo  $general_setting->client_Alignment;?>;">
                          XX-330-1</td>
                           <td style="text-align:<?php echo  $general_setting->date_Alignment ;?>;">
                          MM/DD/YYYY</td>
                        <td style="text-align:<?php echo  $general_setting->Telephone_Alignment ;?>;">
                        (770) 270-5597</td>
                       
                        <td style="text-align:<?php echo  $general_setting->email_Alignment;?>;">
                          bvijay@financialservicecenter.net</td>
                        <td style="text-align:<?php echo  $general_setting->action_Alignment ;?>;">
                          Action</td>
                      </tr>



                    </tbody>
                  </table>
                </div>
              </div>
              <div class="field_wrapper">
                <dissv class="card-footer">
                  <div class="col-md-12" style="margin-top:2%;">
                    <!-- <div class="col-md-5"></div> -->
                    <div class="col-md-12">
                      <div class="row" style="justify-content: center; display: flex;">
                        <div class="col-xs-2" style="width: 100px;">
                          <input class="btn_new_save btn-primary1 b-size" type="submit" name="submit" value="Save">
                        </div>
                        <div class="col-xs-2" style="width:100px;">
                          <a class="btn_new_cancel c-size" href="{{url('Ganesh-Admin/generalsetting/2/edit')}}">Cancel</a>
                        </div>

                      </div>
                    </div>
                  </div>
              </div>

              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="" id="Register"></div>
              </div>
            </form>

          </div>

          <div id="div3" class="col-md-12 last">
            <form method="post" action="{{route('generalsetting.update',$general_setting->id)}}" class="form-horizontal"
              id="content" name="content" enctype="multipart/form-data">
              {{csrf_field()}} {{method_field('PATCH')}}
              <div class="row-flex">
                <div class="col-1">
                  <div class="row mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">Format ( USA )</span></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Date ( USA ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="type" class="form-control txtOnly fsc-input bg1" value="MM/DD/YYYY"
                        id="dateformate" name='dateformate' placeholder="dateformate"></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Amount ( USA ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text" class="form-control txtOnly fsc-input bg1" id="Amount"
                        value="{{$general_setting->Amount}}" name='Amount' placeholder="0.00" min="0"></div>
                  </div>


                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Zip Code ( USA ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="number" class="form-control txtOnly fsc-input bg1 arrow-remove"
                        id="Zip_Code_Format" name='Zip_Code_Format' value="{{$general_setting->Zip_Code_Format}}"
                        placeholder="Zip Code" min="0"></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Telephone ( USA ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text" class="form-control txtOnly fsc-input bg1"
                        id="Telephone_Format" value="{{$general_setting->Telephone_Format}}" name='Telephone_Format'
                        placeholder="Telephone"></div>
                  </div>

                  <div class="row-flex2 mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">Format ( INDIA )</span></div>
                  </div>

                
                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Date ( IND ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="type" class="form-control txtOnly fsc-input bg1" value="DD/MM/YYYY"
                        id="dateformate_ind" name='dateformate_ind' placeholder="dateformate"></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Amount ( IND ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text" class="form-control txtOnly fsc-input bg1" id="Amount_ind"
                        value="{{$general_setting->Amount_ind}}" name='Amount_ind' placeholder="0.00" min="0"></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Zip Code ( IND ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="number" class="form-control txtOnly fsc-input bg1 arrow-remove"
                        id="Zip_Code_Format_ind" name='Zip_Code_Format_ind'
                        value="{{$general_setting->Zip_Code_Format_ind}}" placeholder="Zip Code" min="0"></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Telephone ( IND ) : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="text" class="form-control txtOnly fsc-input bg1"
                        id="Telephone_Format_ind" value="{{$general_setting->Telephone_Format_ind}}"
                        name='Telephone_Format_ind' placeholder="Telephone"></div>
                  </div>

                  <div class="row-flex2 mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">General Format </span></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Type of Calendar : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input name="effective_date_date" value="" maxlength="10" type="text" placeholder=""
                        id="effective_date_sharholder" class="txtOnly form-control effective_date_sharholder"></div>
                  </div>

                </div>
                <div class="col-2">

                  <div class="row mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title bg-n"> Color </span></div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Planning : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
                        id="Work_Status_ColorPlaning" name='Work_Status_ColorPlaning'
                        value="{{$general_setting->Work_Status_ColorPlaning}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Send : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningsend" name='Work_Status_ColorPlaningsend'
                        value="{{$general_setting->Work_Status_ColorPlaningsend}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Received : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningreceived" name='Work_Status_ColorPlaningreceived'
                        value="{{$general_setting->Work_Status_ColorPlaningreceived}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Under Process : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningunder_process" name='Work_Status_ColorPlaningunder_process'
                        value="{{$general_setting->Work_Status_ColorPlaningunder_process}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Waiting : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningwaiting" name='Work_Status_ColorPlaningwaiting'
                        value="{{$general_setting->Work_Status_ColorPlaningwaiting}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Done : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Status_ColorPlaningwaitingdone" name='Work_Status_ColorPlaningwaitingdone'
                        value="{{$general_setting->Work_Status_ColorPlaningwaitingdone}}" placeholder="Work Status ColorPlaning">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- On Hold : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
                        id="Work_Status_ColorOn_Hold" name="Work_Status_ColorOn_Hold"
                        value="{{$general_setting->Work_Status_ColorOn_Hold}}" placeholder="Work Status ColorOn Hold">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Work Allocated : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
                        id="Work_Status_ColorWork_Alocated" name='Work_Status_ColorWork_Alocated'
                        value="{{$general_setting->Work_Status_ColorWork_Alocated}}"
                        placeholder="Work Status ColorWork Alocated">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Work U/P : <span
                          class="star-required">&nbsp;&nbsp;</span></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
                        id="Work_Status_ColorWork_U_P" name='Work_Status_ColorWork_U_P'
                        value="{{$general_setting->Work_Status_ColorWork_U_P}}" placeholder="Work Status ColorWork U/P">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"> <label class="control-label">Work Status -- Correction : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
                        id="Work_Status_ColorCorrection" name='Work_Status_ColorCorrection'
                        value="{{$general_setting->Work_Status_ColorCorrection}}"
                        placeholder="Work Status ColorCorrection">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Ready For Final Check : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
                        id="Work_Status_ColorReady_fro_Final_Check" name='Work_Status_ColorReady_fro_Final_Check'
                        value="{{$general_setting->Work_Status_ColorReady_fro_Final_Check}}"
                        placeholder="Work Status ColorReady fro Final Check">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Status -- Live Successfully : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
                        id="Work_Status_ColorLive_Successfully" name='Work_Status_ColorLive_Successfully'
                        value="{{$general_setting->Work_Status_ColorLive_Successfully}}"
                        placeholder="Work Status ColorLive Successfully ">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Priority -- Code Regular : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
                        id="Work_Priority_Color_CodeRegular" name='Work_Priority_Color_CodeRegular'
                        value="{{$general_setting->Work_Priority_Color_CodeRegular}}"
                        placeholder="Work Priority Color CodeRegular">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Priority -- Code Urgent : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_Priority_Color_CodeUregent" name='Work_Priority_Color_CodeUregent'
                        value="{{$general_setting->Work_Priority_Color_CodeUregent}}"
                        placeholder="Work Priority Color CodeUregent">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Work Priority -- Code Very Urgent : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w"
                        id="Work_Priority_Color_CodeVery_Urgent" name='Work_Priority_Color_CodeVery_Urgent'
                        value="{{$general_setting->Work_Priority_Color_CodeVery_Urgent}}"
                        placeholder="Work Priority Color CodeVery Urgent">
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l add-w"><label class="control-label">Expired : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r add-r"><input type="color" class="form-control txtOnly fsc-input color-w padd"
                        id="Work_expired_Color_CodeVery_Urgent" name='Work_expired_Color_CodeVery_Urgent'
                        value="{{$general_setting->workexpired}}"
                        placeholder="Expired">
                    </div>
                  </div>

                </div>

                <div class="col-3">
                  <div class="row mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">Button -- Size / Color</span></div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Save Button -- Size : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Save_ButtoN_Size"
                            name='Save_ButtoN_Size' value="{{$general_setting->Save_ButtoN_Size}}"
                            placeholder="Save ButtoN Size">
                        </div>

                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Save_ButtoN_Size"
                            name='Save_ButtoN_height' value="{{$general_setting->Save_ButtoN_height}}"
                            placeholder="Save ButtoN Size">
                        </div>
                      </div>
                    </div>

                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Save Button -- Color : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input" id="Save_Button_Color"
                        name='Save_Button_Color' value="{{$general_setting->Save_Button_Color}}"
                        placeholder="Save Button Color">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Save Button -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <input class="bg-4 btn-primary1 b-size mb-0 mb-g"
                            style=" background:<?php echo  $general_setting->Save_Button_Color ;?>" type="submit"
                            name="submit" value="Save">
                        </div>
                      </div>
                    </div>

                  </div>

                  <div class="divider"></div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"> <label class="control-label">Cancel Button -- Size : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Cancel_Button_Size"
                            name='Cancel_Button_Size' value="{{$general_setting->Cancel_Button_Size}}"
                            placeholder="Cancel Button Size">
                        </div>

                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Cancel_Button_Size"
                            name='Cancel_Button_height' value="{{$general_setting->Cancel_Button_height}}"
                            placeholder="Cancel Button Size">
                        </div>
                      </div>

                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"> <label class="control-label">Cancel Button -- Color : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input"
                        id="Cancel_Button_Color" value="{{$general_setting->Cancel_Button_Color}}"
                        name='Cancel_Button_Color' placeholder="Cancel Button Size">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Cancel Button -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <a class="bg-3 c-size mb-0 mb-g"
                            style="background:<?php echo  $general_setting->Cancel_Button_Color ;?>">Cancel</a>
                        </div>
                      </div>
                    </div>

                  </div>

                  <div class="divider"></div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label">Send Button -- Size : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Send_Button_Size"
                            name='Send_Button_Size' value="{{$general_setting->Send_Button_Size}}"
                            placeholder="Send Button Size">
                        </div>

                        <div class="l-col">
                          <input type="text" class="form-control txtOnly fsc-input" id="Send_Button_Size"
                            name='Send_Button_height' value="{{$general_setting->Send_Button_height}}"
                            placeholder="Send Button Size">
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label">Send Button -- Color : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input" id="Send_Button_Color"
                        name='Send_Button_Color' value="{{$general_setting->Send_Button_Color}}"
                        placeholder="Send Button Color">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Send Button -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <a class="bg-2 c-size mb-0 mb-g"
                            style="background:<?php echo  $general_setting->Send_Button_Color ;?>">Send</a>
                        </div>
                      </div>
                    </div>

                  </div>

                  <div class="divider"></div>

                  <div class="row mb-4" style="text-align: center;">
                    <div class="col-md-12"><span class="for-title">Icon -- color</span></div>
                  </div>



                  <div class="row-flex2 mb-4">
                    <div class="col-l"><label class="control-label">Edit Icon -- Color : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input" id="Edit_icon_Color"
                        name='Edit_icon_Color' value="{{$general_setting->Edit_icon_Color}}"
                        placeholder="Edit Icon Color">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Edit Icon -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <a class="btn-action btn-view-edit mb-g"><i class="fa fa-edit"
                              style="color:<?php echo  $general_setting->Edit_icon_Color ;?>"></i></a>
                        </div>
                      </div>
                    </div>

                  </div>

                  <div class="divider"></div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label">Delete Icon -- Color: <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input  color-w " id="Delete_Icon_Color"
                        value="{{$general_setting->Delete_Icon_Color}}" name='Delete_Icon_Color'
                        placeholder="Delete Icon Color">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">Delete Icon -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <a class="btn-action btn-delete mb-g" href=""><i class="fa fa-trash"
                              style="color:<?php echo  $general_setting->Delete_Icon_Color ;?>"></i></a>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="divider"></div>

                  <div class="row-flex2 mb-4">
                    <div class="col-l"> <label class="control-label">View Icon -- Color: <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r"><input type="color" class="form-control txtOnly fsc-input color-w" id="views_Icon_Color"
                        value="{{$general_setting->views_Icon_Color}}" name='views_Icon_Color'
                        placeholder="Edit_icon_Color">
                    </div>
                  </div>

                  <div class="row-flex2 mb-3">
                    <div class="col-l"><label class="control-label">View Icon -- Preview : <span
                          class="star-required">&nbsp;&nbsp;</span></label></div>
                    <div class="col-r">
                      <div class="l-row">
                        <div class="l-col" style="margin-bottom: 0;">
                          <a class="view-btn"><i class="fa fa-eye" aria-hidden="true"
                              style="color:<?php echo  $general_setting->views_Icon_Color ;?>"></i></a>
                        </div>
                      </div>
                    </div>
                  </div>

                  


                </div>
              </div>

              <div class="field_wrapper">
                <dissv class="card-footer">
                  <div class="col-md-12" style="margin-top:1%;">
                  
                    <div class="col-md-12">
                      <div class="row" style="justify-content: center; display: flex;">
                        <div class="col-xs-2" style="width: 100px;">
                          <input class="btn_new_save btn-primary1 b-size" type="submit" name="submit" value="Save">
                        </div>
                        <div class="col-xs-2" style="width:100px;">
                          <a class="btn_new_cancel c-size" href="{{url('Ganesh-Admin/generalsetting/2/edit')}}">Cancel</a>
                        </div>

                      </div>
                    </div>
                  </div>
              </div>



              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="" id="Register"></div>
              </div>
            </form>

          </div>

          <div class="field_wrapper field-sect PN-btn">
            <button id="prev" class="prev_btn"><<< Previous</button>
            <!-- <button id="next">Next >></button> -->
            <a href="#" id="next" class="next_btn">Next >>></a>          
          </div>

          <!-- <div class="field_wrapper field-sect">
            
          </div> -->

        </div>
      </div>
    </div>
  </section>

  <!-- Date (USA) Modal Start -->
<div class="modal fade reqFormat" id="basicModal4" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="border-bottom: 2px solid #397a10 !important;">
          <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000000;">
              Requirement
              </h4>
              <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
        </div>
        <div class="modal-body" style="padding:0px !important; width:100%;">
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Alignment ( USA ) :</label></div>
            <div class="col-r">
            <select class="form-control bg1" id="usa_date_Alignment" name="usa_date_Alignment">
                  <option value="right" {{$general_setting->usa_date_Alignment == 'right' ? 'selected' : ''}}>Right
                  </option>
                  <option value="left" {{$general_setting->usa_date_Alignment == 'left' ? 'selected' : ''}} >Left
                  </option>
                  <option value="center" {{$general_setting->usa_date_Alignment == 'center' ? 'selected' : ''}}>Center
                  </option>
                  <!-- Add more date formats as needed -->
              </select>
              
            </div>
          </div>
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Note :</label></div>
            <div class="col-r">
              
              <input type="text"  class="form-control noteReq" id="usa_date_note" name="usa_date_note" value="{{$general_setting->usa_date_note}}" placeholder="Require date Formate">
            </div>
          </div>
        </div>
        <div class="modal-footer" style="text-align:center;">    
          <div class="button-box">
            <ul>
              <li>
                <input class="btn_new_save btn-primary1 b-size" id="saveButton" type="submit" name="submit" value="Save">
              </li>
              <li>
                <button type="button" style="border:1px solid;" class="btn btn-secondary btn_new_cancel b-size" data-dismiss="modal">Cancel</button>
              </li>
            </ul>
          </div>
        </div>
      </div>
  </div>
</div>
<!-- Date (USA) Modal End -->

<!--Amount (USA) Model Start-->
<div class="modal fade reqFormat" id="amountModal4" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="/* background:#038ee0; */border-bottom: 2px solid #397a10 !important;">

          <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000000;">Requirement

            
            </h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

              <span aria-hidden="true">&times;</span>

            </button>

        </div>
        <div class="modal-body" style="padding:0px !important;">
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Alignment ( USA ) :</label></div>
            <div class="col-r">
              <select class="form-control bg1" id="usa_Amount_Alignment" name="usa_Amount_Alignment">
              <option value="right" {{$general_setting->usa_Amount_Alignment == 'right' ? 'selected' : ''}}>Right
                  </option>
                  <option value="left" {{$general_setting->usa_Amount_Alignment == 'left' ? 'selected' : ''}} >Left
                  </option>
                  <option value="center" {{$general_setting->usa_Amount_Alignment == 'center' ? 'selected' : ''}}>Center
                  </option>
                  <!-- Add more date formats as needed -->
              </select>
            </div>
          </div>
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Note :</label></div>
            <div class="col-r"><input type="text"   class="form-control noteReq" id="usa_Amount_note" name="usa_Amount_note" value="{{$general_setting->usa_Amount_note}}" placeholder="Require date Formate">
            </div>
          </div>
        </div>
        <div class="modal-footer" style="text-align:center;">    
            <div class="button-box">
              <ul>
                <li>
                  <input class="btn_new_save btn-primary1 b-size" id="saveButtonamount" type="submit" name="submit" value="Save">
                </li>
                <li>
                  <button type="button" style="border:1px solid;" class="btn btn-secondary btn_new_cancel  b-size" data-dismiss="modal">Cancel</button>
                  
                  </li>
                </ul>
              </div>  

        </div>
      </div>
  </div>
</div>
<!--Amount (USA) Model End-->

<!--Zip Code ( USA ) Model Start-->
<div class="modal fade reqFormat" id="zipModal4" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="/* background:#038ee0; */border-bottom: 2px solid #397a10 !important;">

          <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000000;">Requirement

            
            </h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

              <span aria-hidden="true">&times;</span>

            </button>

        </div>
        <div class="modal-body" style="padding:0px !important;">
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Alignment ( USA ) :</label></div>
            <div class="col-r">
              <select class="form-control bg1" id="usa_ZipCode_Alignment" name="usa_ZipCode_Alignment">
                  <option value="right" {{$general_setting->usa_ZipCode_Alignment == 'right' ? 'selected' : ''}}>Right
                  </option>
                  <option value="left" {{$general_setting->usa_ZipCode_Alignment == 'left' ? 'selected' : ''}} >Left
                  </option>
                  <option value="center" {{$general_setting->usa_ZipCode_Alignment == 'center' ? 'selected' : ''}}>Center
                  </option>
                  <!-- Add more date formats as needed -->
              </select>
            </div>
          </div>
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Note :</label></div>
            <div class="col-r"><input type="text"  class="form-control noteReq" id="usa_ZipCode_note" name="usa_ZipCode_note" value="{{$general_setting->usa_ZipCode_note}}" placeholder="Require date Formate">
            </div>
          </div>
        </div>
        <div class="modal-footer" style="text-align:center;">    
            <div class="button-box">
              <ul>
                <li>
                  <input class="btn_new_save btn-primary1 b-size" id="saveButtonzipcode" type="submit" name="submit" value="Save">
                </li>
                <li>
                  <button type="button" style="border:1px solid;" class="btn btn-secondary btn_new_cancel  b-size" data-dismiss="modal">Cancel</button>
                  
                  </li>
                </ul>
              </div>  

        </div>
      </div>
  </div>
</div>
<!-- Zip Code ( USA ) Model End-->

<!--Telephone ( USA ) Model Start-->
<div class="modal fade reqFormat" id="teleModal4" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="/* background:#038ee0; */border-bottom: 2px solid #397a10 !important;">

          <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000000;">Requirement

            
            </h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

              <span aria-hidden="true">&times;</span>

            </button>

        </div>
        <div class="modal-body" style="padding:0px !important;">
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Alignment ( USA ) :</label></div>
            <div class="col-r">
              <select class="form-control bg1" id="usa_Telephone_Alignment" name="usa_Telephone_Alignment">
              <option value="right" {{$general_setting->usa_Telephone_Alignment == 'right' ? 'selected' : ''}}>Right
                  </option>
                  <option value="left" {{$general_setting->usa_Telephone_Alignment == 'left' ? 'selected' : ''}} >Left
                  </option>
                  <option value="center" {{$general_setting->usa_Telephone_Alignment == 'center' ? 'selected' : ''}}>Center
                  </option>
                  <!-- Add more date formats as needed -->
              </select>
            </div>
          </div>
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Note :</label></div>
            <div class="col-r"><input type="text"  class="form-control noteReq" id="usa_Telephone_note" name="usa_Telephone_note" value="{{$general_setting->usa_Telephone_note}}" placeholder="Require date Formate">
            </div>
          </div>
        </div>
        <div class="modal-footer" style="text-align:center;">    
            <div class="button-box">
              <ul>
                <li>
                  <input class="btn_new_save btn-primary1 b-size" id="saveButtonTelephone" type="submit" name="submit" value="Save">
                </li>
                <li>
                  <button type="button" style="border:1px solid;" class="btn btn-secondary btn_new_cancel b-size" data-dismiss="modal">Cancel</button>
                  
                  </li>
                </ul>
              </div>  

        </div>
      </div>
  </div>
</div>
<!-- Telephone ( USA ) Model End-->

<!--Date ( IND ) Model Start-->
<div class="modal fade reqFormat" id="date_indModal4" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="/* background:#038ee0; */border-bottom: 2px solid #397a10 !important;">

          <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000000;">Requirement

            
            </h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

              <span aria-hidden="true">&times;</span>

            </button>

        </div>
        <div class="modal-body" style="padding:0px !important;">
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Alignment ( IND ) :</label></div>
            <div class="col-r">
              <select class="form-control bg1" id="ind_date_Alignment" name="ind_date_Alignment">
              <option value="right" {{$general_setting->ind_date_Alignment == 'right' ? 'selected' : ''}}>Right
                  </option>
                  <option value="left" {{$general_setting->ind_date_Alignment == 'left' ? 'selected' : ''}} >Left
                  </option>
                  <option value="center" {{$general_setting->ind_date_Alignment == 'center' ? 'selected' : ''}}>Center
                  </option>
                  <!-- Add more date formats as needed -->
              </select>
            </div>
          </div>
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Note :</label></div>
            <div class="col-r"><input type="text"  class="form-control noteReq" id="ind_date_note" name="ind_date_note" value="{{$general_setting->ind_date_note}}" placeholder="Require date Formate">
            </div>
          </div>
        </div>
        <div class="modal-footer" style="text-align:center;">    
            <div class="button-box">
              <ul>
                <li>
                  <input class="btn_new_save btn-primary1 b-size" id="saveButtonind" type="submit" name="submit" value="Save">
                </li>
                <li>
                  <button type="button" style="border:1px solid;" class="btn btn-secondary btn_new_cancel b-size" data-dismiss="modal">Cancel</button>
                  
                  </li>
                </ul>
              </div>  

        </div>
      </div>
  </div>
</div>
<!--Date ( IND ) Model End-->

<!--Amount ( IND ) Model Start-->
<div class="modal fade reqFormat" id="amount_indModal4" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="/* background:#038ee0; */border-bottom: 2px solid #397a10 !important;">

          <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000000;">Requirement

            
            </h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

              <span aria-hidden="true">&times;</span>

            </button>

        </div>
        <div class="modal-body" style="padding:0px !important;">
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Alignment ( IND ) :</label></div>
            <div class="col-r">
              <select class="form-control bg1" id="ind_Amount_Alignment" name="ind_Amount_Alignment">
              <option value="right" {{$general_setting->ind_Amount_Alignment == 'right' ? 'selected' : ''}}>Right
                  </option>
                  <option value="left" {{$general_setting->ind_Amount_Alignment == 'left' ? 'selected' : ''}} >Left
                  </option>
                  <option value="center" {{$general_setting->ind_Amount_Alignment == 'center' ? 'selected' : ''}}>Center
                  </option>
                  <!-- Add more date formats as needed -->
              </select>
            </div>
          </div>
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Note :</label></div>
            <div class="col-r"><input type="text"  class="form-control noteReq" id="ind_Amount_note" name="ind_Amount_note" value="{{$general_setting->ind_Amount_note}}" placeholder="Require date Formate">
            </div>
          </div>
        </div>
        <div class="modal-footer" style="text-align:center;">    
            <div class="button-box">
              <ul>
                <li>
                  <input class="btn_new_save btn-primary1 b-size" id="saveButtonindamount" type="submit" name="submit" value="Save">
                </li>
                <li>
                  <button type="button" style="border:1px solid;" class="btn btn-secondary btn_new_cancel b-size" data-dismiss="modal">Cancel</button>
                  
                  </li>
                </ul>
              </div>  

        </div>
      </div>
  </div>
</div>
<!--Amount ( IND ) Model End-->

<!--Zip Code ( IND ) Model Start-->
<div class="modal fade reqFormat" id="zip_indModal4" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="/* background:#038ee0; */border-bottom: 2px solid #397a10 !important;">

          <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000000;">Requirement

            
            </h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

              <span aria-hidden="true">&times;</span>

            </button>

        </div>
        <div class="modal-body" style="padding:0px !important;">
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Alignment ( IND ) :</label></div>
            <div class="col-r">
              <select class="form-control bg1" id="ind_ZipCode_Alignment" name="ind_ZipCode_Alignment">
              <option value="right" {{$general_setting->ind_ZipCode_Alignment == 'right' ? 'selected' : ''}}>Right
                  </option>
                  <option value="left" {{$general_setting->ind_ZipCode_Alignment == 'left' ? 'selected' : ''}} >Left
                  </option>
                  <option value="center" {{$general_setting->ind_ZipCode_Alignment == 'center' ? 'selected' : ''}}>Center
                  </option>
                  <!-- Add more date formats as needed -->
              </select>
            </div>
          </div>
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Note : </label></div>
            <div class="col-r"><input type="text" class="form-control noteReq"  id="ind_ZipCode_note" name="ind_ZipCode_note" value="{{$general_setting->ind_ZipCode_note}}" placeholder="Require date Formate">
            </div>
          </div>
        </div>
        <div class="modal-footer" style="text-align:center;">    
            <div class="button-box">
              <ul>
                <li>
                  <input class="btn_new_save btn-primary1 b-size" id="saveButtonindzipcode"  type="submit" name="submit" value="Save">
                </li>
                <li>
                  <button type="button" style="border:1px solid;" class="btn btn-secondary btn_new_cancel b-size" data-dismiss="modal">Cancel</button>
                  
                  </li>
                </ul>
              </div>  

        </div>
      </div>
  </div>
</div>
<!--Zip Code ( IND ) Model End-->

<!--Telephone ( IND ) Model Start-->

<div class="modal fade reqFormat " id="tele_indModal4" tabindex="-1" role="dialog"  aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="/* background:#038ee0; */border-bottom: 2px solid #397a10 !important;">

          <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#000000;">Requirement

            
            </h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

              <span aria-hidden="true">&times;</span>

            </button>

        </div>
        <div class="modal-body" style="padding:0px !important;">
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Alignment ( IND ) :</label></div>
            <div class="col-r">
              <select class="form-control bg1" id="ind_Telephone_Alignment" name="ind_Telephone_Alignment">
              <option value="right" {{$general_setting->ind_Telephone_Alignment == 'right' ? 'selected' : ''}}>Right
                  </option>
                  <option value="left" {{$general_setting->ind_Telephone_Alignment == 'left' ? 'selected' : ''}} >Left
                  </option>
                  <option value="center" {{$general_setting->ind_Telephone_Alignment == 'center' ? 'selected' : ''}}>Center
                  </option>
                  <!-- Add more date formats as needed -->
              </select>
            </div>
          </div>
          <div class="row-flex2">
            <div class="col-l"><label class="control-label">Note :</label></div>
            <div class="col-r"><input type="text"  class="form-control noteReq" id="ind_Telephone_note" name="ind_Telephone_note" value="{{$general_setting->ind_Telephone_note}}" placeholder="Require date Formate">
            </div>
          </div>
        </div>
        <div class="modal-footer" style="text-align:center;">    
            <div class="button-box">
              <ul>
                <li>
                  <input class="btn_new_save btn-primary1 b-size" id="saveButtonindtelephone" type="submit" name="submit" value="Save">
                </li>
                <li>
                  <button type="button" style="border:1px solid;" class="btn btn-secondary btn_new_cancel b-size" data-dismiss="modal">Cancel</button>
                  
                  </li>
                </ul>
              </div>  

        </div>
      </div>
  </div>
</div>
<!--Telephone ( IND ) Model End-->

  </div>
</div>
</div>

<script type="text/javascript">
  $("#schedule_in_time").timepicker();
  $("#schedule_out_time").timepicker();
</script>
<script>
  $(document).ready(function () {
    $(document).on('change', '.category', function () {
      var id = $(this).val();
      $.get('{!!URL::to('
        getschedule ')!!}?id=' + id,
        function (data) { // $('#emp_name').append('<option value="">---Select Employee---</option>');

          $('#emp_name').empty();
          $('#emp_name').append('<option value="">---Select Employee---</option>');
          $.each(data, function (index, subcatobj) {
            $('#emp_name').append('<option value="' + subcatobj.id + '">' + subcatobj.firstName +
              '</option>');
          })
        });
    });
  });
  $(document).ready(function () {
    $("#sch_pay_date").datepicker({
      format: "mm/dd/yyyy"
    });
  });
</script>
<script type="text/javascript">
  $(document).ready(function () {
    $("#sch_start_date").change(function () {
      var startdate = $("#sch_start_date").val();
      var monthNames = [
        "Jan", "Feb", "Mar",
        "Apr", "May", "Jun", "Jul",
        "Aug", "Sep", "Oct",
        "Nov", "Dec"
      ];
      var weekday = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
      var durtion = $('#duration').val();
      var date = new Date(startdate); //alert(date);
      var day = weekday[date.getDay()];
      var monthly = 30;
      var weekly = 7;
      var bimonthly = 15;
      var biweekly = 14;
      var monthss = monthNames[(date.getMonth())];
      var yearss = date.getFullYear();
      var yyy = yearss % 4;
      if (yyy) {
        // alert(yyy);
      } else {
        //  alert('false');
      }
      if (durtion == "Weekly") {
        var totaldays = 6;
        var totalday1 = 4;
      } else if (durtion == "Monthly") {
        if (monthss == 'Jan' || monthss == 'Mar' || monthss == 'May' || monthss == 'Jul' || monthss == 'Aug' ||
          monthss == 'Oct' || monthss == 'Dec') {
          var totaldays = 30;
          var totalday1 = 5;
        } else if (monthss == 'Feb') {
          var totaldays = 27; //alert();
          var totalday1 = 5;

        } else if (monthss == 'Apr' || monthss == 'Jun' || monthss == 'Sep' || monthss == 'Nov') {
          var totaldays = 29;
          var totalday1 = 5;
        }
      } else if (durtion == "Bi-Weekly") {
        var totaldays = 13;
        var totalday1 = 4;
      } else if (durtion == "Semi-Monthly") {
        var totaldays = 14;
        var totalday1 = 4;
      }
      var vad = date.setDate(date.getDate() + totaldays);

      var date1 = ("0" + (date.getMonth() + 1)).slice(-2) + "/" + ("0" + date.getDate()).slice(-2) + "/" + date
        .getFullYear();
      var vad1 = date.setDate(date.getDate() + totalday1);
      // alert(vad1);
      var date3 = ("0" + (date.getMonth() + 1)).slice(-2) + "/" + ("0" + (date.getDate())).slice(-2) + "/" +
        date.getFullYear();
      // alert(date3);
      var newdate = new Date(date1);
      var day1 = weekday[newdate.getDay()];
      var newdate1 = new Date(date3);
      var day2 = weekday[newdate1.getDay()];
      //alert(newdate);
      var date2 = monthNames[(date.getMonth())] + "/" + date.getDate() + "/" + date.getFullYear();
      $('#sch_end_date').val(date1);
      $('#sch_pay_date').val(date3);
      $('#sch_pay_day').val(day2);
      $('#sch_start_day').val(day);
      $('#sch_end_day').val(day1);
      //document.write(date2);
    });

    $("#duration").change(function () {
      $('#sch_end_date').val('');
      $('#sch_start_date').val('');
      $('#sch_pay_date').val('');
    });
  });
</script>
<script>
  $(document).ready(function () {
    $(document).on('change', '.emp', function () {
      //console.log('htm');
      var id = $(this).val(); //alert(id);

      $.get('{!!URL::to('
        getduration ')!!}?id=' + id,
        function (data) {
          $('#duration').empty();

          $.each(data, function (index, subcatobj) {
            $('#duration').val(subcatobj.pay_frequency);

          })

        });

    });
  });
</script>

<script>
  $(document).ready(function () {

    $("#sch_start_date").datepicker({
      format: "mm/dd/yyyy"
    });


  });
</script>
<script type="text/javascript">
  $(document).ready(function () {
    var maxField = 10; //Input fields increment limitation
    var addButton = $('.add_button'); //Add button selector
    var wrapper = $('.field_wrapper'); //Input field wrapper
    var fieldHTML =
      '<div class="dd"><div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 1%;"><div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-row"><label class="fsc-form-label">Note : <span class="star-required">&nbsp;&nbsp;</span></label></div><div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 fsc-element-margin"><div class="row"><div class="col-lg-9 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin"><input type="hidden" class="form-control txtOnly fsc-input"  id="noteid"  name="noteid[]" placeholder="Note"><input type="text" class="form-control txtOnly fsc-input"  id="note"  name="note[]" placeholder="Note"></div><div class="col-md-3"></div></div></div></div><a href="javascript:void(0);" class="remove_button btn btn-danger"><i class="fa fa-trash"></i></a></div>'; //New input field html 
    var x = 1; //Initial field counter is 1

    //Once add button is clicked
    $(addButton).click(function () {
      //Check maximum number of input fields
      if (x < maxField) {
        x++; //Increment field counter
        $(wrapper).append(fieldHTML); //Add field html
      }
    });

    //Once remove button is clicked
    $(wrapper).on('click', '.remove_button', function (e) { //alert();
      e.preventDefault();
      $(this).parent('.dd').remove(); //Remove field html
      x--; //Decrement field counter
    });
  });
</script>

<script>
   $("#Telephone_Format_ind").mask("+91 99999 99999");


   $("#Amount").mask("250,000,000.00");


    $("#Amount_ind").mask("1,00,000.00");

  $('#next').click(function () {
    $('.current').removeClass('current').hide()
      .next().show().addClass('current');
    $('.current1').removeClass('current1').removeClass('active').next().addClass('active').addClass('current1');

    if ($('.current').hasClass('last')) {
      $('#next').css('display', 'none');
    }
    $('#prev').css('display', 'block');
    $('#next').css('display', 'none');
  });

  $('#prev').click(function () {
    $('.current').removeClass('current').hide()
      .prev().show().addClass('current');
    $('.current1').removeClass('current1').removeClass('active').prev().addClass('active').addClass('current1');

    if ($('.current').hasClass('first')) {
      $('#prev').css('display', 'block');
    }
    $('#next').css('display', 'block');
    $('#prev').css('display', 'none');
  });

  $("#startdate1").datepicker({
                beforeShowDay: function(date) {
                    var day = date.getDay();
                    return [(day != 0 && day != 12), ''];
                },
                dateFormat: 'MM-dd-yy',
                showOtherMonths: true,
                selectOtherMonths: true,
                minDate: 0
            });

            $(document).ready(function() {
    // Get the formation date from PHP
    var formationDate = "{{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}";
    
    // Listen for changes in the input field (assuming the calendar updates the input)
    $(".opendate").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
       
        
      // Convert selectedDate and formationDate to Date objects
      var selectedDateObject = new Date(selectedDate);
      var formationDateObject = new Date(formationDate);

      // Compare the selected date with the formation date
      if (selectedDateObject.getTime() < formationDateObject.getTime()) {
         // Clear the input value
         $(this).val('');
         
         // Display an alert message
         alert("Cannot add before this date: {{date('m/d/Y',strtotime(Auth::user()->date_of_formation))}}");
      }
    });
});      
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    var checkbox = document.getElementById('vehicle1checkdata');
    var textareaDiv = document.querySelector('.showcolortest');
    var inputDiv = document.querySelector('.showcolor');

    checkbox.addEventListener('change', function () {
      if (checkbox.checked) {
        inputDiv.style.display = 'none';
        textareaDiv.style.display = 'block';
      } else {


        inputDiv.style.display = 'block';
        textareaDiv.style.display = 'none';
      }
    });
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    var checkbox = document.getElementById('vehicle1checkdatacancle');
    var textareaDiv = document.querySelector('.showcolortestcancle');
    var inputDiv = document.querySelector('.showcolorcancle');

    checkbox.addEventListener('change', function () {
      if (checkbox.checked) {
        inputDiv.style.display = 'none';
        textareaDiv.style.display = 'block';
      } else {


        inputDiv.style.display = 'block';
        textareaDiv.style.display = 'none';
      }
    });
  });
</script>

<style>
  .dd {

    border: transparent;
    position: relative;
    top: -13px;
    width: 100%;
    float: left;
    height: 54px;

  }
  element.style {
    text-align: center;
    color: #000000;
}
.modal-title {
    line-height: normal !important;
}

  /*.remove_button{float: left;position: relative;top: -37px;right: -56%;}*/
</style>
<script>
  $(document).ready(function () {

    $('input.global_filter').on('keyup click', function () {
      filterGlobal();
    });

    $('input.column_filter').on('keyup click', function () {
      filterColumn($(this).parents('tr').attr('data-column'));
    });
    table.on('order.dt search.dt', function () {
      table.column(0, {
        search: 'applied',
        order: 'applied'
      }).nodes().each(function (cell, i) {
        cell.innerHTML = i + 1;
        table.cell(cell).invalidate('dom');
      });
    }).draw();
    table.columns(6)
      .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)
      .draw();
    $("#choice").on("change", function () {
      var _val = $(this).val(); //alert(_val);

      if (_val == 'Inactive') {
        table.columns(6).search(_val).draw();
      } else if (_val == 'New') {
        table.columns(6).search(_val).draw();
      } else if (_val == 'Active') { //alert();
        table.columns(6).search(_val).draw();
        table.columns(6)
          .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)
          .draw();
      } else {
        table
          .columns()
          .search('')
          .draw();
      }
    })
  });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script>
    $(document).ready(function() {
        $('#saveButton').on('click', function(e) {
            e.preventDefault();

            $.ajax({
                url: '{{ route('updatealignment') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    usa_date_Alignment: $('#usa_date_Alignment').val(),
                    usa_date_note: $('#usa_date_note').val()
                },
                success: function(response) {
                    // Handle success
                    alert('Settings updated successfully!');
                    location.reload(); 
                },
                error: function(xhr) {
                    // Handle error
                    let errorMessage = 'Error updating settings';
                    if(xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    alert(errorMessage);
                }
            });
        });
    });
</script>
<script>
$(document).ready(function() {
    $('#saveButtonamount').on('click', function(e) {
        e.preventDefault();

         // Assuming $id is passed to the Blade view

        $.ajax({
            url: '{{ route('updatealignmentusaamount') }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                usa_Amount_Alignment: $('#usa_Amount_Alignment').val(),
                usa_Amount_note: $('#usa_Amount_note').val()
            },
            success: function(response) {
                // Handle success
                alert('Settings updated successfully!');
                location.reload(); 
            },
            error: function(xhr) {
                // Handle error
                alert('Error updating settings');
            }
        });
    });
});
</script>
<script>
$(document).ready(function() {
    $('#saveButtonzipcode').on('click', function(e) {
        e.preventDefault();

         // Assuming $id is passed to the Blade view

        $.ajax({
            url: '{{ route('updatealignmentusazipcode') }}', 
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                usa_ZipCode_Alignment: $('#usa_ZipCode_Alignment').val(),
                usa_ZipCode_note: $('#usa_ZipCode_note').val()
            },
            success: function(response) {
                // Handle success
                alert('Settings updated successfully!');
                location.reload(); 
            },
            error: function(xhr) {
                // Handle error
                alert('Error updating settings');
            }
        });
    });
});
</script>
<script>
$(document).ready(function() {
    $('#saveButtonTelephone').on('click', function(e) {
        e.preventDefault();

         // Assuming $id is passed to the Blade view

        $.ajax({
            url: '{{ route('updatealignmentusaTelephone') }}', 
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                usa_Telephone_Alignment: $('#usa_Telephone_Alignment').val(),
                usa_Telephone_note: $('#usa_Telephone_note').val()
            },
            success: function(response) {
                // Handle success
                alert('Settings updated successfully!');
                location.reload(); 
            },
            error: function(xhr) {
                // Handle error
                alert('Error updating settings');
            }
        });
    });
});
</script>
<script>
$(document).ready(function() {
    $('#saveButtonind').on('click', function(e) {
        e.preventDefault();

         // Assuming $id is passed to the Blade view

        $.ajax({
            url: '{{ route('updatealignmentind') }}', 
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                ind_date_Alignment: $('#ind_date_Alignment').val(),
                ind_date_note: $('#ind_date_note').val()
            },
            success: function(response) {
                // Handle success
                alert('Settings updated successfully!');
                location.reload(); 
            },
            error: function(xhr) {
                // Handle error
                alert('Error updating settings');
            }
        });
    });
});
</script>
<script>
$(document).ready(function() {
    $('#saveButtonindamount').on('click', function(e) {
        e.preventDefault();

         // Assuming $id is passed to the Blade view

        $.ajax({
            url: '{{ route('updatealignmentindamount') }}', 
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                ind_Amount_Alignment: $('#ind_Amount_Alignment').val(),
                ind_Amount_note: $('#ind_Amount_note').val()
            },
            success: function(response) {
                // Handle success
                alert('Settings updated successfully!');
                location.reload(); 
            },
            error: function(xhr) {
                // Handle error
                alert('Error updating settings');
            }
        });
    });
});
</script>
<script>
$(document).ready(function() {
    $('#saveButtonindzipcode').on('click', function(e) {
        e.preventDefault();

         // Assuming $id is passed to the Blade view

        $.ajax({
            url: '{{ route('updatealignmentindzipcode') }}', 
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                ind_ZipCode_Alignment: $('#ind_ZipCode_Alignment').val(),
                ind_ZipCode_note: $('#ind_ZipCode_note').val()
            },
            success: function(response) {
                // Handle success
                alert('Settings updated successfully!');
                location.reload(); 
            },
            error: function(xhr) {
                // Handle error
                alert('Error updating settings');
            }
        });
    });
});
</script>
<script>
$(document).ready(function() {
    $('#saveButtonindtelephone').on('click', function(e) {
        e.preventDefault();

         // Assuming $id is passed to the Blade view

        $.ajax({
            url: '{{ route('updatealignmentindTelephone') }}', 
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                ind_Telephone_Alignment: $('#ind_Telephone_Alignment').val(),
                ind_Telephone_note: $('#ind_Telephone_note').val()
            },
            success: function(response) {
                // Handle success
                alert('Settings updated successfully!');
                
                location.reload(); 
            },
            error: function(xhr) {
                // Handle error
                alert('Error updating settings');
            }
        });
    });
});
</script>
<script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select all elements with the class 'purchase-estimate_date_'
            var dateInputs = document.querySelectorAll('.purchase_estimate_date_');

            dateInputs.forEach(function(input) {
                input.addEventListener('input', function (e) {
                    var value = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
                    var formattedDate = ''; 
                    
                    if (value.length > 8) {
                        value = value.slice(0, 8); // Ensure only DDMMYYYY format is considered
                    }
                    
                    if (value.length <= 2) {
                        formattedDate = value;
                    } else if (value.length <= 4) {
                        formattedDate = value.slice(0, 2) + '/' + value.slice(2);
                    } else if (value.length <= 8) {
                        formattedDate = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4);
                    }

                    e.target.value = formattedDate;
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select all elements with the class 'purchase-estimate_date_'
            var dateInputs = document.querySelectorAll('.purchase_estimate_date_');

            dateInputs.forEach(function(input) {
                input.addEventListener('input', function (e) {
                    var value = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
                    var formattedDate = '';
                    
                    if (value.length > 8) {
                        value = value.slice(0, 8); // Ensure only DDMMYYYY format is considered
                    }
                    
                    if (value.length <= 2) {
                        formattedDate = value;
                    } else if (value.length <= 4) {
                        formattedDate = value.slice(0, 2) + '/' + value.slice(2);
                    } else if (value.length <= 8) {
                        formattedDate = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4);
                    }

                    e.target.value = formattedDate;
                });
            });
        });
    </script>
@endsection()