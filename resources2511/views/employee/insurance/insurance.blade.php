@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<script>
  $(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
});
 </script>
<!-- MAIN -->
<style>
  .btn_edit:hover {
    background: #00ff2a;
    color: black;
}
  .action_btn {
    display: inline-block;
    width: 80px;
    padding: 3px 0;
    text-align: center;
    font-size: 16px;
    border-radius: 4px;
    margin-right: 6px;
    color: #FFF;
}
  .btn-action {
    margin: 0 0px 0 0 !important;
    display: inline-block;
}
.form-control:not(select):active, .form-control:not(select):focus, .form-control:not(select):focus:active {
    background-color: rgb(255,250,205) !important;
}
.dataTables_filter label input {
    margin-left: 10px;
    border: 2px solid #29abe2;
    padding: 6px 20px;
    /* background-color: rgb(255,250,205) !important; */
}
  a i.fa.fa-edit, button i.fa.fa-edit {
    color: #3db0e1 !important;
    border: 1px solid #3db0e1 !important;
    height: 27px;
    width: 27px;
    line-height: 1.4;
    transition: all 0.2s;
    border-radius: 3px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
}
a i.fa.fa-trash, button i.fa.fa-trash {
    color: #d00b0b !important;
    border: 1px solid #d00b0b !important;
    height: 27px;
    width: 27px;
    line-height: 1.4;
    transition: all 0.2s;
    border-radius: 3px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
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

  .nav-justified {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
  }

  .form-tab label {
    padding: 0px 0px !important;
  }

  .input-symbol-percent {
    position: relative;
  }

  .input-symbol-percent input {
    padding-left: 15px !important;
  }

  .input-symbol-percent:after {
    position: absolute;
    top: 3px;
    content: "$";
    left: 5px;
    font-size: 19px;
  }

  .pull-right-add {
    left: 63% !important;
    width: 20%;
    position: absolute;
  }

  .dt-button img {
    width: 20px !important;
  }

  .dt-buttons {
    float: right;
    margin-bottom: 20px;
    text-align: right;
  }

  .panel .panel-body-form {
    padding: 10px !important;
  }

  .buttons-copy {
    display: none;
  }

  div.dataTables_wrapper div.dataTables_filter {
    text-align: left;
  }

  table>thead>tr>th {
    border: 1px solid !important;
    border-bottom: none !important;
    vertical-align: middle;
    border-right: none !important;
    padding: 5px !important;
    line-height: 1 !important
  }

  table>thead>tr>th:last-child {
    border-right: 1px solid #24a2f2 !important
  }

  table>tbody>tr>td {
    border: 1px solid !important;
    border-right: none !important;
    min-height: 10px;
    height: 10px;
    padding: 5px !important;
    vertical-align: middle !important;
    font-size: 16px !important;
    line-height: 18px !important
  }

  table>tbody>tr>td:last-child {
    border-right: 1px solid !important;
  }

  table>tbody>tr>td .btn-action {
    padding: 0px !important;
    height: 17px !important
  }

  /* .afternone:after{display:none !important} */
</style>
<style type="text/css">
  .color1 {
    appearance: none;
    width: 15px;
    height: 15px;
    /* border: 2px solid #000; */
    /* /: ;
    Add a border to create the checkbox box /: ; */
    outline: none;
    cursor: pointer;
    border-radius: 3px;
  }

  .color1:checked {
    background-color: #CAE9D1;
  }

  .color2 {
    appearance: none;
    width: 15px;
    height: 15px;
    /* border: 2px solid #000; */
    /* /: ;
    Add a border to create the checkbox box /: ; */
    outline: none;
    cursor: pointer;
    border-radius: 3px;
  }

  .color2:checked {
    background-color: #C4DEFC;
  }

  .color3all {
    appearance: none;
    width: 15px;
    height: 15px;
    /* border: 2px solid #000; */

    /* Add a border to create the checkbox box /: ; */
    outline: none;
    cursor: pointer;
    border-radius: 3px;
  }

  .color3all:checked {
    background: #F6CCD1 !important;
  }

  .color4 {
    appearance: none;
    width: 15px;
    height: 15px;
    border: 2px solid #000;
    /* /: ;
    Add a border to create the checkbox box /: ; */
    outline: none;
    cursor: pointer;
    border-radius: 3px;
  }

  .color4:checked {
    background-color: #FFF1C8;
  }

  /* === */
  .table>thead>tr>th {
    padding-right: 25px !important;
    white-space: nowrap;
  }

  table.dataTable thead .sorting::after,
  table.dataTable thead .sorting_asc::after,
  table.dataTable thead .sorting_desc::after,
  table.dataTable thead .sorting_asc_disabled::after,
  table.dataTable thead .sorting_desc_disabled::after {
    bottom: 5px;
  }

  .table-responsive {
    border: none !important;
  }

  .left-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    row-gap: 5px
  }

  .right-box {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 5px;
    row-gap: 10px;
  }

  .right-box .check-boxes {
    display: flex;
    /* align-items: center; */
    /* margin-right: 15px;
    flex-wrap: wrap;
    row-gap: 5px; */
  }

  .right-box .list-box {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    row-gap: 5px;
  }

  /* div.dataTables_wrapper div.dataTables_filter {
    position: absolute;
    right: 0;
    top: -38px;
    left: auto;
    z-index: 1;
    display: flex;
    justify-content: end;
    width: auto;
    margin: 0 !important;
  } */

  div.dataTables_wrapper div.dataTables_filter input {
    width: 183px !important;
  }

  .right-box .list-box input {
    margin: 0;
    margin-right: 5px;
  }

  .right-box .list-box .list-item {
    display: flex;
    align-items: center;
    margin-right: 5px;
  }

  /* .insurance-tab td>a {
    width: auto;
    padding: 5px;
  } */

  .insurance-tab td {
    white-space: nowrap;
    width: auto;
  }

  .bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    row-gap: 10px;
  }

  .bottom>div {
    margin: 0 !important;
  }


  .dataTables_paginate a {
    display: inline-block;
  }

  .panel .panel-heading .panel-title {
    display: inline-block;
    width: 100%;
    font-size: 24px !important;
  }

  @media (max-width:1499px) and (min-width:1250px) {
    .right-box .check-boxes {
      width: 100%;
    }

    .right-box {
      margin-top: 5px;
    }
  }

  @media (max-width:1050px) {
    .col-md-12.main-box {
      margin-bottom: 40px;
    }
  }

  @media (max-width: 992px) {
    .right-box .check-boxes {
      margin-right: 0px;
      width: 100%;
    }


  }

  @media (max-width: 768px) {
    .panel .panel-heading .panel-title {
      font-size: 18px !important;
    }
  }

  @media (max-width: 480px) {

    .left-box .form-control,
    .left-box label {
      margin-bottom: 0;
    }


  }
</style>

