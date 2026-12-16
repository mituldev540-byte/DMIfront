@extends('broker-agent.brokerlayouts.app')
@section('main-content')
<!-- MAIN -->
<style>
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
    width: 180px;
  }

  .dataTables_length {
    margin-top: 10px;
    margin-left: 20px;
  }

  div.dataTables_wrapper div.dataTables_paginate {
    margin: 0;
    white-space: nowrap;
    text-align: right;
    margin-top: -38px;
  }

  div.dataTables_wrapper div.dataTables_filter {
    text-align: right;
    /* margin-left: -160px; */
  }

  div#example_filter {
    margin-bottom: 10px;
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

  .last-checkbox {
    position: unset;
    margin: 0 !important;
    width: 100%;
    text-align: end;
    margin-bottom: 20px !important;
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
    display: inline-block;
    width: 100%;
    float: none;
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
  }

  .last-checkbox .check-boxes.f-check.check-list .list-box {
    width: 100%;
    display: flex;
    flex-wrap: nowrap;

  }

  .table-responsive.Insurance-table {
    margin-top: -30px;
  }

  .modal-header h4 {
    white-space: nowrap;
  }
  #example_filter {	position: relative;	z-index: 11;	width: auto;	float: right;}

  @media (max-width:1630px) {
    .col-md-12.pull-right-add.responsive_checkbox.last-checkbox {
      display: block;
    }

    .table-responsive.Insurance-table {
      margin-top: 0px;
    }

    .table-responsive.Insurance-table .top {
      position: absolute;
      top: -34px;
      right: 0;
    }
  }

  @media (max-width:1450px) {
    .table-responsive{overflow: hidden !important;}
    .table-responsive .table{display: block; overflow-x: auto !important;}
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

    #customPagination {
      margin-top: -33px !important;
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
    #customPagination {
      margin-top: 5px !important;
      text-align: right;
      width: 100%;
    }

    .content-header>h1 {
      font-size: 20px;
    }

    .last-checkbox .check-boxes {
      flex-wrap: wrap;
      row-gap: 5px;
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

</style>
<style>
  .col-md-12.main {
    width: 100% !important;
    background-color: transparent !important;
    padding-top: 0 !important;
  }
  #example_filter {
    position: absolute;
    top: -105px;
    left: 170px;
  }
  .col-md-12.pull-right-add.responsive_checkbox.last-checkbox {
    display: flex;
    align-items: center;
    justify-content: space-between;
    /* margin-bottom: 5px !important; */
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
    @media (max-width: 400px) {
            #exampleModal .table-responsive  {overflow-x: hidden;}
            #exampleModal .table-responsive table{ display: block; overflow-x: auto !important;}
        }
    .table > tbody > tr > td{
        padding: 6px 8px 6px 8px !important;
        vertical-align: middle;
    }
    .dataTables_length, .dataTables_info,.dataTables_paginate {display: inline-block;vertical-align: middle;padding-top: 0px;}
    .dataTables_length, .dataTables_info {width: 25%; margin-bottom: 20px;}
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
    .table > tbody > tr > td, .table > tfoot > tr > td {
        line-height: 20px !important;
        /* height: 15px !important; */
        padding: 10px 5px !important;
        vertical-align: inherit;
    }
</style>



<div class="main">
  <!-- MAIN CONTENT -->
  <section class="content-header">
    <h1 class="panel-title">List of Insurance Company / Wholesaler<span style="float:right;">View / Edit</span></h1>
  </section>
  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <div class="panel-body" style="padding:0px;">
          <div class="">

            <div class="col-md-12">

              <div class="row">
                @if ( session()->has('success') )
                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                @endif
              </div>

            </div>

            <div class="col-md-12 main"style="min-height: auto;">
              <div class="left-box">
                <div class="dropdown">
                  <label>Filter: </label>
                  <label>
                    <select style="width: 95px;" class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                      <option value="all" data-select2-id="19">All</option>
                      <option value="L" data-select2-id="20">Life &amp; Health</option>
                      <option value="P" data-select2-id="21">Property &amp; Casualty</option>
                      <option value="A" data-select2-id="22">Annuity</option>
                      <option value="B" data-select2-id="23">Bond</option>
                    </select>
                  </label>
                </div>
                <div class="add-companey" style="width:18%;">
                  <a href="{{url('/broker-agent/agentcompany/create')}}" class="btn btn-primary btn-block add_new_emp add-insurance-btn1">Add Insurance Company</a>

                </div>
              </div>
              <div class="right-box">

                <div class="col-md-12 col-xs-12 pull-right-add responsive_checkbox last-checkbox" style="white-space: nowrap;padding:0">
                  <div class="check-boxes f-check check-list">
                    <div class="list-box">
                      <div class="list-item">
                        <input type="checkbox" name="" readonly class="color1" style="background: #CAE9D1;"><span>Life & Health</span>
                      </div>

                      <div class="list-item">
                        <input type="checkbox" class="color2" name="" readonly style="background: #C4DEFC;"><span>Annuity</span>
                      </div>
                      <div class="list-item">
                        <input type="checkbox" class="color3all" name="" readonly style="background: #F6CCD1;"><span>Property & Casualty</span>
                      </div>
                      <div class="list-item">
                        <input type="checkbox" name="" readonly class="color4" style="background: #FFF1C8;"><span>Bond </span><br />
                      </div>
                    </div>
                    <div class="add-btn-box" >
                      <a href='{{url('/broker-agent/agentcompany/create')}}' class="btn btn-primary btn-block add_new_emp add-insurance-btn2">Add Insurance Company</a>
                    </div>
                  </div>

                  <div class="pull-left-add check-boxes" id="checkbox_list">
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
              </div>
            </div>
            <div class="col-md-12" style="padding:0px;">

              <div class="table-responsive Insurance-table">
                <table class="table table-bordered" id="example" style="width:100% !important">
                  <!-- <div class="col-md-3 pull-right-add fixed-element" style="position: fixed;margin-left: -36px;margin-top: 10px;width: 15%;margin-top: 12px;">
                    <a href='{{url('/Ganesh-Admin/insurance/create')}}' class="btn btn-primary btn-block add_new_emp" style="margin-top: -9px;">Add Insurance Company</a>

                  </div>
                  <div class="col-md-12 pull-right-add responsive_checkbox last-checkbox" style="white-space: nowrap;margin-top: 6px;margin-left: 162px;">
                    <input type="checkbox" name="" readonly class="color1" style="background: #CAE9D1;">&nbsp;&nbsp; <span>Life & Health</span> &nbsp;&nbsp;<input type="checkbox" class="color2" name="" readonly style="background: #C4DEFC;">&nbsp;&nbsp;&nbsp;&nbsp;<span>Annuity&nbsp;&nbsp;</span><input type="checkbox" class="color3all" name="" readonly style="background: #F6CCD1;">&nbsp;&nbsp;<span>Property & Casualty</span>&nbsp;&nbsp;<input type="checkbox" name="" readonly class="color4" style="background: #FFF1C8;">&nbsp;&nbsp;<span>Bond </span><br />
                    <div class="col-md-12 pull-left-add" id="checkbox_list">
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
                  </div> -->
                  <thead>
                    <tr class="content">
                      <th style="text-align:center;">No </th>
                      <th style="text-align:center;width:80px; min-width:170px;">DMI Ins Co. ID</th>
                      <th class="busi_name" style="text-align:center;display:none; min-width:400px;">Insurance Co. Name</th>
                      <th class="business_email" style="text-align:center;display: none;">Type of Ins. Co.</th>
                      <th class="business_role" style="text-align:center;display: none;">Ins. Co. Role</th>
                      <th class="business_contactname" style="text-align:center;display: none; width:100px !important;">Business In</th>
                      <th style="text-align:center; min-width:170px;" class="clTelephone business_tel">Telephone</th>
                      <th style="text-align:center; min-width:170px;">Status</th>
                      <th style="text-align:center;" class="noExport">Action</th>
                    </tr>
                  </thead>
                  <tbody class="dvPassport">
                    @foreach($insurance as $insure)
                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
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
                        <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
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
                        <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>

                  <tbody class="dvPassport1" style="display: none;">

                    @foreach($insurancelife as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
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
                        <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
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
                        <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                  <tbody class="dvPassport2" style="display: none;">

                    @foreach($insuranceProperty as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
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
                        <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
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
                        <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                  <tbody class="dvPassport3" style="display: none;">

                    @foreach($insuranceAnnuity as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('agentcompany.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('agentcompany.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('agentcompany.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('agentcompany.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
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
                        <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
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
                        <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          <form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                  <tbody class="dvPassport4" style="display: none;">

                    @foreach($insuranceBond as $insure)

                    <?php
                    $typeoflice = explode(',', $insure->type_of_insurance_company);
                    $counttype = count($typeoflice);
                    if ($counttype == '1') {
                      if ($insure->type_of_insurance_company == 'Life-Health') { ?>
                        <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Life & Health</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>
                      <?php } elseif ($insure->type_of_insurance_company == 'Annuity') {
                      ?>
                        <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Property-Casualty') {
                      ?>
                        <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">Property & Casualty</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>

                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>


                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                          </td>
                        </tr>

                      <?php
                      } elseif ($insure->type_of_insurance_company == 'Bond') {
                      ?>
                        <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td>
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                          <td class="busi_role" style="display:none">{{$insure->type_of_insurance_company}}</td>

                          <td class="busi_email" style="display:none;">{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>


                          <td class="busi_contactname" style="display: none;">@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>

                          <td class="busi_tel" style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                            <form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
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
                        <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                        <td class="business_name" style="display:none"><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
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
                        <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black;" href="">Appointed</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                        <td style="text-align:center;">
                          <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                          <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                          <form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                          </form>
                        </td>
                      </tr>
                    <?php }
                    ?>

                    @endforeach


                  </tbody>
                </table>
                
              </div>
            </div>

            <!--<div class="col-md-12">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="dataTables_info" id="sampleTable3_info" role="status" aria-live="polite">Showing 1 to 4 of 4 entries</div>
                    </div>
                    <div class="col-md-8">
                      <nav aria-label="Page navigation example " class="pull-right">
                        <ul class="pagination">
                          <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                          <li class="page-item"><a class="page-link" href="#">1</a></li>
                          <li class="page-item"><a class="page-link" href="#">2</a></li>
                          <li class="page-item"><a class="page-link" href="#">3</a></li>
                          <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                      </nav>
                    </div>
                  </div>
                </div>-->

          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<script>
  $(document).ready(function() {
    var table = $('#sampleTable4').DataTable({
      "dom": 'Bfrtip',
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
          "targets": [0, 8]
        }
      ],
      "pageLength": 10,

      "pagingType": 'full_numbers',
      "language": {
        "oPaginate": {
          "sNext": '<i class="fa fa-forward"></i>',
          "sPrevious": '<i class="fa fa-backward"></i>',
          "sFirst": '<i class="fa fa-step-backward"></i>',
          "sLast": '<i class="fa fa-step-forward"></i>'
        }
      },
      "order": [
        [1, 'asc']
      ],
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
    $('#goToPage').on('click', function() {
        var pageNumber = parseInt($('#pageInput').val(), 10) - 1; // DataTables is zero-based
        if (!isNaN(pageNumber) && pageNumber >= 0 && pageNumber < table.page.info().pages) {
            table.page(pageNumber).draw('page');
        }
    });
    $('input.global_filter').on('keyup click', function() {
      filterGlobal();
    });

    $('input.column_filter').on('keyup click', function() {
      filterColumn($(this).parents('tr').attr('data-column'));
    });
    table.on('order.dt search.dt', function() {
      table.column(0, {
        search: 'applied',
        order: 'applied'
      }).nodes().each(function(cell, i) {
        cell.innerHTML = i + 1;
      });
    }).draw();

  });

  function filterGlobal() {
    $('#example').DataTable().search(
      $('#global_filter').val(),
      $('#global_regex').prop('checked'),
      $('#global_smart').prop('checked')
    ).draw();
  }

  function filterColumn(i) {
    $('#example').DataTable().column(i).search(
      $('#col' + i + '_filter').val(),
      $('#col' + i + '_regex').prop('checked'),
      $('#col' + i + '_smart').prop('checked')
    ).draw();
  }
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
  } else if (firstpage == '2') {
    $('.dvPassport').hide();
    $('.dvPassport1').show();
    $('.dvPassport2').hide();
    $('.dvPassport3').hide();
    $('.dvPassport4').hide();

  } else if (firstpage == '3') {
    $('.dvPassport').hide();
    $('.dvPassport1').hide();
    $('.dvPassport2').hide();
    $('.dvPassport3').show();
    $('.dvPassport4').hide();
  } else if (firstpage == '4') {
    $('.dvPassport').hide();
    $('.dvPassport1').hide();
    $('.dvPassport2').hide();
    $('.dvPassport3').hide();
    $('.dvPassport4').show();
  }
</script>
<script>
  $(document).ready(function() {
    $('#example').DataTable({
      "dom": '<"top"f>rt<"bottom"lp>',
      "oLanguage": {
        "sSearch": "Search"
      },
      "columnDefs": [{
          "searchable": true,
          "orderable": true,
          "targets": [1, 2, 3, 4, 5, 6, 7]
        },
        {
          "searchable": true,
          "orderable": true,
          "targets": [0, 8]
        }
      ],

      pagingType: 'full_numbers',
      lengthMenu: [10, 25, 50, 100],
      pageLength: 10, // Default number of records per page
    });
  });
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


@endsection()