<style>

  .btn_edit {
    background: #00ff2a;
    color: black;
  }
  .panel .panel-body-form {
    padding: 10px !important;
  }

  /*.content-wrapper{
    margin-top: 30px !important;
  }*/
  .clTelephone {
    width: 110px;
  }

  .buttons-copy {
    display: none;
  }

  .table>tbody>tr>td,
  .table>tfoot>tr>td,
  .table>thead>tr>td {
    font-size: 14px;
    padding: 3px;
  }

  table.dataTable thead>tr>th.sorting_asc,
  table.dataTable thead>tr>th.sorting_desc,
  table.dataTable thead>tr>th.sorting,
  table.dataTable thead>tr>td.sorting_asc,
  table.dataTable thead>tr>td.sorting_desc,
  table.dataTable thead>tr>td.sorting {
    padding-right: 5px;
    background: #ffffdd !important;
  }

  .panel .table>thead>tr>td:first-child,
  .panel .table>thead>tr>th:first-child,
  .panel .table>tbody>tr>td:first-child,
  .panel .table>tbody>tr>th:first-child,
  .panel .table>tfoot>tr>td:first-child,
  .panel .table>tfoot>tr>th:first-child {
    padding-left: 10px;
  }

  .panel .table>thead>tr>td:last-child,
  .panel .table>thead>tr>th:last-child,
  .panel .table>tbody>tr>td:last-child,
  .panel .table>tbody>tr>th:last-child,
  .panel .table>tfoot>tr>td:last-child,
  .panel .table>tfoot>tr>th:last-child {
    padding-left: 10px;
  }

  .dt-buttons {
    float: right;
    margin-bottom: 20px;
    text-align: right;
  }

  .btn-block {
    width: 100% !important;
  }

  .pull-right-add {
    left: 66% !important;
    width: 20%;
  }

  .dt-button {
    width: 10% !important;
  }

  .dt-button img {
    width: 100% !important;
  }

  .pull-right-add {
    left: 55% !important;
    width: 22%;
  }

  .btn-action {
    margin: 0 0px 0 0 !important;
  }

  .panel .table>thead>tr>td:last-child,
  .panel .table>thead>tr>th:last-child,
  .panel .table>tbody>tr>td:last-child,
  .panel .table>tbody>tr>th:last-child,
  .panel .table>tfoot>tr>td:last-child,
  .panel .table>tfoot>tr>th:last-child {
    padding-left: 2px;
  }

  .btn-primary {
    background-color: #52b6ef !important;
    border-color: #52b6ef !important;
  }
</style>

<style type="text/css">
  .action_btn {
    padding: 0px 0;
  }
  .panel {
    padding-bottom: 0px !important;
    padding-top: 0px;
  }
  .dataTables_filter label input {
    margin-left: 10px;
    border: 2px solid #29abe2;
    padding: 6px 20px;
  }
  input[type="checkbox"], input[type="radio"] {
    width: 20px;
    height: 20px;
    position: absolute;
  }
  input[type="checkbox"], input[type="radio"] {
    margin: 0px 0 0;
    margin-top: 1px\9;
    line-height: normal;
  }
  /* input[type=checkbox] + label {
    background: url(https://financialservicecenter.net/public/adminlte/icon_checkbox.png) no-repeat left top;
    padding-left: 30px;
    height: 25px;
  }
  input[type=checkbox]:checked + label {
      background: url(https://financialservicecenter.net/public/adminlte/icon_checkbox.png) no-repeat left -24px;
      font-style: normal;
  }
  #checkbox_list input[type="checkbox"] {
      opacity: 0 !important;
  } */
  .color1 {
    appearance: none;
    width: 15px;
    height: 15px;
    /* border: 2px solid #000; */
    /* /: ; */
    /* Add a border to create the checkbox box /: ; */
    outline: none;
    cursor: pointer;
    border-radius: 3px;
  }

  .color1:checked {
    background-color: #CAE9D1;
  }

  .color2 {
    appearance: none;
    width: 15px;
    height: 15px;
    /* border: 2px solid #000; */
    /* /: ; */
    /* Add a border to create the checkbox box /: ; */
    outline: none;
    cursor: pointer;
    border-radius: 3px;
  }

  .color2:checked {
    background-color: #C4DEFC;
  }

  .color3all {
    appearance: none;
    width: 15px;
    height: 15px;
    /* border: 2px solid #000; */
    /* /: ; */
    /* Add a border to create the checkbox box /: ; */
    outline: none;
    cursor: pointer;
    border-radius: 3px;
  }

  .color3all:checked {
    background: #F6CCD1 !important;
  }

  .color4 {
    appearance: none;
    width: 15px;
    height: 15px;
    border: 2px solid #000;
    /* Add a border to create the checkbox box /: ; */
    outline: none;
    cursor: pointer;
    border-radius: 3px;
  }

  .color4:checked {
    background-color: #FFF1C8;
  }

  .action_btn {
    width: 130px;
  }

  .dataTables_length {
    margin-top: 0px;
    /* margin-left: 20px; */
  }
  .dataTables_length, .dataTables_info {
	width: 25% !important;
	display: inline-block;
  }
  div.dataTables_wrapper div.dataTables_paginate {
    margin: 0;
    white-space: nowrap;
    text-align: right;
    margin-top: 0px;
  }
  .dataTables_info {
	float: unset;
	margin-bottom: 0px;
	text-align: right;
  }
  div.dataTables_wrapper div.dataTables_filter {
    text-align: right;
    /* margin-left: -160px; */
  }

  th.business_role.sorting {
    width: 150px !important;
  }

  th.business_contactname.sorting {
    width: 100px !important;
  }

  th.business_email.sorting {
    width: 150px !important;
  }

  .last-checkbox #checkbox_list label {
    margin-bottom: 0 !important;
    cursor: pointer;
  }
  .last-checkbox #checkbox_list input{
    cursor: pointer;
  }

  @media (max-width:1635px) and (min-width:1492px) {
    .responsive_checkbox {
      margin-left: 100px !important;
    }
  }

  @media (max-width:1492px) {
    .responsive_checkbox {
      margin-left: 60px !important;
    }

    /* .responsive_checkbox span {
      font-size: 12px;
    } */

    /* div#checkbox_list label {
      font-size: 13px;
    } */

    .fixed-element a {
      font-size: 12px !important;
    }
  }

  /* @media (max-width:1556px) {

    div.dataTables_wrapper div.dataTables_filter {
      text-align: right;
      margin-left: -80px;
    }

    div.dataTables_wrapper div.dataTables_filter input {

      width: 173px !important;
    }


  } */

  /* ================ */

  table.dataTable thead .sorting::after,
  table.dataTable thead .sorting_asc::after,
  table.dataTable thead .sorting_desc::after,
  table.dataTable thead .sorting_asc_disabled::after,
  table.dataTable thead .sorting_desc_disabled::after {
    right: 5px;
  }

  .table>thead:first-child>tr:first-child>th {
    padding-right: 25px !important;
  }
  /* .table-responsive.Insurance-table{overflow-x: hidden !important;}
  .table-responsive.Insurance-table table{display: block; overflow-x: auto !important;} */
  .table-responsive.Insurance-table table > thead > tr > th {white-space: nowrap;}
  div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}

  .last-checkbox {
    position: unset;
    margin: 0 !important;
    width: 100%;
    text-align: end;
  }

  .last-checkbox .check-boxes {
    margin-top: 10px !important;
    margin-left: 0 !important;
    padding: 0 !important;
    display: flex;
  }

  .last-checkbox .check-boxes .list-item {
    white-space: nowrap;
  }

  .col-md-12.main {
    width: 100%;
    padding: 15px 0 !important;
  }

  .col-md-12.main .left-box {
    display: flex;
    align-items: center;
  }

  .col-md-12.main .left-box label {
    margin-bottom: 0;
  }

  .add-companey {
    margin-left: auto;
        margin-top: -8px;
  }

  .add-companey a {
    margin: 0 !important;
  }

  .col-md-12.main .left-box .dropdown {
    white-space: nowrap;
  }

  .last-checkbox .check-boxes.f-check .list-item input {
    margin-top: 0;
    margin-right: 5px;
  }

  .last-checkbox .check-boxes.f-check .list-item {
    display: flex;
    align-items: center;
    margin-right: 10px;
  }

  #example_filter {
    /* display: inline-block; */
    width: 100%;
    float: none;
  }
  #example_filter {
	position: absolute;
	top: -85px;
	left: 250px;
  }
  #example_filter>label {
    margin-left: auto;
    float: none;
  }

  .list-box {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
  }

  .check-boxes.f-check.check-list {
    justify-content: space-between;
    margin-right: 5px !important;
  }

  div#example_filter {
    margin-bottom: 0;
  }

  .add-insurance-btn1 {
    display: block;
  }

  .add-insurance-btn2 {
    display: none;
  }

  .col-md-12.pull-right-add.responsive_checkbox.last-checkbox {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 5px !important;
  }

  .last-checkbox .check-boxes.f-check.check-list .list-box {
    width: 100%;
    display: flex;
    flex-wrap: nowrap;

  }

  .modal-header h4 {
    white-space: nowrap;
  }
  .dt-buttons {
	display: none;
  }
  #example_filter {		z-index: 11;	width: auto;	float: right;}
  #example_wrapper > .top {position: absolute;top: -75px;left: 160px;z-index: 11;}
  .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th{line-height: 1.42857143 !important;height: 15px !important;padding: 5px 8px 5px 8px !important;vertical-align: middle;}
  .dataTables_filter {margin-top: 0 !important;}

    @media (max-width: 1265px) {

  }

  @media (max-width:1630px) {
    .table-responsive.Insurance-table {
      margin-top: 0px;
    }
  }
  .pagination {
	display: inline-block;
	padding-left: 0;
	margin: 20px 0;
	border-radius: 4px;
	width: 100%;
	text-align: right;
	justify-content: end;
	z-index: 999;
	position: relative;
}
  @media (max-width:1450px) {

      #example_filter {
	position: absolute;
	top: -85px;
	left: 250px;
}
/* .add-companey {
	margin-bottom: -130px;
} */
  }
/* @media (max-width:1392px) {
  .table-responsive:has(#example) {
      overflow-x: hidden !important;
  }

  .table-responsive:has(#example) table {
      display: block !important;
      overflow-x: auto !important;
  }
} */
  @media (max-width:1350px) {
    .col-md-12.pull-right-add.responsive_checkbox.last-checkbox {
        display: block;
      }
      #example_filter {
        position: absolute;
        top: -139px;
        left: 250px;
      }
      .add-companey {
        margin-bottom: -160px;
      }
      .last-checkbox .check-boxes {
        margin-top: 10px !important;
        margin-left: 0 !important;
        padding: 0px !important;
        display: flex;
        padding-bottom: 10px !important;
      }
    }
    
@media (max-width:1080px) {
  .add-companey {
    margin-bottom: -105px;
  }
}
  @media (max-width:1325px) {
    .col-md-12.pull-right-add.responsive_checkbox.last-checkbox {display: block;}
    #example_wrapper > .top {top: -105px;}
    /* #example_filter {
      position: absolute;
      top: -110px;
      left: 160px;
    } */
  }

  @media (max-width:1170px) {
    .table-responsive.Insurance-table .top {
      position: unset;
    }

  }

  @media (max-width:1100px) {
    .col-md-12.main {
      flex-wrap: wrap;
      row-gap: 10px;
    }

    .col-md-12.main .right-box {
      margin-left: auto;
    }



    .dataTables_paginate a {
      font-size: 14px;
    }

    .pagination>li>a,
    .pagination>li>span {
      padding: 5px 8px;
    }

    .table-responsive.Insurance-table {
      margin-top: 10px;
    }


  }

  @media (max-width: 991px) {
    #example_filter {
    position: relative;
    top: 0;
    left: 0;
    float: left;
    margin-bottom: 10px !important;
  }
    .dataTables_length, .dataTables_info {
      width: 50% !important;
      display: inline-block;
    }
    .dataTables_length {
      margin-top: 0px;
      margin-left: 0px;
    }


    .content-header>h1 {
      font-size: 20px;
    }

    .last-checkbox .check-boxes {
      flex-wrap: wrap;
      row-gap: 5px;
    }
    
  }

  @media (max-width:900px) {
    #example_wrapper > .top {position: unset;}
  }

  @media (max-width:930px) {
    #example_filter {
      position: relative;
      top: 0;
      left: 0;
      float:left;
      margin-bottom: 10px !important;
    }
  }

  @media (max-width: 767px) {

    .table-responsive {
      border: none;
    }

    .table-responsive .bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    #example_paginate {
      margin-top: 0;
    }
    div.dataTables_wrapper div.dataTables_length {
      text-align: left;
    }
    div.dataTables_wrapper div.dataTables_info {
      text-align: right;
    }
  }

  @media (max-width: 575px) {
    .last-checkbox .check-boxes {
      flex-wrap: wrap;
      row-gap: 5px;


    }

    .last-checkbox .check-boxes.f-check {
      justify-content: start;
      row-gap: 10px;

    }

    .table-responsive .bottom {
      flex-wrap: wrap;
      row-gap: 10px;
    }

    .add-btn-box {
      margin-left: auto;
    }

    .content-header>h1 {
      font-size: 18px;
    }
  }


  @media (max-width: 479px) {
    .col-md-12.main .left-box {
      flex-wrap: wrap;
      row-gap: 10px;
    }

    #example_filter {
      width: 100%;
    }

    #example_filter input {
      width: 95% !important;
      padding: 10px !important;
    }

    .col-md-12.main .left-box .dropdown select {
      margin-bottom: 0;
    }

    .content-header>h1 {
      font-size: 16px;
    }

    .last-checkbox .check-boxes.f-check.check-list .list-box {
      flex-wrap: wrap;
    }

    #example_filter input {
      width: auto !important;
    }
  }
  @media (max-width:400px) {
    .dataTables_length {
      width: 100% !important;
    }
  }
  .content-header>h1 {
    margin: 0;
    font-size: 24px;
}

div#examplenew_paginate {
    width: 32%;
}

@media (max-width:1351px) {
    div#examplenew_filter {
    top: -136px !important;
    }
  }


/* table {
    display: table;
    border-collapse: separate;
    box-sizing: border-box;
    text-indent: initial;
    unicode-bidi: isolate;
    border-spacing: 2px;
    border-color: black;
} */
/* .action_btn {
    width: 100px;
} */

 .table-responsive.secontabale div#examplenew_filter {
    position: absolute;
    top: -3px;
    z-index: 999;
    left: 240px;
}

 .table-responsive.secontabale .pull-right-add {
    left: 86% !important;
    width: 20% !important;
    position: absolute;
  }

  .insurecncecooa{
      position: absolute;
    top: 0;
    right: 0px;
    float: right;
        text-align: right;
  }

.boxclass input {
    margin-right: 2px !important;
    position: relative;
    top: 5px;
}
.table-responsive.secontabale .newwwright{
                  width: auto !important;
    position: absolute;
        left: unset !important;
    right: 0px !important;
}

@media (max-width:1362px) {
  

.insurecncecooa {
     position: unset; 
    top: 0;
    right: 0px;
    float: right;
         text-align: left;
    padding: 8px 0 0 0;
}
}

@media (max-width: 1351px) {
   .table-responsive.secontabale div#examplenew_filter {
        top: -3px !important;
    }
}
@media (max-width: 1329px) {

div#customPagination {
    margin-right: 332px !important;
}
}
@media (max-width: 1192px) {

div#customPagination {
    margin-right: 228px !important;
        margin-top: 0px !important;
}
}
@media (max-width: 1131px) {
div#customPagination {
    margin-right: 288px !important;
    margin-top: 0px !important;
    margin-bottom: 6px !important;
}
}

@media (max-width: 991px) {
div#customPagination {
    margin-right: 288px !important;
    margin-top: -35px !important;
}
}



  
</style>
<div class="main">
  <!-- MAIN CONTENT -->
  <section class="content-header">
    <h1 class="panel-title">List of Insurance Company / Wholesaler<span style="float:right;">View @if($emp->insurance_cmp_edit_access == '1')/ Edit @endif</span></h1>
  </section>
  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <!-- <div class="panel-heading">
          <?php
          if (isset(Auth::user()->id) != '') {
            $emp = DB::table('employees')->where('id', Auth::user()->id)->first();
          }
          $employeeID = Auth::user()->id;
          $userrights = DB::table('employees')->where('id', $employeeID)->first();
          ?>
          <h3 class="panel-title text-center">List of Insurance Company / Wholesaler<span style="float:right;">View @if($emp->insurance_cmp_edit_access == '1')/ Edit @endif</span></h3>
        </div> -->
        <div class="panel-body" style="padding:15px !important;">
          <div class="">

            <div class="col-md-12">

              <div class="row">
                @if (session()->has('success') )
                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                @endif
              </div>

            </div>
            @if($emp->sameasadminallrights == '1')
            <div class="col-md-12" style="padding:0px !important;position:relative;z-index:11;width: 100% !important;!i;!;">
              <div class="left-box">
                <div class="dropdown">
                  <label>Filter: </label>
                  <label>
                    <select style="width: 185px;font-weight:500;" class="form-control" id="ddlPassport" onchange="ShowHidetable()">

                      <option value="all" data-select2-id="19">All</option>
                      <option value="L" data-select2-id="20">Life &amp; Health</option>
                      <option value="P" data-select2-id="21">Property &amp; Casualty</option>
                      <option value="A" data-select2-id="22">Annuity</option>
                      <option value="B" data-select2-id="23">Bond</option>
                    </select>
                  </label>
                </div>
                <div class="add-companey" style="z-index:10;">
                  <a href='{{url('/employee/insurancecompany/create')}}' class="btn btn-primary add_new_emp add-insurance-btn1">Add Insurance Company</a>

                </div>
              </div>
              <div class="right-box">

                <div class="col-md-12 col-xs-12 pull-right-add responsive_checkbox last-checkbox" style="white-space: nowrap;padding:0">
                  <div class="check-boxes f-check check-list">
                    <div class="list-box">
                      <div class="list-item">
                        <input type="checkbox" name="" readonly class="color1" style="background: #CAE9D1;"><span style="margin-left: 30px;margin-top: 2px;">Life & Health</span>
                      </div>

                      <div class="list-item">
                        <input type="checkbox" class="color2" name="" readonly style="background: #C4DEFC;"><span style="margin-left: 30px;margin-top: 2px;">Annuity</span>
                      </div>
                      <div class="list-item">
                        <input type="checkbox" class="color3all" name="" readonly style="background: #F6CCD1;"><span style="margin-left: 30px;margin-top: 2px;">Property & Casualty</span>
                      </div>
                      <div class="list-item">
                        <input type="checkbox" name="" readonly class="color4" style="background: #FFF1C8;"><span style="margin-left: 30px;margin-top: 2px;">Bond </span><br />
                      </div>
                    </div>
                    <div class="add-btn-box">
                      <a href='{{url('/Ganesh-Admin/insurance/create')}}' class="btn btn-primary add_new_emp add-insurance-btn2">Add Insurance Company</a>
                    </div>
                  </div>

                  <div class="pull-left-add check-boxes" id="checkbox_list">
                    <div class="list-item">
                      <input type="checkbox" name="bname" id="bname" checked>
                      <label for="bname"style="margin-left: 30px;">Insurance Co &nbsp;</label>
                    </div>
                    <div class="list-item">
                      <input type="checkbox" id="cname" name="cname">
                      <label for="cname"style="margin-left: 30px;">Business In &nbsp;</label>
                    </div>
                    <div class="list-item">
                      <input type="checkbox" id="bemail" name="bemail">
                      <label for="bemail"style="margin-left: 30px;">Type of Ins. Co &nbsp;</label>
                    </div>
                    <div class="list-item">
                      <input type="checkbox" id="btel" name="btel" checked>
                      <label for="btel"style="margin-left: 30px;">Telephone &nbsp;</label>
                    </div>
                    <div class="list-item">
                      <input type="checkbox" id="bteltole" name="bteltole">
                      <label for="bteltole"style="margin-left: 30px;">Ins. Co. Role &nbsp;</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- <div class="col-md-12 main-box" style="padding:0px;">
              <div class="left-box">
                <div class="dropdown">
                  <label>Filter: </label>
                  <label>
                    <select style="width: 95px;" class="form-control" id="ddlPassport">
                      <option value="" data-select2-id="19">Select</option>
                      <option value="all" data-select2-id="19">All</option>
                      <option value="L" data-select2-id="20">Life &amp; Health</option>
                      <option value="P" data-select2-id="21">Property &amp; Casualty</option>
                      <option value="A" data-select2-id="22">Annuity</option>
                      <option value="B" data-select2-id="23">Bond</option>

                    </select>
                  </label>
                </div>
                <div class="add-companey">
                  <a href='{{url('/employee/insurancecompany/create')}}' class="btn btn-primary btn-block add_new_emp">Add Insurance Company</a>

                </div>
              </div>
              <div class="right-box">

                <div class="check-boxes f-check check-list">
                  <div class="list-box">
                    <div class="list-item">
                      <input type="checkbox" name="" readonly class="color1" style="background: #CAE9D1;">
                      <span>Life & Health</span>
                    </div>
                    <div class="list-item">
                      <input type="checkbox" class="color2" name="" readonly style="background: #C4DEFC;">
                      <span>Annuity</span>
                    </div>
                    <div class="list-item">
                      <input type="checkbox" class="color3all" name="" readonly style="background: #F6CCD1;">
                      <span>Property & Casualty</span>
                    </div>
                    <div class="list-item">
                      <input type="checkbox" name="" readonly class="color4" style="background: #FFF1C8;">
                      <span>Bond</span>
                    </div>
                  </div>
                </div>
                <div class="check-boxes" id="checkbox_list">
                  <div class="list-item">
                    <input type="checkbox" name="bname" id="bname" checked>
                    <label for="bname">Insurance Co &nbsp;</label>
                  </div>
                  <div class="list-item">
                    <input type="checkbox" id="cname" name="cname">
                    <label for="cname">Business In &nbsp;</label>
                  </div>
                  <div class="list-item">
                    <input type="checkbox" id="bemail" name="bemail">
                    <label for="bemail">Type of Ins. Co &nbsp;</label>
                  </div>
                  <div class="list-item">
                    <input type="checkbox" id="btel" name="btel" checked>
                    <label for="btel">Telephone &nbsp;</label>
                  </div>
                  <div class="list-item">
                    <input type="checkbox" id="bteltole" name="bteltole">
                    <label for="bteltole">Ins. Co. Role &nbsp;</label>
                  </div>
                </div>

              </div>
            </div> -->
            <div class="col-md-12" style="padding:0px;">
              <div class="table-responsive">
                  <?php
                  if (isset(Auth::user()->id) != '') {
                    $emp = DB::table('employees')->where('id', Auth::user()->id)->first();
                  }
                  ?>
                <table class="table insurance-tab dvPassport" id="examplenew" style="width:100%;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align: center; width: 29px;" class="afternone">No </th>
                      <th style="text-align: center;width: 188px;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align: center;width: 821px;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align: center; display: none; width: 0px;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align: center; width: 114px;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align: center;width: 156px;" class="afternone">Status</th>

                      <th style="text-align: center;width: 98px;" class="noExport afternone">Action</th>

                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insurance as $insure)
                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{trim($insure->company_name)}}</a></td>

                          <!-- <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                          <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td> -->
                          <td class="busi_role" style="display:none">Life & Health</td>
                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <!-- <td>{{$insure->email}}</td>-->
                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a>
                           @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a>
                           @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> 
                           @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fd9800;color:black" href="">{{ucfirst($insure->itype)}}</a>
                           @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> 
                           @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> 
                           @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> 
                           @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> 
                           @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a>
                            @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="pointer-events:none;background-color:rgb(136, 219, 136);color:black"  href="" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a>
                           @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>

                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}"
                             href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>



                          </td>


                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                           {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                             {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                            $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                            $result1 = implode(', ', $parts1);
                            ?>{{$result1}} @else - 
                          @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                     {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>
                    @endforeach
                    </tbody>
                  </table>

                  <table class="table insurance-tab dvPassport1" id="examplenew1" style="display: none;width:100%;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align: center; width: 29px;" class="afternone">No </th>
                      <th style="text-align: center;width: 188px;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align: center;width: 821px;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align: center; display: none; width: 0px;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align: center; width: 114px;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align: center;width: 156px;" class="afternone">Status</th>

                      <th style="text-align: center;width: 98px;" class="noExport afternone">Action</th>

                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insurancelife as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center; white-space: nowrap;">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="pointer-events:none;background-color:rgb(136, 219, 136);color:black"  href="" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="pointer-events:none;background-color:rgb(136, 219, 136);color:black"  href="" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                           {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                      {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                           {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                         {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach
                    </tbody>
                  </table>

                  <table class="table insurance-tab dvPassport2" id="examplenew2" style="display: none;width:100%;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align: center; width: 29px;" class="afternone">No </th>
                      <th style="text-align: center;width: 188px;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align: center;width: 821px;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align: center; display: none; width: 0px;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align: center; width: 114px;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align: center;width: 156px;" class="afternone">Status</th>

                      <th style="text-align: center;width: 98px;" class="noExport afternone">Action</th>

                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insuranceProperty as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                           {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                    {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">


                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                    {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                      {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                </table>

                <table class="table insurance-tab dvPassport3" id="examplenew3" style="display: none;width:100%;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align: center; width: 29px;" class="afternone">No </th>
                      <th style="text-align: center;width: 188px;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align: center;width: 821px;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align: center; display: none; width: 0px;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align: center; width: 114px;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align: center;width: 156px;" class="afternone">Status</th>

                      <th style="text-align: center;width: 98px;" class="noExport afternone">Action</th>

                    </tr>
                  </thead>
                  <tbody>
                    @foreach($insuranceAnnuity as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                        {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                           {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                          {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                    {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                             {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach
                    </tbody>
                  </table>

                  <table class="table insurance-tab dvPassport4" id="examplenew4" style="display: none;width:100%;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align: center; width: 29px;" class="afternone">No </th>
                      <th style="text-align: center;width: 188px;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align: center;width: 821px;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align: center; display: none; width: 0px;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align: center; width: 114px;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align: center;width: 156px;" class="afternone">Status</th>

                      <th style="text-align: center;width: 98px;" class="noExport afternone">Action</th>

                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insuranceBond as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                          {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>


                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                          {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                    {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>


                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                     {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                </table>
                  <table class="dvPassport5 table table-bordered" id="example5" style="display: none;width:100% !important">
                  <thead>
                    <tr class="content">
                      <th style="text-align:center;min-width: 40px; padding-right: 0px !important; width: 40px;">No </th>
                      <th style="text-align:center;width:150px; min-width:150px;">DMI Ins Co. ID</th>
                      <th class="busi_name" style="text-align: center;min-width: 290px;width: 532px">Insurance Co. Name</th>
                      <th class="" style="text-align: center;min-width: 100px;width: 100px;">Agency Code #</th>                      
                      <th class="business_email" style="text-align:center;display: none;">Type of Ins. Co.</th>
                      <th class="business_role" style="text-align:center;display: none;">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align: center; width: 159px;min-width: 160px;display: none;">Business In</th>
                      <th style="text-align: center; min-width: 100px;width: 100px;" class="clTelephone business_tel">Telephone</th>
                      <th style="text-align: center; min-width:70px;width:70px; ">Status</th>
                      <th style="text-align: center; min-width:65px;width:65px;" class="noExport">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insuranceWholesaler as $insure)
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap; text-align:center;"> <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" target="_blank" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                         <td></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                         <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>

                        <td style="text-align:center;">
                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    

                    @endforeach


                  </tbody>
                </table>
                <table class="dvPassport6 table table-bordered" id="example6" style="display: none;width:100% !important">
                  <thead>
                    <tr class="content">
                      <th style="text-align:center;min-width: 40px; padding-right: 0px !important; width: 40px;">No </th>
                      <th style="text-align:center;width:150px; min-width:150px;">DMI Ins Co. ID</th>
                      <th class="busi_name" style="text-align: center;min-width: 290px;width: 532px">Insurance Co. Name</th>
                      <th class="" style="text-align: center;min-width: 100px;width: 100px;">Agency Code #</th>                      
                      <th class="business_email" style="text-align:center;display: none;">Type of Ins. Co.</th>
                      <th class="business_role" style="text-align:center;display: none;">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align: center; width: 159px;min-width: 160px;display: none;">Business In</th>
                      <th style="text-align: center; min-width: 100px;width: 100px;" class="clTelephone business_tel">Telephone</th>
                      <th style="text-align: center; min-width:70px;width:70px; ">Status</th>
                      <th style="text-align: center; min-width:65px;width:65px;" class="noExport">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insuranceBroker as $insure)
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap; text-align:center;"> <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" target="_blank" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                         <td></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                         <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>

                        <td style="text-align:center;">
                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    

                    @endforeach


                  </tbody>
                </table>
                <div id="customPagination" style="float: right;margin-top: -35px;margin-right: 370px;">
                  <label style="float: left; margin-bottom: 0px;padding-top: 3px;" for="Input">Page: </label>
                  <input type="number" id="Input" min="1" value="1" style="width:50px;">
                  <button id="ToPage">Go</button>
                  </div>
              </div>
            </div>
            @elseif($emp->insurance_cmp_view_access == '1')
            <div class="col-md-12" style="padding:0px;">
              <div class="table-responsive secontabale" >
                <div class="col-md-3 pull-left-add">
                  <div class="dropdown">
                    <label>Filter: </label>
                    <label><select style="width: 95px;" class="form-control" id="ddlPassport">
                        <option value="" data-select2-id="19">Select</option>
                        <option value="all" data-select2-id="19">All</option>
                        <option value="L" data-select2-id="20">Life &amp; Health</option>
                        <option value="P" data-select2-id="21">Property &amp; Casualty</option>
                        <option value="A" data-select2-id="22">Annuity</option>
                        <option value="B" data-select2-id="23">Bond</option>
                      </select></label>
                  </div>
                </div>
                  <?php
                  if (isset(Auth::user()->id) != '') {
                    $emp = DB::table('employees')->where('id', Auth::user()->id)->first();
                  }

                  ?>
                  <div class="col-md-3 pull-right-add newwwright">
                    @if($userrights->insurance_cmp_add_access=='1')
                    <a href='{{url('/employee/insurancecompany/create')}}' class="btn btn-primary add_new_emp" style=";margin-top: 0px;margin-top: 0px;">Add Insurance Company</a>
                    @else
                    <a  href="#" data-toggle="modal" data-target="#UserrightsModal" class="btn btn-primary add_new_emp" style="margin-top: 0px;margin-top: 0px;">Add Insurance Company</a>
                    @endif
                  </div>
                  <div class="col-md-12 boxclass" style="white-space: nowrap;margin-top: 6px;position: relative;">
                    <input type="checkbox" name="" readonly class="color1" style="background: #CAE9D1;">&nbsp;&nbsp;Life & Health&nbsp;&nbsp;<input type="checkbox" class="color2" name="" readonly style="background: #C4DEFC;">&nbsp;&nbsp;&nbsp;&nbsp;Annuity&nbsp;&nbsp;<input type="checkbox" class="color3all" name="" readonly style="background: #F6CCD1;">&nbsp;&nbsp;Property & Casualty&nbsp;&nbsp;<input type="checkbox" name="" readonly class="color4" style="background: #FFF1C8;">&nbsp;&nbsp;Bond
                    <div class="col-md-12 pull-left-add insurecncecooa" id="checkbox_list" style="">
                      <input type="checkbox" name="bname" id="bname" checked>
                      <label for="bname">Insurance Co &nbsp;</label>
                      <input type="checkbox" id="cname" name="cname">
                      <label for="cname">Business In &nbsp;</label>
                      <input type="checkbox" id="bemail" name="bemail">
                      <label for="bemail">Type of Ins. Co &nbsp;</label>
                      <input type="checkbox" id="btel" name="btel" checked>
                      <label for="btel">Telephone &nbsp;</label>
                      <input type="checkbox" id="bteltole" name="bteltole">
                      <label for="bteltole">Ins. Co. Role &nbsp;</label>
                    </div>
                  </div>
                <table class="table dvPassport" id="examplenew" style="margin-bottom: 32px !important; width:100% !important;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align:center; width:1px;" class="afternone">No </th>
                      <th style="text-align:center;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align:center;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align:center;display: none;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align:center;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align:center;" class="afternone">Status</th>
                      <th style="text-align:center;" class="noExport afternone">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insurance as $insure)
                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none">@if($emp->insurance_cmp_edit_access == '1')<a href="{{route('insurancecompany.edit',$insure->id)}}"> @endif{{trim($insure->company_name)}}@if($emp->insurance_cmp_edit_access == '1')</a>@endif</td>
                          <td class="busi_role" style="display:none">Life & Health</td>
                          <!-- <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                          <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td> -->
                          <!-- <td>@if($insure->type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td> -->
                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                          <td class="busi_contactname" style="display: none;" @if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <!-- <td>{{$insure->email}}</td>-->
                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                              <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>



                          </td>
                        

                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                           <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                             {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          @if($emp->insurance_cmp_edit_access == '1')
                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @else
                          <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @endif
                          @if($emp->insurance_cmp_delete_access == '1')
                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                          {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @else
                          <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @endif
                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>
                    @endforeach


                  </tbody>

                </table>

                <table class="table dvPassport1" id="examplenew1" style="display: none;margin-bottom: 32px !important; width:100% !important;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align:center; width:1px;" class="afternone">No </th>
                      <th style="text-align:center;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align:center;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align:center;display: none;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align:center;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align:center;" class="afternone">Status</th>
                      <th style="text-align:center;" class="noExport afternone">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($insurancelife as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          @if($emp->insurance_cmp_edit_access == '1')
                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @else
                          <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @endif
                          @if($emp->insurance_cmp_delete_access == '1')
                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                          {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @else
                          <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @endif
                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                </table>

                <table class="table dvPassport2" id="examplenew2" style="display: none;margin-bottom: 32px !important; width:100% !important;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align:center; width:1px;" class="afternone">No </th>
                      <th style="text-align:center;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align:center;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align:center;display: none;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align:center;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align:center;" class="afternone">Status</th>
                      <th style="text-align:center;" class="noExport afternone">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($insuranceProperty as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>


                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>


                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                    {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          @if($emp->insurance_cmp_edit_access == '1')
                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @else
                          <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @endif
                          @if($emp->insurance_cmp_delete_access == '1')
                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                          {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @else
                          <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @endif
                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                </table>

                <table class="table dvPassport3" id="examplenew3" style="display: none;margin-bottom: 32px !important; width:100% !important;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align:center; width:1px;" class="afternone">No </th>
                      <th style="text-align:center;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align:center;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align:center;display: none;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align:center;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align:center;" class="afternone">Status</th>
                      <th style="text-align:center;" class="noExport afternone">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insuranceAnnuity as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          @if($emp->insurance_cmp_edit_access == '1')
                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @else
                          <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @endif
                          @if($emp->insurance_cmp_delete_access == '1')
                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                             {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @else
                          <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @endif
                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                </table>

                <table class="table dvPassport4" id="examplenew4" style="display: none;margin-bottom: 32px !important; width:100% !important;">
                  <div class="clearfix"></div>
                  <thead>
                    <tr>
                      <th style="text-align:center; width:1px;" class="afternone">No </th>
                      <th style="text-align:center;" class="afternone">DMI Ins Co. ID</th>
                      <th style="text-align:center;display: none;" class="afternone busi_name">Insurance Co. Name</th>
                      <th style="text-align:center;display: none;" class="afternone business_email">Type of Ins. Co.</th>
                      <th style="text-align:center;display: none;" class="afternone business_role">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none;">Business In</th>
                      <th style="text-align:center;" class="clTelephone afternone business_tel">Telephone</th>
                      <th style="text-align:center;" class="afternone">Status</th>
                      <th style="text-align:center;" class="noExport afternone">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($insuranceBond as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')
                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                    <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            @if($emp->insurance_cmp_edit_access == '1')

                            <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @else
                            <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            @endif
                            @if($emp->insurance_cmp_delete_access == '1')
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @else
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            @endif
                            <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      }
                      ?>


                    <? } else { ?>
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap;text-align:center;"><a href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                            $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                            $result1 = implode(', ', $parts1);
                            ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                                                  <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          @if($emp->insurance_cmp_edit_access == '1')
                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @else
                          <a class="btn-action"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          @endif
                          @if($emp->insurance_cmp_delete_access == '1')
                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                          {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @else
                          <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          @endif
                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                </table>
                  <table class="dvPassport5 table table-bordered" id="example5" style="display: none;width:100% !important">
                  <thead>
                    <tr class="content">
                      <th style="text-align:center;min-width: 40px; padding-right: 0px !important; width: 40px;">No </th>
                      <th style="text-align:center;width:150px; min-width:150px;">DMI Ins Co. ID</th>
                      <th class="busi_name" style="text-align: center;min-width: 290px;width: 532px">Insurance Co. Name</th>
                      <th class="" style="text-align: center;min-width: 100px;width: 100px;">Agency Code #</th>                      
                      <th class="business_email" style="text-align:center;display: none;">Type of Ins. Co.</th>
                      <th class="business_role" style="text-align:center;display: none;">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align: center; width: 159px;min-width: 160px;display: none;">Business In</th>
                      <th style="text-align: center; min-width: 100px;width: 100px;" class="clTelephone business_tel">Telephone</th>
                      <th style="text-align: center; min-width:70px;width:70px; ">Status</th>
                      <th style="text-align: center; min-width:65px;width:65px;" class="noExport">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insuranceWholesaler as $insure)
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap; text-align:center;"> <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" target="_blank" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                         <td></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                         <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>

                        <td style="text-align:center;">
                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    

                    @endforeach


                  </tbody>
                </table>
                <table class="dvPassport6 table table-bordered" id="example6" style="display: none;width:100% !important">
                  <thead>
                    <tr class="content">
                      <th style="text-align:center;min-width: 40px; padding-right: 0px !important; width: 40px;">No </th>
                      <th style="text-align:center;width:150px; min-width:150px;">DMI Ins Co. ID</th>
                      <th class="busi_name" style="text-align: center;min-width: 290px;width: 532px">Insurance Co. Name</th>
                      <th class="" style="text-align: center;min-width: 100px;width: 100px;">Agency Code #</th>                      
                      <th class="business_email" style="text-align:center;display: none;">Type of Ins. Co.</th>
                      <th class="business_role" style="text-align:center;display: none;">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align: center; width: 159px;min-width: 160px;display: none;">Business In</th>
                      <th style="text-align: center; min-width: 100px;width: 100px;" class="clTelephone business_tel">Telephone</th>
                      <th style="text-align: center; min-width:70px;width:70px; ">Status</th>
                      <th style="text-align: center; min-width:65px;width:65px;" class="noExport">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    @foreach($insuranceBroker as $insure)
                      <tr>
                        <td style="text-align:center">{{$loop->index+1}}</td>
                        <td style="white-space: nowrap; text-align:center;"> <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->insuranceid}}</a></td>
                        <td class="business_name" style="display:none"><a class="btn-action" target="_blank" href="{{route('insurancecompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                         <td></td>
                        <?php
                        $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                        $result12 = str_replace("-", " & ", $result);
                        ?>
                        <td class="busi_role" style="display:none">{{$result12}}</td>

                        <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                        <td class="busi_contactname" style="display: none;">
                          @if($insure->sub_type_of_insurance_company) <?php
                                                                      $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                                                                      $result1 = implode(', ', $parts1);
                                                                      ?>{{$result1}} @else - @endif</td>

                        <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                         <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="background-color:white;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="background-color:#00ffff;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="background-color:#FFFF00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="background-color:#ffff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="background-color:#ffc600;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="background-color:#fef99b;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="background-color:#c6ff00;color:black" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a>  @elseif($insure->itype == 'Only Through Wholesaler') <a class="action_btn btn_delete"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="Only Through Wholesaler">OTW</a> @elseif($insure->itype == 'Otw_Appointed') <a class="action_btn btn_delete" style="background-color:rgb(55 228 225);color:black"  href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}" data-toggle="tooltip" data-placement="top" title="OTW Appointed">OTW Appointed</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="{{ url('employee/insurancecompany/' . $insure->id . '/edit?tab=9&question=3') }}">{{ucfirst($insure->itype)}}</a> @endif </td>

                        <td style="text-align:center;">
                          <a class="btn-action" href="{{route('insurancecompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancecompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          <form action="{{ route('insurancecompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    

                    @endforeach


                  </tbody>
                </table>

                <div id="customPagination" style="float: right;margin-top: -35px;margin-right: 11px;">
                  <label style="float: left;" for="Input">Page: </label>
                  <input type="number" id="Input" min="1" value="1" style="width:50px;">
                  <button id="ToPage">Go</button>
                  </div>

              </div>
            </div>
            @else
            <h3 style="text-align: center;">You have no access. Please ask administrator.</h3>
            @endif
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    var insurance_cmp_edit_access = "{{$emp->insurance_cmp_edit_access}}";
    var insurance_cmp_delete_access = "{{$emp->insurance_cmp_delete_access}}";
    var SearchableFalseArray = [0];
    if (insurance_cmp_edit_access == '1' || insurance_cmp_delete_access == '1') {
      SearchableFalseArray = [0, 8];
    }
    var table = $('#sampleTable4').DataTable({
      dom: 'Bfrtip',
      "oLanguage": {
        "sSearch": "Search"
      },
      "columnDefs": [{
          "searchable": true,
          "orderable": true,
          "targets": [1, 2, 3, 4, 5, 6, 7]
        },
        {
          "searchable": false,
          "orderable": false,
          "targets": SearchableFalseArray
        }
      ],
      "order": [
        [1, 'asc']
      ],
      buttons: [{
          extend: 'copyHtml5',
          text: '<img src="{{ asset('/public/admincss/img/icon_copy.png') }}">',
          titleAttr: 'Copy',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'excelHtml5',
          title: 'List of Insurance Company',
          text: '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',
          titleAttr: 'Excel',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'csvHtml5',
          title: 'List of Insurance Company',
          text: '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',
          titleAttr: 'CSV',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'pdfHtml5',
          title: 'List of Insurance Company',
          text: '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',
          titleAttr: 'PDF',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'print',
          text: '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',
          titleAttr: 'Print',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        }
      ]

    });
  });
</script>
<script>
  window.addEventListener('scroll', function() {
    var fixedElement = document.querySelector('.fixed-element');
    var content = document.querySelector('.content');

    if (window.scrollY > content.offsetTop - fixedElement.clientHeight) {
      fixedElement.classList.add('scrolling');
    } else {
      fixedElement.classList.remove('scrolling');
    }
  });
</script>

<style>
  .scrolling {
    position: relative !important;
    top: auto;

  }
</style>
<script type="text/javascript">
  $("#ddlPassport").change(function() {
    if ($('#ddlPassport option:selected').val() == 'L') {
      $('.dvPassport').hide();
      $('.dvPassport1').show();
      $('.dvPassport2').hide();
      $('.dvPassport3').hide();
      $('.dvPassport4').hide();
    } else if ($('#ddlPassport option:selected').val() == 'P') {

      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').show();
      $('.dvPassport3').hide();
      $('.dvPassport4').hide();
    } else if ($('#ddlPassport option:selected').val() == 'A') {
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').hide();
      $('.dvPassport3').show();
      $('.dvPassport4').hide();
    } else if ($('#ddlPassport option:selected').val() == 'B') {
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').hide();
      $('.dvPassport3').hide();
      $('.dvPassport4').show();
    } else if ($('#ddlPassport option:selected').val() == 'all') {
      $('.dvPassport').show();
      $('.dvPassport1').hide();
      $('.dvPassport2').hide();
      $('.dvPassport3').hide();
      $('.dvPassport4').hide();
    }
  });
  var firstpage = "<?php echo request()->get('type'); ?>";
  if (firstpage == '1') {
    $('.dvPassport').hide();
    $('.dvPassport1').hide();
    $('.dvPassport2').show();
    $('.dvPassport3').hide();
    $('.dvPassport4').hide();
    $('.dvPassport5').hide();
    $('.dvPassport6').hide();
  } else if (firstpage == '2') {
    $('.dvPassport').hide();
    $('.dvPassport1').show();
    $('.dvPassport2').hide();
    $('.dvPassport3').hide();
    $('.dvPassport4').hide();
    $('.dvPassport5').hide();
    $('.dvPassport6').hide();

  } else if (firstpage == '3') {
    $('.dvPassport').hide();
    $('.dvPassport1').hide();
    $('.dvPassport2').hide();
    $('.dvPassport3').show();
    $('.dvPassport4').hide();
    $('.dvPassport5').hide();
    $('.dvPassport6').hide();
  } else if (firstpage == '4') {
    $('.dvPassport').hide();
    $('.dvPassport1').hide();
    $('.dvPassport2').hide();
    $('.dvPassport3').hide();
    $('.dvPassport4').show();
    $('.dvPassport5').hide();
    $('.dvPassport6').hide();
  } else if (firstpage == '5') {
    $('.dvPassport').hide();
    $('.dvPassport1').hide();
    $('.dvPassport2').hide();
    $('.dvPassport3').hide();
    $('.dvPassport4').hide();
    $('.dvPassport5').show();
    $('.dvPassport6').hide();
  } else if (firstpage == '6') {
    $('.dvPassport').hide();
    $('.dvPassport1').hide();
    $('.dvPassport2').hide();
    $('.dvPassport3').hide();
    $('.dvPassport4').hide();
    $('.dvPassport5').hide();
  }
</script>
<script>
  $(document).ready(function() {
    var table2 = $('#example').DataTable({
           dom: 'Bfrtlip', 
           "columnDefs": [{
               "searchable": true,
               "orderable": true,
               "targets": 0
           }],
      
       buttons: [{
               extend: 'copyHtml5',
               text: '<img src="{{ asset('/public/admincss/img/icon_copy.png') }}">',
               titleAttr: 'Copy',
               exportOptions: {
                   columns: "thead th:not(.noExport)"
               }
           },
           {
               extend: 'excelHtml5',
               text: '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',
               titleAttr: 'Excel',
               exportOptions: {
                   columns: "thead th:not(.noExport)"
               }
           },
           {
               extend: 'csvHtml5',
               text: '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',
               titleAttr: 'CSV',
               exportOptions: {
                   columns: "thead th:not(.noExport)"
               }
           },
           {
               extend: 'pdfHtml5',
               text: '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',
               titleAttr: 'PDF',
               exportOptions: {
                   columns: "thead th:not(.noExport)"
               }
           },
           {
               extend: 'print',
               text: '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',
               titleAttr: 'Print',
               exportOptions: {
                   columns: "thead th:not(.noExport)"
               }
           }
       ]
       
       });
         $('.paginate_input').on('change blur keyup keydown',function(){
     
       
          if ($("#bname").is(":checked")) {
            $(".busi_name").show();
            $(".business_name").show();
          } else {
            $(".busi_name").hide();
            $(".business_name").hide();
          }
 
 
          if ($("#btel").is(":checked")) {
            $(".business_tel").show();
            $(".busi_tel").show();
          } else {
            $(".business_tel").hide();
            $(".busi_tel").hide();
          }
 
 
 
          if ($("#cname").is(":checked")) {
            $(".business_contactname").show();
            $(".busi_contactname").show();
          } else {
            $(".business_contactname").hide();
            $(".busi_contactname").hide();
          }
 
 
 
          if ($("#bemail").is(":checked")) {
            $(".business_email").show();
            $(".busi_email").show();
          } else {
            $(".business_email").hide();
            $(".busi_email").hide();
          }
 
 
          if ($("#bteltole").is(":checked")) {
            $(".business_role").show();
            $(".busi_role").show();
          } else {
            $(".business_role").hide();
            $(".busi_role").hide();
          }
   
 
    });
 
    $(document).on('click', '.paginate_button', function () {
     
          if ($("#bname").is(":checked")) {
            $(".busi_name").show();
            $(".business_name").show();
          } else {
            $(".busi_name").hide();
            $(".business_name").hide();
          }
 
 
          if ($("#btel").is(":checked")) {
            $(".business_tel").show();
            $(".busi_tel").show();
          } else {
            $(".business_tel").hide();
            $(".busi_tel").hide();
          }
 
          if ($("#cname").is(":checked")) {
            $(".business_contactname").show();
            $(".busi_contactname").show();
          } else {
            $(".business_contactname").hide();
            $(".busi_contactname").hide();
          }
   
 
 
          if ($("#bemail").is(":checked")) {
            $(".business_email").show();
            $(".busi_email").show();
          } else {
            $(".business_email").hide();
            $(".busi_email").hide();
          }
 
 
          if ($("#bteltole").is(":checked")) {
            $(".business_role").show();
            $(".busi_role").show();
          } else {
            $(".business_role").hide();
            $(".busi_role").hide();
          }
 
    });
  });
  $(document).ready(function() {
	var firstpage = "<?php echo request()->get('type'); ?>";

      if (firstpage == '1') {


      var table = $('#examplenew2').DataTable( {
        dom: 'Bfrtlip',
      "columnDefs": [ {
          "searchable": true,
          "orderable": true,
          "targets": 0
        } ],
        pagingType: 'full_numbers',
          lengthMenu: [10, 25, 50, 100],
          pageLength: 10, // Default number of records per page
        "order": [[ 0, 'asc' ]],
		
			} );
      } else if(firstpage == '2') {
        var table = $('#examplenew1').DataTable( {
        dom: 'Bfrtlip',
      "columnDefs": [ {
          "searchable": true,
          "orderable": true,
          "targets": 0
        } ],
        pagingType: 'full_numbers',
          lengthMenu: [10, 25, 50, 100],
          pageLength: 10, // Default number of records per page
        "order": [[ 0, 'asc' ]],
		
			} );
      } else if(firstpage == '3') {
        var table = $('#examplenew3').DataTable( {
        dom: 'Bfrtlip',
      "columnDefs": [ {
          "searchable": true,
          "orderable": true,
          "targets": 0
        } ],
        pagingType: 'full_numbers',
          lengthMenu: [10, 25, 50, 100],
          pageLength: 10, // Default number of records per page
        "order": [[ 0, 'asc' ]],
		
			} );
      } else if(firstpage == '4') {
        var table = $('#examplenew4').DataTable( {
        dom: 'Bfrtlip',
      "columnDefs": [ {
          "searchable": true,
          "orderable": true,
          "targets": 0
        } ],
        pagingType: 'full_numbers',
          lengthMenu: [10, 25, 50, 100],
          pageLength: 10, // Default number of records per page
        "order": [[ 0, 'asc' ]],
		
			} );
      } else if(firstpage == '5') {
        var table = $('#examplenew5').DataTable( {
        dom: 'Bfrtlip',
      "columnDefs": [ {
          "searchable": true,
          "orderable": true,
          "targets": 0
        } ],
        pagingType: 'full_numbers',
          lengthMenu: [10, 25, 50, 100],
          pageLength: 10, // Default number of records per page
        "order": [[ 0, 'asc' ]],
		
			} );
      } else if(firstpage == '6') {
        var table = $('#examplenew6').DataTable( {
        dom: 'Bfrtlip',
      "columnDefs": [ {
          "searchable": true,
          "orderable": true,
          "targets": 0
        } ],
        pagingType: 'full_numbers',
          lengthMenu: [10, 25, 50, 100],
          pageLength: 10, // Default number of records per page
        "order": [[ 0, 'asc' ]],
		
			} );
      } else {
      
	var table = $('#examplenew').DataTable( {
		dom: 'Bfrtlip',
	"columnDefs": [ {
			"searchable": true,
			"orderable": true,
			"targets": 0
		} ],
    pagingType: 'full_numbers',
      lengthMenu: [10, 25, 50, 100],
      pageLength: 10, // Default number of records per page
		"order": [[ 0, 'asc' ]],
		
			} );
      }

			// Custom pagination logic
			$('#ToPage').on('click', function() {
				var pageNumber = parseInt($('#Input').val(), 10) - 1; // DataTables is zero-based
				if (!isNaN(pageNumber) && pageNumber >= 0 && pageNumber < table.page.info().pages) {
					table.page(pageNumber).draw('page');
				}
			});

		} );
    
  $("#bname").click(function() {
    if ($(this).is(":checked")) {
      $(".busi_name").show();
      $(".business_name").show();
    } else {
      $(".busi_name").hide();
      $(".business_name").hide();
    }
  });

  $("#btel").click(function() {
    if ($(this).is(":checked")) {
      $(".business_tel").show();
      $(".busi_tel").show();
    } else {
      $(".business_tel").hide();
      $(".busi_tel").hide();
    }
  });


  $("#cname").click(function() {
    if ($(this).is(":checked")) {
      $(".business_contactname").show();
      $(".busi_contactname").show();
    } else {
      $(".business_contactname").hide();
      $(".busi_contactname").hide();
    }
  });


  $("#bemail").click(function() {
    if ($(this).is(":checked")) {
      $(".business_email").show();
      $(".busi_email").show();
    } else {
      $(".business_email").hide();
      $(".busi_email").hide();
    }
  });

  $("#bteltole").click(function() {
    if ($(this).is(":checked")) {
      $(".business_role").show();
      $(".busi_role").show();
    } else {
      $(".business_role").hide();
      $(".busi_role").hide();
    }
  });





  var defaultcompany = document.getElementById("bname").value;
  if (defaultcompany == 'on') {
    $(".busi_name").show();
    $(".business_name").show();
  }
  var defaultcompatel = document.getElementById("btel").value;
  if (defaultcompatel == 'on') {
    $(".business_tel").show();
    $(".busi_tel").show();
  }
</script>
<style type="text/css">
  /* .dataTables_length {
    margin-top: 10px;
    margin-left: 20px;
  } */
  input[type="search"]:focus {
    background-color: rgb(255, 250, 205) !important;
    outline: none;
}
  div#examplenew_filter {
    position: absolute;
    top: -85px;
    z-index: 999;
    left: 240px;
}

  div.dataTables_wrapper div.dataTables_filter {
    /* text-align: right !important; */
    /* margin-left: 162px; */
    /* margin-top: -40px; */
  }

  div#example_filter {
    margin-bottom: 30px;
  }

  /* div#examplenew_filter {
    margin-bottom: 30px;
  } */

  th.business_role.sorting {
    width: 150px !important;
  }

  th.business_contactname.sorting {
    width: 100px !important;
  }

  th.business_email.sorting {
    width: 150px !important;
  }

  div.dataTables_wrapper div.dataTables_paginate {
    white-space: nowrap;
    text-align: right;

  }
</style>
@endsection()