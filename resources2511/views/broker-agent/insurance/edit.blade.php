@extends('broker-agent.brokerlayouts.app')
@section('main-content')
<style>
    .form-group.d-flex {
        display: flex;
    }
    .btn-success, .btn-primary {
        color: #444 !important;
        font-weight: 600 !important;
        background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;
        /* padding: 3px 6px !important; */
        font-size: 13px !important;
    }
    .form-tab label {
        padding: 7px 0 !important;
    }
    .nav-tabs > li > a:first-child {
        margin: 4px 2px 0 2px;
        background-color: #FFF !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border: 2px solid #29abe2;
        outline: 0;
    }
    .select2-container--default .select2-selection--multiple {
        background-color: white;
        /* border: 1px solid #aaa; */
        border-radius: 0px;
        cursor: text;
    }
    #sampleTable3categroyposition_length, #sampleTable3categroyposition_info {
        width: 50% !important;
    }
    .btn-success {
        margin-bottom: 0px;      
    }
    .form-control, .form-control-insu {
        height: 34px;
    }
    .nav-tabs > li {
        width: 25%;
    }
    .nav-tabs > li > a:hover {
        border-color: #075387;
        color: #075387;
        background-color: #0cd1f1;
    }
    .btn {
        padding: 4px 10px;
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
        margin-right:0px;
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
        /* border-top: 3px solid #4cabe2c2 !important; */
        box-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);
        background-color: #075387;
        background-clip: border-box;
        border: 0 solid rgba(0, 0, 0, .125);
        border-radius: 0.25rem;
    }
    .panel .panel-heading .panel-title {
        padding: 0px;
    }
    .panel-title > a {
        display: block;
        font-size: 17px !important;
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
    .modal-body {
        width: 100% !important;
    }
    .panel-group .panel+.panel {
    margin-top: -3px;
    }
    @media (min-width: 992px) {
        .col-md-12 {
            /* width: 100%; */
        }
    }
        #TasktodoDataTable_wrapper > .dt-buttons {
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
            margin-top: 0px;
            margin-right: 140px;
        }

        /* .d-flex {
        display: flex;
    } */
    .tab-pane {
        padding: 0;
    }
    #QuestionDataTable2_wrapper > .dt-buttons {
        margin-right: 100px;
    }
    #basicExampleModal3 .table-responsive, #basicExampleModal4 .table-responsive {
        margin-top: 0 !important;
    }
    .dataTables_filter {
        display: block;
        width: auto;
        margin-bottom: 10px;
    }
    .select2-container--default .select2-selection--single {
        /* background-color: #fff; */
        border: 2px solid #29abe2;
        border-radius: 0;
    }
    .add-rating {
        float: right;
        margin-bottom: 0 !important;
        position: relative;
        z-index: 1;
        margin-right: 0 !important;
    }
    .dataTables_length, .dataTables_info {
        width: 25% !important;
        display: inline-block;
    }
    .modal .dataTables_info {width: 50% !important;}

    .form-control:active,
    .form-control:focus,
    .form-control:focus:active {
        background-color: rgb(255, 250, 205) !important;
    }

    li.nav-item.navActive {
        width: -webkit-fill-available;
    }

    .nav.nav-tabs li {
        padding: 2px;
    }

    .nav.nav-tabs li a {
        font-size: 17px;
    }

    .align_text {
        text-align: right;
        padding-left: 0 !important;
    }

    .col-md-6.mar {
        margin-bottom: 20px !important;
    }

    .product_check_box {
        justify-content: space-between;
    }

    .ui-corner-all {
        display: flex;
        justify-content: space-between;
    }

    .input-symbol-percent {
        position: relative;
    }

    .input-symbol-percent input {
        padding-right: 19px;
    }

    .input-symbol-percent:after {
        position: absolute;
        top: 7px;
        content: "%";
        right: 5px;
    }

    .select2-container--default .select2-results__option[aria-disabled=true] {
        display: none;
    }

    .checkbox-inline,
    .radio-inline {
        margin-top: 0;
        margin-left: 10px;
    }

    .RatingTab .select2-container {
        width: 100% !important;
    }

    .btn-set-panel {
        display: flex;
        width: 100%;
    }

    .save_product_modal {
        padding-left: 0 !important;
    }

    .industry_title {
        width: 70%;
    }

    .btn-set-panel .btn-flex {
        width: 30%;
        display: flex;
        justify-content: space-between;
    }

    .btn-set-head {
        float: left;
    }

    .btn-set-head input,
    .btn-set-head a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 75px;
        height: 35px;
        margin-bottom: 0;
    }

    .panel-group .panel {
        justify-content: end;
    }

    .btn-primary {
        background-color: #52b6ef !important;
        border-color: #52b6ef !important;
    }

    .table>thead:first-child>tr:first-child>th {
        font-size: 14px;
    }

    .nav-tabs.nav-justified {
        border-bottom: 1px solid #3598dc !important;
    }

    .skin-blue .content-header {
        background: #075387 !important;
    }

    .nav-justified>li>a {
        font-size: 15px;
        padding: 5px 0;
    }

    .Branch {
        padding: 0px 0px;
    }

    .error {
        color: #fb3b37 !important;
        font-weight: 700 !important;
        text-align: left !important;
    }

    .error.form-control {
        border-color: #fb3b37;
    }

    .new_company_name {
        background: #fff;
    }

    .contact-table {
        float: right;
        margin-bottom: 5px;
    }
    .panel {
        padding-bottom: 0 !important;
    }
    .comm_remove {
        float: left;
        width: 10%;
        margin: 6px 0.5% 0 0.5% !important;
    }

    .nav-tabs>li {
        width: 20%;
    }

    .new_company_name p {
        font-size: 15px !important;
    }

    .new_company_name {
        padding: 4px 0 !important;
    }

    div#cancellationNotesContainer {
        position: relative;
        float: left;
        width: calc(100% - 3rem);
        margin-top: 1rem;
    }

    .product-box {
        background-color: transparent;
        padding: 0.875rem 0;
        font-size: 1rem;
        border: 0;
        border: 1px solid #3598dc;
        width: 100%;
        border-radius: 4px;
        min-height: 7rem;
        resize: none;
        padding-left: 0.5rem;
        padding-right: 0.5rem;
        outline: 0;
    }

    label.label-product {
        font-size: 1.7rem;
        color: #f8a94c;
        top: -1.2rem;
        transition: all 0.15s ease;
        background: white;
        padding-left: 5px;
        padding-right: 5px;
        padding-bottom: 0px;
        position: absolute;
        top: -5.25px rem;
        left: 15px;
        color: rgba(0, 0, 0, 0.87);
        pointer-events: none;
        transition: all 0.15s ease;
        color: #29abe2;
    }

    .product-border {
        border: 1px solid #075387;
        padding: 1rem;
        margin-top: 1rem;
        border-radius: 10px 10px;
    }

    .buttons-copy {
        display: none;
    }

    .star-rating {
        line-height: 32px;
        font-size: 1.25em;
    }

    .star-rating .fa-star {
        color: green;
        cursor: pointer;
    }

    .star-rating1 {
        line-height: 32px;
        font-size: 1.25em;
    }

    .starsListing .fa-star {
        color: green;
        cursor: pointer;
    }

    .starsListing {
        line-height: 32px;
        font-size: 1.25em;
    }

    .star-rating1 .fa-star {
        color: green;
        cursor: pointer;
    }

    .star-rating2 {
        line-height: 32px;
        font-size: 1.25em;
    }

    .star-rating2 .fa-star {
        color: green;
        cursor: pointer;
    }

    .panel-title>a:before {
        float: right !important;
        font-family: FontAwesome;
        content: "\f068";
        padding-right: 5px;
    }

    .content-header>h1 {
        margin-top: 0px;
        font-size: 24px;
        margin-bottom: 0;
    }

    .panel-title>a.collapsed:before {
        float: right !important;
        content: "\f067";
    }

    .bs-example {
        width: 100%;
        display: inline-block;
    }

    .panel-title>a {
        display: block;
        font-size: 15px;
        color: #FFF;
        padding: 15px;
        text-decoration: none;
    }

    ol,
    ul {
        margin-bottom: 0px;
    }

    .panel .panel-heading .panel-title {
        padding: 0px;
    }

    .btn-primary1 {
        background-color: #e0f3ff;
        border-color: #075387;
        color: #075387;
    }

    .btn-primary {
        background-color: #52b6ef !important;
        border-color: #52b6ef !important;
    }

    .delete_cat {
        background: transparent;
    }

    .delete_cat:before {
        display: none;
    }

    .skin-blue .content-header {
        border: none !important;
        padding: 8px;
    }

    .panel-title>a:before {
        padding-right: 0px;
    }

    .form-tab label {
        font-size: 15px;
    }

    /*.state_list {
          display: none;
          
        }*/
    .select2-container {
        width: 100% !important;
    }

    .country:hover .state_list {
        display: block;
    }

    /*.div-flex{display:flex;align-item:center;}*/
    .div-flex .country {
        display: flex;
        align-item: center;
        justify-content: space-between
    }

    .industry_modal {
        font-size: 20px !important;
        color: #103b68 !important;
        padding: 5px 0;
        margin: 0;
        text-align: center;
        border: 2px solid #103b68 !important;
        background: #fff2b3 !important;
    }

    .product_industry_modal {
        font-size: 20px !important;
        color: #103b68 !important;
        padding: 5px 0;
        margin: 0;
        /*text-align: center;*/
        border: 2px solid #103b68 !important;
        background: #fff2b3 !important;
        padding-left: 10px;
    }

    /* .btn-action i {
        color: #3287B2 !important;
    } */

    /* .btn-delete i {
        color: #d9534f !important;
    } */

    .nav-tabs>li.active>a,
    .nav-tabs>li.active>a:focus,
    .nav-tabs>li.active>a:hover {
        border: 0px;
    }

    #editInsurance label.col-md-3 {
        /* width: 27%; */
    }

    .Req_S {
        color: red;
    }

    .White {
        background-color: white;
    }

    .Green {
        background-color: #00ff2a !important;
    }

    .Red {
        background-color: #ff0000 !important;
    }

    .Cream {
        background-color: #fef99b !important;
    }

    .LYellow {
        background-color: #ffc600 !important;
    }

    .LOrange {
        background-color: #ffc600 !important;
    }

    .Yellow {
        background-color: #c6ff00 !important;
    }

    .Orange {
        background-color: #FFFF00 !important;
    }

    .Aqua {
        background-color: #00ffff !important;
    }

    .Through {
        background-color: #e6b6ff;
    }

    /* ===== */

    .row.city-box .col-lg-8 .col-md-4:nth-child(1) {
        padding-left: 0;
    }

    .row.city-box .col-lg-8 .col-md-4:nth-child(3) {
        padding-right: 0;
    }

    .col-lg-8.img-box img {
        width: 40%;
        margin-top: 10px;
    }

    .btn-box {
        display: flex;
        align-items: center;
    }

    .form-tab.role-box label.col-md-3 {
        width: 33% !important;
    }

    .form-tab.role-box .col-md-9 {
        width: 60%;
        /* padding-left: 0;  */
    }

    .form-tab.role-box .col-md-9 .row {
        display: flex;
        flex-wrap: wrap;
        row-gap: 8px;
    }

    .form-tab.role-box .col-md-9 .col-md-3 {
        /* width: 175px; */
        padding-left: 0;
    }

    .form-tab.role-box .col-md-9 .col-md-4 {
        /* width: 250px !important; */
        padding-left: 0;

    }

    .form-tab.role-box .col-md-9 .col-md-5 {
        /* width: 220px; */
        padding-left: 0;

    }

    #ContactDataTable .table-thead tr th:not(:first-child) {
        padding-right: 25px !important;
    }

    #ContactDataTable tr td {
        white-space: nowrap;
    }

    .dataTables_filter {
        display: block;
        width: auto;
    }

    .dt-buttons img {
        width: 25px !important;
    }

    .pull-right-add {
        position: absolute;
        left: 63%;
    }

    .modal-header {
        position: relative;
        padding-right: 30px !important;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        row-gap: 5px;
    }

    .close-btn {
        position: absolute;
        top: 50%;
        right: 5px !important;
        transform: translateY(-50%);
        color: #000 !important;
        opacity: 1 !important;
        font-size: 25px;
        border: none !important;
        width: 25px;
        height: 25px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 0 !important;
    }

    .modal-dialog .modal-content {
        width: 100% !important;
        max-width: 800px;
        margin: auto;
    }

    .modal-body label {
        text-align: right !important;
        /* width: 100%; */
    }

    .btn_new_save {
        display: block;
        width: 100%;
        font-size: 16px;
        font-weight: bold;
        color: #FFF !important;
        /* background: #006b96; */
        text-align: center;
        border-radius: 20px;
        line-height: unset;
        margin-bottom: 0;
    }

    .btn_new_cancel {
        display: block;
        width: 100%;
        font-size: 16px;
        font-weight: bold;
        color: #FFF !important;
        /* background: #e0504d; */
        text-align: center;
        border-radius: 20px;
        line-height: unset;
        margin: 0 !important;
        margin-left: 15px !important;
    }

    .icons {
        display: flex;
        align-items: center;
    }

    .icons a:first-child {
        margin-right: 15px;
    }

    .pull-right-add {
        position: unset;
        display: block;
        padding-top: 0;
    }

    .continfo_tabs_main .table-responsive {
        width: 100%;
    }

    #editContact .form-group .col-md-9 .row {
        margin-right: 0;
    }

    /* #questiontab {
        padding-top: 10px;
    } */

    .tab-pane.active .pull-right-add {
        padding-left: 0;
    }

    td,
    th {
        white-space: nowrap;
    }

    .table-responsive {
        width: 100%;
    }

    .agreement-group input {
        width: 100%;
    }

    .licence-group {
        margin-bottom: 10px;
    }

    .licence-group .col-md-5 {
        text-align: right;
    }

    /* .add-btn {
        width: 150px !important;
    } */

    #conversation .pull-right-add {
        margin-bottom: 10px;
    }

    #AddConversation .modal-body,
    #myModalcustomershseetedit .modal-body,
    #saveNotes .modal-body {
        width: 100%;
    }

    #AddConversation .modal-body .form-group .row,
    #AddConversation .modal-body .form-group,
    #myModalcustomershseetedit .modal-body .row,
    #saveNotes .modal-body .row {
        margin: 0;
    }

    /* #AddConversation .modal-body .form-group label,
    #myModalcustomershseetedit .modal-body .row label,
    #saveNotes .modal-body .row label {
        width: 33.33333333%;
    } */

    #AddConversation .form-group {
        margin-bottom: 10px !important;
    }

    #note .pull-right-add {
        margin-bottom: 10px;
    }

    .modal.fade.in {
        padding-left: 0 !important;
    }

    #questiontab .pull-right-add .btn,
    #followup .pull-right-add .btn,
    #applicationstatus .pull-right-add .btn,
    #tasktodotab .pull-right-add .btn {
        margin-bottom: 0;
    }

    #minus-ratingcompany-model-body #div>div:not(:last-child) {
        margin-bottom: 5px;
    }

    #minus-ratingcompany-model-body #div>div a {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .dt-buttons {
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
        margin-top: 0px;
    }

    .pull-right-add a {
        display: flex;
        float: none;
        width: fit-content;
        justify-content: end;
        margin: 10px 0px 10px auto !important;
    }

    #conversation .pull-right-add a,
    #temp_note .pull-right-add a {
        margin: 10px 0px 10px auto !important;
    }

    #ContactDataTable_filter,
    #QuestionDataTable_filter,
    #QuestionDataTableup_filter,
    #TasktodoDataTable_filter,
    #QuestionDataTable1_filter,
    #QuestionDataTable2_filter {
        margin-bottom: 10px;
    }

    .add-btns {
        float: right;
        width: auto;
        /* margin-bottom: -34px !important; */
        position: relative;
        z-index: 1;
        margin-top: 10px;
    }

    #QuestionDataTable1_wrapper > .dt-buttons {
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
        margin-top: 0px;
        margin-right: 160px;
    }

    th:not(:first-child) {
        padding-right: 50px !important;
    }
    
    .add-rating {float: right;	margin-bottom: -32px;position: relative;z-index: 1;}
    /* #addRatingTable .dt-buttons {margin-right: 100px;} */
    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    #addContact .form-group .col-md-3,
    #editContact .form-group .col-md-3,
    #addQuestionup  .form-group .col-md-3 {text-align: right;}
    .view-img-box > img {max-width: 200px;margin-top: 15px;}
    #ChangeTab {	display: flex;	flex-wrap: wrap;align-items: center;}
    #exampleModalhelthProductUpdate .table-responsive {overflow: hidden;}
    #exampleModalhelthProductUpdate .table-responsive .table {display: block;overflow-x: auto;}
    .mrs-btn {min-width: 60px;}
    ul#navClick > li {width: calc(50%);}
    #basicExampleModal3 {z-index: 1051;}
    
    #basicExampleModal3 table,#basicExampleModal4 table {display: table !important;}
    #basicExampleModal3 .table-responsive,#basicExampleModal4 .table-responsive {margin-top: 15px;}
    .add-btn-box .btn-box > ul {justify-content: start; margin-bottom: 15px;}
    .Agreement ul.nav-tabs1 > li {width: calc(50% - 2px) !important;display: inline-block;margin-bottom: 0 !important;}
    #addContact .name-box > .col-md-8 > .row > div:not(:last-child) {padding-right: 0;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    /* .table-responsive table#RatingDataTable {display: table !important;} */
    #addContact .name-box > .col-md-8 > .row > div:not(:first-child),#editContact .name-box > .col-md-8 > .row > div:not(:first-child) {padding-left: 5px;}
    #addContact .name-box > .col-md-8 > .row > div:nth-child(2),#editContact .name-box > .col-md-8 > .row > div:nth-child(2) {padding-left: 18px;}
    .modal .input-container .form-control {display: inline-block;width: auto;vertical-align: middle;}
    .modal-dialog{margin: 0 auto;}
    .select2-container .select2-selection--single {height: 34px;}
    .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th {
        line-height: 1.42857143 !important;
        /* height: 34px !important; */
        padding: 6px 8px 6px 8px !important;
        vertical-align: middle;
    }

    #exampleModalBondProductUpdate .table-responsive {overflow-x: hidden;}
    #exampleModalBondProductUpdate .table-responsive table{display: block; overflow-x: auto;}
    #editBond .form-group.mar {display: flex;align-items: center;}
    .form-group.related-box > .col-md-7 .col-md-3.pm-btn {margin-left: -6px;}
    .add-btns > a {margin: 0 !important;}
    .Agreement .dt-buttons, .Agreement .add-btns,.rating-tab .dt-buttons, .rating-tab .add-btns{  margin-top: 10px !important;}
    
    .modal .form-tab-button {margin-bottom: 0;}
    /* .btn-box > ul > li > a, .btn-box > ul > li > input, .btn-box > ul > li > button {margin: 0 !important;} */
    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;height: unset !important;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    .modal-dialog {margin: 30px auto;}
    label:has(> input[type="file"]) {color: #fff !important;position: relative;}
    label.upload-box:has(> input[type="file"]) > input[type="file"]{position: absolute; top: 0; left: 0; opacity: 0;}


    @media (max-width: 1380px) {
        #licence .table-responsive {overflow-x: hidden;}
        #licence .table-responsive table{display: block; overflow-x: auto;}
    }

    @media (max-width: 1280px) {
        .table-responsive {overflow-x: hidden;}
        .table-responsive table{display: block; overflow-x: auto;}
        .table-responsive:has(> #QuestionDataTableagreement_wrapper) ,.table-responsive:has(> #DataTable_USA_wrapper),.table-responsive:has(> #CommissionDataTable_wrapper)  {overflow-x: auto;}
        .table-responsive:has(> #QuestionDataTableagreement_wrapper) table,.table-responsive:has(> #CommissionDataTable_wrapper) table  {display: table;overflow-x: auto;}
        
    }
    @media (max-width: 1199px) {
        
        .dataTables_length, .dataTables_info {width: 50% !important;display: inline-block;margin: 0 !important;}
    div.dataTables_wrapper div.dataTables_paginate {width: 100%;}
    div.dataTables_wrapper div.dataTables_paginate ul.pagination {width: auto;}
    }

    @media (max-width: 1150px) {
        ul#ChangeTab > li {width: 25%;clear:none !important;}
    }

    @media (max-width:991px) {
        .content-header .row {display: flex;flex-wrap: wrap;row-gap: 10px;flex-direction: column;}
        #ChangeTab {display: flex;flex-wrap: wrap;justify-content: center;}
        .nav-tabs>li {width: 40%;}
        /* .tab-pane .row .col-md-3 {padding-left: 0;} */
        /* .tab-pane .row .col-md-4,
        .tab-pane .row .col-md-5 {margin-left: 0 !important;padding-left: 0;width: 100% !important;} */
        .form-tab.role-box {display: flex;}
        #editInsurance label.col-md-3 {text-align: left;width: auto !important;white-space: nowrap; padding-left: 15px;}
        .row.dmi-box .col-md-12 {margin-left: 0 !important;padding-left: 0;}
        .row.dmi-box .col-md-12 .col-md-4 {left: 0 !important;}
        .row.dmi-box .col-md-12 .col-md-4 label {text-align: left;}
        .row.dmi-box .col-md-12 .col-md-4:nth-child(2) .col-md-7 {padding-left: 0;}
        .row.dmi-box {margin: 0;}
        .form-tab .col-md-11.col-lg-8 {padding-left: 0;}
        .form-tab .col-md-11.col-lg-8 .col-md-4 {padding-right: 0;}
        .row.city-box .col-lg-8 .col-md-4:not(:last-child) {margin-bottom: 10px;}
        .form-tab.homepagedisplay {display: flex;}
        .tab-pane .insuranceCompanylogo .col-md-7 .row {display: flex;}

        /* --- */
        .pull-right-add {position: unset;display: block;padding-top: 0;}
        .continfo_tabs_main .table-responsive {width: 100%;}
        .modal-body label {float: none;text-align: left !important;}
        .modal-body .col-md-9 .row>div:not(:last-child) {margin-bottom: 5px;}
        .modal-body .col-md-9 .row>div {padding-right: 0;}
        .modal-body .col-md-9 .row {margin-right: 0;}
        #editContact .form-group .col-md-9 .col-md-3 {padding-left: 0;}
        #editContact .form-group .col-md-9 .col-md-9 {padding-right: 0;}
        #applicationstatus .col-md-7 .row {margin-right: 0;margin-left: 0;}
        #applicationstatus .col-md-7 .row div:not(:last-child) {margin-bottom: 5px;}
        #applicationstatus .form-tab .col-md-7 {padding-left: 0;}
        #applicationstatus .form-tab .col-md-7 .col-md-8 {padding-left: 0;}
        .agreement-group .col-md-5,.licence-group .col-md-5 {text-align: left;padding-left: 15px !important;}
        .agreement-group .col-md-7,.agreement-group .col-md-7 .col-md-6,.licence-group .col-md-7,.licence-group .col-md-7 .col-md-6 {padding-left: 0;}
        #AddConversation .modal-body .form-group label,#myModalcustomershseetedit .modal-body .row label,#saveNotes .modal-body .row label {width: 100%;}
        /* .continfo_tabs_main .btn.btn-primary.note.contact-table {margin-bottom: -10%;} */
        #followup .pull-right-add .btn {margin-bottom: 10px;}
        #conversation .pull-right-add a,#temp_note .pull-right-add a {margin: 5px 0px 10px auto !important;}
        #addContact .form-group .col-md-4,#editContact .form-group .col-md-4 {padding-left: 15px !important;}
        #addContact .form-group .col-md-4.tele,#editContact .form-group .col-md-4.tele {padding-left: 0 !important;}
        
        /* .dt-buttons {margin-right: 0 !important;} */
        ul#ChangeTab {justify-content: start;}
        ul#ChangeTab > li {width: 33.3333%;clear: none !important;}
        .row.dmi-box label {text-align: left; padding-left: 15px !important;}
        .row.dmi-box .form-tab {	margin-left: -15px;	margin-right: -15px;}
        .row.dmi-box > div {padding-left: 0; padding-right: 0;}
        #addContact .form-group .col-md-3,
        #editContact .form-group .col-md-3,
        #addQuestionup  .form-group .col-md-3{text-align: left;}
        .first-tab .form-tab  label {padding-left: 15px;}
        .modal-body > .form-group > .col-md-3,.modal-body  .form-group  .col-md-4  {text-align: left !important;}
        label.col-md-4 {padding-left: 15px;}
        .statushistory,.plus-btn {margin-top: 10px;padding-left: 15px !important;}
        .addd-btn {margin-top: 10px;margin-bottom: 10px;}
        .error{float: left; }
        #agreement .agreement-group .col-md-5.col-xs-6 {padding-left: 15px !important;padding-right: 15px !important;text-align: right;}
        #agreement .agreement-group .col-md-7.col-xs-6 {padding-left: 15px;}
        #addContact .name-box > .col-md-8 > .row > div:not(:first-child) {padding-left: 15px;}
        .modal .form-group .col-md-5:has(> label) {width: 100% !important;text-align: left !important;}
        .licence-group > .row > label {text-align: right;}
        .licence-group .col-md-7 > .row > .col-md-6{padding-left: 15px;}
        .licence-group .col-md-7:has(> #addLicenseInfo123) {display: flex;justify-content: center;}
        #editBond .form-group.mar {display: block;}
    }
    @media (max-width:865px) {
        .form-tab.role-box .col-md-9 {
            width: 100%;
        }
    }
    @media (max-width:900px) {
        /* .add-btns {margin-bottom: 10px !important; margin-right: 0;} */
    }

    @media (min-width: 768px) and (max-width:830px) {
        ul#ChangeTab > li {width: 50%;}
    }

    
    
    @media (max-width: 767px) {
        .table-responsive {
            border: none;
        }

        .tab-pane.active.in .nav-tabs.nav-justified {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        #addContact .form-group .col-md-9 .row,
        #editContact .form-group .col-md-9 .row {
            margin: 0;
        }

        #addContact .form-group .col-md-9 .row>div,
        #editContact .form-group .col-md-9 .row>div {
            padding: 0;
        }

        .pull-right-add a {
            margin: 5px 0px 10px auto !important;
        }
        
        #addContact .name-box > .col-md-8 > .row > div:not(:last-child){padding-right: 15px !important;}
        .table-responsive:has(> #QuestionDataTableagreement_wrapper) ,.table-responsive:has(> #DataTable_USA_wrapper),.table-responsive:has(> #CommissionDataTable_wrapper)  {overflow-x: auto;}  {overflow-x: hidden;}
        .table-responsive:has(> #QuestionDataTableagreement_wrapper) table,.table-responsive:has(> #DataTable_USA_wrapper) table,.table-responsive:has(> #CommissionDataTable_wrapper) table  {display: block;overflow-x: auto;}
        .col-md-1.col-xs-2:has(> a){width: 16.66666667% !important;}
        div.dataTables_wrapper div.dataTables_paginate{text-align: right;}
        .dataTables_length{text-align: left !important;}
        .dataTables_info {text-align: right !important;}

    }

    @media (max-width: 600px) {
        ul#ChangeTab > li {margin-bottom: 2px;}
    }
    @media (max-width:580px) {
    div.dataTables_wrapper div.dataTables_filter {width: 100%;margin-bottom: 5px;}
    .dataTables_length, .dataTables_info {width: 100% !important;}
    }
    @media (max-width: 550px) {
        .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9{width: 100%;}
        .form-tab .col-md-11.col-lg-8 .col-md-4 {padding-right: 0;padding: 0;}
        #addContact .name-box > .col-md-8 > .row > div:not(:last-child), #addContact .number-box > .col-md-8 > .row > div:not(:last-child){margin-bottom: 10px;}
        #addContact .name-box > .col-md-8 > .row > div{padding-left: 15px !important; padding-right: 15px !important;}
        #addContact .number-box > .col-md-8 > .row > div{padding-right: 0 !important;}
        .agreement-group .row label {text-align: left;padding-left: 15px;}
        .agreement-group.add-btn-box > .row > .col-xs-offset-6 {margin-left: 0;}
        /* .dt-buttons {margin-bottom: 0;} */
        .licence-group > .row > label {text-align: left;padding-left: 0 !important;}
    }

    @media (max-width: 500px) {
        .modal-header .pull-left {
            float: none !important;
            margin-right: auto !important;
        }
    }

    @media (max-width: 480px) {
  

        .form-tab.role-box .col-md-9 {
            width: 88%;
            padding-left: 0 !important;
        }

        .pull-right-add {
            display: inline-block;
            padding-top: 0;
            width: 100%;
            text-align: center;
        }

        .dt-buttons {
            float: none;
            text-align: right;
            margin-bottom: 5px;
        }

        .tab-pane.active .pull-right-add {
            padding-left: 0;
            padding: 0;
            margin-bottom: 10px;
        }

        #note .tab-pane {
            padding-top: 10px;
        }


    }

    @media (min-width:1200px) {
        
    }
    @media (min-width: 800px) {
        #addRatingTable .table-responsive {overflow-x: auto;}
        #addRatingTable .table-responsive  table{display: table;}
    }
    @media (max-width:360px) {
        .add-btns {
            margin-bottom: 10px !important;
        }
        .dt-buttons {
            margin-right: 0;
        }
    }

</style>
<!-- MAIN -->

<div class="main">
    <section class="content-header">
        <div class="col-md-12  col-xs-12">
            <div class="row">

                <?php

                if ($insurance->type_of_insurance_company == 'Life-Health') { ?>

                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <a href="{{url('/Ganesh-Admin/insurance')}}" style="color: black;">
                                    <lable> Insurance Company ID :</lable> {{ $insurance->insuranceid }}
                                </a>
                            </p>
                        </div>
                    </div>
                <?php } elseif ($insurance->type_of_insurance_company == 'Annuity') { ?>

                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <a href="{{url('/Ganesh-Admin/insurance')}}" style="color: black;">
                                    <lable> Insurance Company ID :</lable> {{ $insurance->insuranceid }}
                                </a>
                            </p>
                        </div>
                    </div>

                <?php } elseif ($insurance->type_of_insurance_company == 'Property-Casualty') { ?>

                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <a href="{{url('/Ganesh-Admin/insurance')}}" style="color: black;">
                                    <lable> Insurance Company ID :</lable> {{ $insurance->insuranceid }}
                                </a>
                            </p>
                        </div>
                    </div>

                <?php } elseif ($insurance->type_of_insurance_company == 'Bond') { ?>

                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <a href="{{url('/Ganesh-Admin/insurance')}}" style="color: black;">
                                    <lable> Insurance Company ID :</lable> {{ $insurance->insuranceid }}
                                </a>
                            </p>
                        </div>
                    </div>

                <?php } else { ?>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <a href="{{url('/Ganesh-Admin/insurance')}}" style="color: black;">
                                    <lable> Insurance Company ID :</lable> {{ $insurance->insuranceid }}
                                </a>
                            </p>
                        </div>
                    </div>

                <?php } ?>



                <?php

                if ($insurance->type_of_insurance_company == 'Life-Health') { ?>

                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p style="color: #000;">
                                <lable> Name :</lable> {{ $insurance->company_name }}
                            </p>
                        </div>
                    </div>
                <?php } elseif ($insurance->type_of_insurance_company == 'Annuity') { ?>

                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p style="color: #000;">
                                <lable> Name :</lable> {{ $insurance->company_name }}
                            </p>
                        </div>
                    </div>

                <?php } elseif ($insurance->type_of_insurance_company == 'Property-Casualty') { ?>

                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p style="color: #000;">
                                <lable> Name :</lable> {{ $insurance->company_name }}
                            </p>
                        </div>
                    </div>

                <?php } elseif ($insurance->type_of_insurance_company == 'Bond') { ?>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p style="color: #000;">
                                <lable> Name :</lable> {{ $insurance->company_name }}
                            </p>
                        </div>
                    </div>

                <?php } else { ?>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <lable> Name :</lable> {{ $insurance->company_name }}
                            </p>
                        </div>
                    </div>

                <?php } ?>
                <?php

                if ($insurance->type_of_insurance_company == 'Life-Health') { ?>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p style="color: #000;">
                                <lable> Type :</lable> {{ $insurance->type_of_insurance_company }}
                            </p>
                        </div>
                    </div>
                <?php } elseif ($insurance->type_of_insurance_company == 'Annuity') { ?>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p style="color: #000;">
                                <lable> Type :</lable> {{ $insurance->type_of_insurance_company }}
                            </p>
                        </div>
                    </div>
                <?php } elseif ($insurance->type_of_insurance_company == 'Property-Casualty') { ?>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p style="color: #000;">
                                <lable> Type :</lable> {{ $insurance->type_of_insurance_company }}
                            </p>
                        </div>
                    </div>
                <?php } elseif ($insurance->type_of_insurance_company == 'Bond') { ?>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p style="color: #000;">
                                <lable> Type :</lable> {{ $insurance->type_of_insurance_company }}
                            </p>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="col-md-4">
                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <lable> Type :</lable> {{ $insurance->type_of_insurance_company }}
                            </p>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

    </section>
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="container-fluid">
            <div class="panel">
                <div class="panel-body">
                    @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                    @endif
                    @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                    @endif
                    <div id="exTab2" class="tab-form">
                        <?php
                      $activeTab = (int) request('tab', 1);

                        if ($activeTab < 1 || $activeTab > 14) {
                            $activeTab = 1;
                        }

                        for ($i = 1; $i <= 14; $i++) {
                            ${'active' . $i} = ($i == $activeTab) ? 'active' : '';
                        }
                        ?>
                        <ul class="nav nav-tabs" id="ChangeTab">
                            <li class="{{ $active1 }}"><a href="#1" data-toggle="tab">Basic Info</a></li>
                            <li class="{{$active2}}"><a href="#2" data-toggle="tab">Contacts</a></li>
                            <li class="{{$active9}}"><a href="#9" data-toggle="tab">Application</a></li>
                            <li class="{{$active5}}"><a href="#5" data-toggle="tab">Agreement / License</a></li>
                            <li class="{{$active10}}"><a href="#10" data-toggle="tab">Rating</a></li>
                            @if ($insurance->type == 'Insurance Company')
                            <li class="{{$active13}}"><a href="#13" data-toggle="tab">Business In State</a></li>
                            @endif
                            <li class="{{$active3}}"><a href="#3" data-toggle="tab">Product</a></li>
                            <li class="{{$active11}}"><a href="#11" data-toggle="tab">@if($insurance->type == 'Insurance Company') Commission @endif @if($insurance->type == 'Insurance Company Wholesaler' || $insurance->type == 'Insurance Company Broker') Represent @endif </a></li>
                            
                            <li class="{{$active14}}"><a href="#14" data-toggle="tab">2 </a></li>
                            <!--<li class="{{$active12}}"><a href="#12" data-toggle="tab">Question</a></li>-->
                            <li class="{{$active8}}"><a href="#8" data-toggle="tab">Other Info</a></li>

                        </ul>

                        <form role="form" method="post" class="" id="editInsurance" action="{{ route('agentcompany.update', $insurance->id) }}" enctype="multipart/form-data">
                            {{ csrf_field() }} {{ method_field('PATCH') }}
                           @if(request()->has('tab'))
                            <input type="hidden" name="redirect_tab" id="redirect_tab" value="{{ request()->get('tab') }}">
                            
                            @else
                            <input type="hidden" name="redirect_tab" id="redirect_tab" value="1">
                            @endif
                            
                            <input class="form-control" name="typecommercial" type="hidden" value="{{ $insurance->typecommercial }}">
                            <input class="form-control" name="typepersonal" type="hidden" value="{{ $insurance->typepersonal }}">
                            <input type="hidden" id="adminformId" value="{{ $insurance->id }}">
                            <div class="tab-content">

                                <div class="tab-pane {{$active1}} first-tab" id="1">
                                    <input type="hidden" name="tabtoredirect" value="1">
                                    <div class="form-tab role-box" style="">
                                        <label class="col-lg-3 col-md-4">Role : <span class="star-required">&nbsp;&nbsp;</span></label>
                                        <div class="col-lg-8 col-md-9" style="pointer-events:none;">
                                            <div class="row" style="display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;">
                                                <div class="col-lg-3" style="width: auto;">
                                                    <label class="fancy-radio">
                                                        <input name="type" value="Insurance Company" checked name="type" type="radio" @if ($insurance->type == 'Insurance Company') checked @endif>
                                                        <span style="font-size: var(--font16);"><i></i>Insurance Company (IC)</span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-5" style="width: auto;">
                                                    <label class="fancy-radio">
                                                        <input name="type" value="Insurance Company Wholesaler" name="type" type="radio" @if ($insurance->type == 'Insurance Company Wholesaler') checked @endif>
                                                        <span style="font-size: var(--font16);"><i></i>Insurance Company Wholesaler (ICW)</span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-4" style="width: auto;">
                                                    <label class="fancy-radio">
                                                        <input name="type" value="Insurance Company Broker" name="type" type="radio" @if ($insurance->type == 'Insurance Company Broker') checked @endif>
                                                        <span style="font-size: var(--font16);"><i></i>Insurance Company Broker (ICB)</span>
                                                    </label>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    $incompany = explode(',', $insurance->type_of_insurance_company);


                                    if (in_array("Health-Life", $incompany)) {
                                        //echo "Match found";
                                    } else {
                                        // echo "Match not found";
                                    }
                                    ?>
                                    <script type="">
                                        $(function () {
                                                $('#type_of_insurance_company').on('change',function() {
                                                    var type = $(this).val();
                                                    var data = $("input[name='type']:checked").val();
                                                    if(data == 'Insurance Company')
                                                    {
                                                        if(type == 'Health-Life')
                                                        {
                                                        $('#sub_type_of_insurance_company_healthlife').show();
                                                        $('#sub_type_of_insurance_company_property').hide();
                                                        }
                                                        else
                                                        {
                                                        $('#sub_type_of_insurance_company_healthlife').hide();
                                                        $('#sub_type_of_insurance_company_property').show();
                                                        }
                                                    }
                                                });
                                                $('input[name="type"]:radio').change(function () {
                                                    var data = $("input[name='type']:checked").val();
                                                    $('.changecompanyname').html(data);
                                                    if(data == "Insurance Company"){
                                                    //set dropdown for type of insurance company
                                                    var opt_html = '<option value="Life-Health" <?php if (in_array("Life-Health", $incompany)) {
                                                                                                    echo 'selected';
                                                                                                } ?>>Life & Health</option>';
                                                   opt_html += '<option value="Property-Casualty" <?php if (in_array("Property-Casualty", $incompany)) {
                                                                                                        echo 'selected';
                                                                                                    } ?>>Property & Casualty</option>';
                                                     opt_html += '<option value="Annuity" <?php if (in_array("Annuity", $incompany)) {
                                                                                                echo 'selected';
                                                                                            } ?>>Annuity</option>';
                                                     opt_html += '<option value="Bond" <?php if (in_array("Bond", $incompany)) {
                                                                                            echo 'selected';
                                                                                        } ?>>Bond</option>';
                                                    $("#type_of_insurance_company")
                                                    .empty()
                                                    .append(opt_html);
                                                    // $('.sub_type_of_insurance_company').show();
                                                    }
                                                    if(data == "Insurance Company Wholesaler"  || data == 'Insurance Company Broker'){
                                                    //set dropdown for type of insurance company Wholesaler
                                                    // var opt_html = '<option @if($insurance->type_of_insurance_company=="General-Only") selected @endif value="General-Only">General Only</option>';
                                                    // opt_html += '<option @if($insurance->type_of_insurance_company=="Exclusive-Only") selected @endif  value="Exclusive-Only">Exclusive Only</option>';
                                                    // opt_html += '<option @if($insurance->type_of_insurance_company=="General-Exclusive") selected @endif  value="General-Exclusive">General & Exclusive</option>';
                                                    var opt_html = '<option value="Life-Health" <?php if (in_array("Life-Health", $incompany)) {
                                                                                                    echo 'selected';
                                                                                                } ?>>Life & Health</option>';
                                                   opt_html += '<option value="Property-Casualty" <?php if (in_array("Property-Casualty", $incompany)) {
                                                                                                        echo 'selected';
                                                                                                    } ?>>Property & Casualty</option>';
                                                    opt_html += '<option value="Annuity" <?php if (in_array("Annuity", $incompany)) {
                                                                                                echo 'selected';
                                                                                            } ?>>Annuity</option>';
                                                     opt_html += '<option value="Bond" <?php if (in_array("Bond", $incompany)) {
                                                                                            echo 'selected';
                                                                                        } ?>>Bond</option>';
                                                    $("#type_of_insurance_company")
                                                    .empty()
                                                    .append(opt_html);
                                                    // $('.sub_type_of_insurance_company').hide();
                                                    }
                                                });
                                                $('input[name="type"]:radio').change();
                                            });
                                        </script>

                                   
                                        <div class="form-tab {{ $errors->has('iid') ? ' has-error' : '' }}" >
                                            <label class="col-lg-3 col-md-4">DMI Ins Co. ID : </label>
                                           
                                            <div class="col-lg-2 col-md-3" style="pointer-events:none;">
                                                <input type="text" class="form-control" value="{{ $insurance->insuranceid }}" name="iid" id="iid">
                                            </div>
                                            
                                            <!-- <div class="col-lg-3 col-md-5">
                                                <div class="row">
                                                    <label class="col-md-4">Status : </label>
                                                    <div class="col-lg-7 col-md-8">
                                                        
                                                        <select name="itype" id="itype" class="form-control fsc-input @if($insurance->itype == 'database') White @elseif($insurance->itype == 'To Apply') Aqua @elseif($insurance->itype == 'Application under process') Orange @elseif($insurance->itype == 'Submitted') LYellow @elseif($insurance->itype == 'Waiting for Reply') LOrange @elseif($insurance->itype == 'Hold By DMI') Cream @elseif($insurance->itype == 'Hold by Ins Co') Yellow @elseif($insurance->itype == 'Accepted') Green @else Red @endif" style="pointer-events:none;display:none">
                                                            <option value="database" class="White" @if ($insurance->itype == 'database') @endif>Database
                                                            </option>
                                                            <option value="To Apply" class="" style="background-color:#00ffff;" @if ($insurance->itype == 'To Apply') selected @endif>To Apply</option>
                                                            <option value="Application under process" class="" style="background-color:#FFFF00;" @if ($insurance->itype == 'Application under process') selected @endif>Application under process</option>
                                                            <option value="Submitted" class="" style="background-color:#ffc600;" @if ($insurance->itype == 'Submitted') selected @endif>Submitted</option>
                                                            <option value="Waiting for Reply" class="LOrange" @if ($insurance->itype == 'Waiting for Reply') selected @endif>Waiting for Reply</option>
                                                            <option value="Hold By DMI" class="" style="background-color:#fef99b;" @if ($insurance->itype == 'Hold By DMI') selected @endif>Hold By DMI</option>
                                                            <option value="Hold by Ins Co" class="" style="background-color:#c6ff00;" @if ($insurance->itype == 'Hold by Ins Co') selected @endif>Hold by Ins Co</option>
                                                            <option value="Accepted" class="Green" @if ($insurance->itype == 'Accepted') selected @endif>Accepted</option>
                                                            <option value="Denied" class="Red" @if ($insurance->itype == 'Denied') selected @endif>Denied</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div> -->

                                            <div class="col-lg-3 col-md-5">
                                                <div class="row">
                                                    <label class="col-md-2">Status : </label>
                                                    <div class="col-lg-10 col-md-8">
                                                        <select name="itype" id="itype" class="form-control fsc-input 
                                                            @if($insurance->itype == 'database') White 
                                                            @elseif($insurance->itype == 'To Apply') Aqua 
                                                            @elseif($insurance->itype == 'Application under process') Orange 
                                                            @elseif($insurance->itype == 'Submitted') LYellow 
                                                            @elseif($insurance->itype == 'Waiting for Reply') LOrange 
                                                            @elseif($insurance->itype == 'Hold By DMI') Cream 
                                                            @elseif($insurance->itype == 'Hold by Ins Co') Yellow 
                                                            @elseif($insurance->itype == 'Accepted') Green 
                                                            @else Red @endif">
                                                            
                                                            <option value="database" class="White" @if ($insurance->itype == 'database') selected @endif>Database</option>
                                                            <option value="To Apply" style="background-color:#00ffff;" @if ($insurance->itype == 'To Apply') selected @endif>To Apply</option>
                                                            <option value="Application under process" style="background-color:#FFFF00;" @if ($insurance->itype == 'Application under process') selected @endif>Application under process</option>
                                                            <option value="Submitted" style="background-color:#ffc600;" @if ($insurance->itype == 'Submitted') selected @endif>Submitted</option>
                                                            <option value="Waiting for Reply" class="LOrange" @if ($insurance->itype == 'Waiting for Reply') selected @endif>Waiting for Reply</option>
                                                            <option value="Hold By DMI" style="background-color:#fef99b;" @if ($insurance->itype == 'Hold By DMI') selected @endif>Hold By DMI</option>
                                                            <option value="Hold by Ins Co" style="background-color:#c6ff00;" @if ($insurance->itype == 'Hold by Ins Co') selected @endif>Hold by Ins Co</option>
                                                            <option value="Accepted" class="Green" @if ($insurance->itype == 'Accepted') selected @endif>Appointed</option>
                                                            <option value="Denied" class="Red" @if ($insurance->itype == 'Denied') selected @endif>Denied</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="Appointed col-md-3" @if ($insurance->itype == 'Accepted') style="display:block;" @endif style="display:none;">
                                            <label class="col-md-5" style="">Appointed Date :</label>
                                            <div class="col-lg-7 col-md-8">
                                                <div class="">
                                                    <div class="">
                                                        <input type="text" class="form-control datepicker opendate" value="{{$insurance->adate}}" >
                                                    </div>
                                                </div>
                                            </div>
                                            </div>

                                            

                                            <div class="form-tab" id="method-of-appointment"  style="{{ ($insurance->itype == 'Accepted' && $insurance->type == 'Insurance Company') ? 'display:block;' : 'display:none;' }}">
                                         
                                            <label class="col-lg-3 col-md-3">Method of Appointment :</label>

                                                <div class="col-lg-7 col-md-8">

                                                    <div class="row">
                                                        <div class="col-md-11 col-xs-12">
                                                            <label class="col-lg-4 col-md-3"style="text-align: left;">Appointment Direct :
                                                            <input type="radio" name="thru" value="direct" @if ($insurance->direct == 1) checked @endif> </label>

                                                            <label class="col-lg-4 col-md-3"style="text-align: left;">Appointment Thru :
                                                            <input type="radio" name="thru" id="thru-radio" value="thru" @if ($insurance->thru == 1) checked @endif> </label>
                                                            
                                                            @if ($errors->has('itype'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('itype') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                </div>
                                        </div> 

                                        <div class="form-tab" id="wholesaler" @if ($insurance->thru == 1) style="display:block;" @else style="display:none;"@endif {{ $errors->has('itype') ? ' has-error' : '' }} White">

                                            <label class="col-lg-3 col-md-4">Insurance Company Wholesaler :</label>

                                            <div class="col-lg-6 col-md-8">

                                            <div class="row">
                                                <div class="col-md-12 col-xs-12">
                                                <?php $datas = DB::table('insurancecompany')->where('type','Insurance Company Wholesaler')->get(); ?>
                                                    <?php 
                                                     $refedata=DB::table('ins_commission_info')->where('commission_insurance_company',$insurance->id)->first();
                                                 
                                                     ?>
                                                    <select name="wholesaler" class="form-control">
                                                   
                                                     <option value="">Select Wholesaler</option>
                                                     @foreach($datas as $data)
                                                    
                                                    <option value="{{ $data->company_name }}" 
                                                        @if (isset($refedata->ins_id) && $refedata->ins_id == $data->id) selected @endif>
                                                        {{ $data->company_name }}
                                                    </option>
                                                    @endforeach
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

                                    
                                    
                                    <div class="form-tab {{ $errors->has('type_of_insurance_company') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Type of {{$insurance->type}} : </label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                                @if ($insurance->type == 'Insurance Company' || $insurance->type == 'Insurance Company Wholesaler' || $insurance->type == 'Insurance Company Broker')
                                                <div class="col-xs-12">
                                                    <select name="type_of_insurance_company[]" multiple id="type_of_insurance_company" class="form-control fsc-input select2">
                                                        <option value='Annuity'>Annuity</option>
                                                        <option value='Bond'>Bond</option>
                                                        <option value='Life-Health'>Life & Health</option>
                                                        <option value='Property-Casualty'>Property & Casualty</option>
                                                    </select>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-tab sub_type_of_insurance_company {{ $errors->has('sub_type_of_insurance_company') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Sub Type of {{$insurance->type}}:</label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <?php
  
                                                    $sub_type_ads = explode(',', $insurance->sub_type_of_insurance_company);

                                                    ?>
                                                    <select name="sub_type_of_insurance_company_healthlife[]" multiple id="sub_type_of_insurance_company_healthlife" class="form-control fsc-input select2">

                                                        <option value='Health Only' class="sub_type_of_insurance_company_healthlife"<?php if (in_array("Health Only", $sub_type_ads)) {
                                                                                        echo "selected";
                                                                                    } ?>>Health Only (H)</option>
                                                        <option value='Life Only' class="sub_type_of_insurance_company_healthlife"<?php if (in_array("Life Only", $sub_type_ads)) {
                                                                                        echo "selected";
                                                                                    } ?>>Life Only (L)</option>
                                                        <option value='Life & Health' class="sub_type_of_insurance_company_healthlife" <?php if (in_array("Life & Health", $sub_type_ads)) {
                                                                                            echo "selected";
                                                                                        } ?>>Life & Health (L / H)</option>

                          
                                                        <option value='Commercial Line' class="sub_type_of_insurance_company_property"<?php if (in_array("Commercial Line", $sub_type_ads)) {
                                                                                            echo "selected";
                                                                                        } ?>>Commercial Line (CL)</option>
                                                        <option value='Personal Line' class="sub_type_of_insurance_company_property"<?php if (in_array("Personal Line", $sub_type_ads)) {
                                                                                            echo "selected";
                                                                                        } ?>>Personal Line (PL)</option>
                                                        <option value='Commercial & Personal' class="sub_type_of_insurance_company_property"<?php if (in_array("Commercial & Personal", $sub_type_ads)) {
                                                                                                    echo "selected";
                                                                                                } ?>>Commercial & Personal (CL / PL)</option>  
                                                        <option value='Bond Commercial Line' class="sub_type_of_insurance_company_Bond"<?php if (in_array("Bond Commercial Line", $sub_type_ads)) {
                                                                                                    echo "selected";
                                                                                                } ?>>Bond Commercial Line (BCL)</option>
                                                        <option value='Bond Personal Line' class="sub_type_of_insurance_company_Bond"<?php if (in_array("Bond Personal Line", $sub_type_ads)) {
                                                                                                echo "selected";
                                                                                            } ?>>Bond Personal Line (BPL)</option>
                                                        <option value='Bond Commercial & Personal' class="sub_type_of_insurance_company_Bond"<?php if (in_array("Bond Commercial & Personal", $sub_type_ads)) {
                                                                                                        echo "selected";
                                                                                                    } ?>>Bond Commercial & Personal (BCL / BPL)</option>
                                                        <option value='An' class="sub_type_of_insurance_company_Annuity" <?php if (in_array("An", $sub_type_ads)) {
                                                                                echo "selected";
                                                                            } ?>>An</option>


                                                    </select>
                                                    @if ($errors->has('sub_type_of_insurance_company'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('sub_type_of_insurance_company') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <!-- <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4"><span class="changecompanyname">{{ $insurance->type }}</span> Name :
                                            <!-- <span class="star-required">*</span> -->
                                        </label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <input type="text" class="form-control" value="{{ $insurance->company_name }}" name="company_name" placeholder="Insurance Company Name" readonly>
                                                    @if ($errors->has('company_name'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('company_name') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                
                                            </div>
                                        </div>

                                    </div>

                                    <div class="form-tab {{ $errors->has('address') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Address 1 :
                                            <!--<span class="star-required">*</span>-->
                                        </label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <input type="text" class="form-control valid" id="address" value="{{ $insurance->address }}" name="address" placeholder="Address" aria-required="true" aria-invalid="false">
                                                    @if ($errors->has('address'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('address') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('address2') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Address 2 :
                                            <!--<span class="star-required">*</span>-->
                                        </label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <input type="text" class="form-control valid" rows="1" id="address2" value="{{ $insurance->address2 }}" name="address2" placeholder="Address" aria-required="true" aria-invalid="false">
                                                    @if ($errors->has('address2'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('address2') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Country :</label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                              
                                                <div class="col-md-4">
                                                    <select name="country" id="countries_states1" data-country="{{ $insurance->country }}" class="form-control bfh-countries countryId" placeholder="State">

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
                                        <label class="col-lg-3 col-md-4">City / State / Zip :
                                            <!--<span class="star-required">*</span>-->
                                        </label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row city-box">
                                               
                                                <div class="col-md-4 col-xs-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                    <input type="text" name="city" id="city" value="{{ $insurance->city }}" class="form-control" placeholder="City">
                                                    @if ($errors->has('city'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('city') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4 col-xs-4">
                                                    <!--<select id="state" name="state"
                                                        class="form-control bfh-statesdssdfsdf"
                                                        data-country="countries_states1"
                                                        data-state="{{ $insurance->state }}" placeholder="State">

                                                    </select>-->

                                                    <?php
                                                    $allstate = DB::table('statemaster')->where('countrycode', $insurance->country)->get();

                                                    ?>
                                                    <select id="stateold" name="state" class="form-control  bfh-states1" data-country="countries_states1" data-state="{{ $insurance->state }}">
                                                        @foreach($allstate as $allstlist)
                                                        <option value="{{$allstlist->code}}" <?php if ($allstlist->code == $insurance->state) : ?> selected="selected" <?php endif; ?>>{{$allstlist->code}}</option>
                                                        @endforeach
                                                    </select>

                                                    <select id="state" name="state" class="form-control  bfh-states1" data-country="countries_states1" data-state="{{ $insurance->state }}" style="display: none;">

                                                    </select>


                                                    @if ($errors->has('state'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('state') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4 col-xs-4 {{ $errors->has('zip') ? ' has-error' : '' }}">
                                                    <input type="text" id="zip" name='zip' value="{{ $insurance->zip }}" class="form-control" placeholder="Zip">
                                                    @if ($errors->has('zip'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('zip') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                               
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Telephone 1 :</label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row city-box">
                                                <div class="col-md-4  col-xs-4 ">

                                                    <input type="tel" class="form-control fsc-input" id="telephone1" name="telephone1" value="{{ $insurance->telephone1 }}">
                                                    @if ($errors->has('telephone1'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone1') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4  col-xs-4 ">
                                                    <select name="telephone_type1" id="telephone_type1" class="form-control" placeholder="">
                                                        <option value=''>Select</option>
                                                        <option value="Mobile" @if ($insurance->telephone_type1 == 'Mobile') selected @endif>Mobile
                                                        </option>
                                                        <option value="Home" @if ($insurance->telephone_type1 == 'Home') selected @endif>Home
                                                        </option>
                                                        <option value="Work" @if ($insurance->telephone_type1 == 'Work') selected @endif>Work
                                                        </option>
                                                        <option value="Office" @if ($insurance->telephone_type1 == 'Office') selected @endif>Office
                                                        </option>
                                                        <option value="business" @if ($insurance->telephone_type1 == 'business') selected @endif>Business
                                                        </option>
                                                        <option value="Other" @if ($insurance->telephone_type1 == 'Other') selected @endif>Other
                                                        </option>
                                                        <option value="Contact" @if ($insurance->telephone_type1 == 'Contact') selected @endif>Contact</option>
                                                        <option value="Cust. Ser. Rep." @if ($insurance->telephone_type1 == 'Cust. Ser. Rep.') selected @endif>Cust. Ser. Rep.</option>
                                                        <option value="Inquiry" @if ($insurance->telephone_type1 == 'Inquiry') selected @endif>Inquiry</option>
                                                        <option value="Agent Line" @if ($insurance->telephone_type1 == 'Agent Line') selected @endif>Agent Line</option>
                                                        <option value="Head Office" @if ($insurance->telephone_type1 == 'Head Office') selected @endif>Head Office</option>
                                                    </select>
                                                    @if ($errors->has('telephone_type1'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone_type1') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4 col-xs-4 ">
                                                    <input type="text" class="form-control" id="ext1" readOnly value="{{ $insurance->ext1 }}" name="ext1" placeholder="Extension">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Telephone 2 : </label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row city-box">
                                              
                                                <div class="col-md-4 col-xs-4 ">
                                                    <input type="tel" class="form-control fsc-input" id="telephone2" name="telephone2" value="{{ $insurance->telephone2 }}">


                                                    @if ($errors->has('telephone2'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone2') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4 col-xs-4 ">
                                                    <select name="telephone_type2" id="telephone_type2" class="form-control" placeholder="">
                                                        <option value=''>Select</option>
                                                        <option value='Mobile' @if ($insurance->telephone_type2 == 'Mobile') selected @endif>Mobile
                                                        </option>
                                                        <option value='Home' @if ($insurance->telephone_type2 == 'Home') selected @endif>Home
                                                        </option>
                                                        <option value='Work' @if ($insurance->telephone_type2 == 'Work') selected @endif>Work
                                                        </option>
                                                        <option value='Office' @if ($insurance->telephone_type2 == 'Office') selected @endif>Office
                                                        </option>
                                                        <option value="business" @if ($insurance->telephone_type1 == 'business') selected @endif>Business
                                                        </option>
                                                        <option value='Other' @if ($insurance->telephone_type2 == 'Other') selected @endif>Other
                                                        </option>
                                                        <option value="Contact" @if ($insurance->telephone_type1 == 'Contact') selected @endif>Contact</option>
                                                        <option value="Cust. Ser. Rep." @if ($insurance->telephone_type1 == 'Cust. Ser. Rep.') selected @endif>Cust. Ser. Rep.</option>
                                                        <option value="Inquiry" @if ($insurance->telephone_type1 == 'Inquiry') selected @endif>Inquiry</option>
                                                        <option value="Agent Line" @if ($insurance->telephone_type1 == 'Agent Line') selected @endif>Agent Line</option>
                                                        <option value="Head Office" @if ($insurance->telephone_type1 == 'Head Office') selected @endif>Head Office</option>
                                                    </select>
                                                    @if ($errors->has('telephone_type2'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone_type2') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>

                                                <div class="col-md-4 col-xs-4 ">

                                                    <input type="text" class="form-control" id="ext2" readOnly value="{{ $insurance->ext2 }}" name='ext2' placeholder="Extension">
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Fax :</label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                                
                                                <div class="col-md-4" >
                                                    <input type="text" class="form-control" data-country="countries_states1" name="fax" value="{{$insurance->fax}}" id="fax" placeholder="Fax">
                                                </div>
                                              
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Email : </label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <input type="text" class="form-control" value="{{ $insurance->email }}" id="email" name="email" placeholder="Email">
                                                    @if ($errors->has('email'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('email') }}</strong>
                                                    </span>
                                                    @endif
                                                    <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('website') ? ' has-error' : '' }}">
                                        <label class="col-lg-3 col-md-4">Website :
                                            <!-- <span class="star-required">*</span> -->
                                        </label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <input type="text" class="form-control" value="{{ $insurance->website }}" value="http://" id="website" name="website" placeholder="Website">
                                                    @if ($errors->has('website'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('website') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('business_through') ? ' has-error' : '' }} business_through" @if($insurance->type == 'Insurance Company') style="display:none;" @endif>
                                        <label class="col-lg-3 col-md-4">Business Through :</label>
                                        <div class="col-lg-7 col-md-8">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="business_through" id="business_through" class="form-control" placeholder="Select Business Through">
                                                        <option value="Wholesaler Only" @if($insurance->business_through == "Wholesaler Only") selected @endif>Wholesaler Only</option>
                                                        <option value="Broker" @if($insurance->business_through == "Broker") selected @endif>Broker</option>
                                                        <option value="Wholesaler & Broker" @if($insurance->business_through == "Wholesaler & Broker") selected @endif>Wholesaler & Broker</option>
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

                                    <div class="form-tab {{ $errors->has('homepagedisplay') ? ' has-error' : '' }} homepagedisplay">

                                        <label class="col-lg-3 col-md-4">Home Page Display :</label>

                                        <div class="col-md-4" style="margin-top: 8px;">

                                            <input type="checkbox" name="homepagedisplay" value="1" @if($insurance->homepagedisplay == "1") checked @endif>

                                        </div>

                                    </div>
                                    <div class="form-tab {{ $errors->has('insuranceCompanylogo') ? ' has-error' : '' }} insuranceCompanylogo">
                                        <label class="col-lg-3 col-md-4">Insurance Company logo :</label>
                                        <div class="col-md-7" style="margin-top: 8px;">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-8 view-img-box">
                                                    <label for="insurance_logo" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;"> Browse for File... 
                                                        <input id="insurance_logo" type="file" name="insuranceCompanylogo" value="" onchange="loadFile(event)" style="visibility:hidden;position: absolute; top:0px;">
                                                        <img src="" style="">
                                                    </label>
                                                </div>
                                                <div class="col-xs-2" style="padding: 0;">
                                                    <a href="{{ url('broker-agent/agentcompany/' . $insurance->id . '/edit?tab=8') }}" 
                                                    title="Admin Insurance Edit - Other Info" 
                                                    style="display: inline-block;">
                                                   
                                                   
                                                    <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png') }}" style="height: 30px;"></a>   
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- <div class="form-tab {{ $errors->has('insuranceCompanylogo') ? ' has-error' : '' }} insuranceCompanylogo">
                                        <label class="col-md-4  "></label>
                                        <div class="col-md-7" style="margin-top: 8px;">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <img src="" id="output" style="height: 50px;">
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->

                                   
                                    <div class="form-tab" style="margin:15px 0; padding:0 15px;">
                                        <div class="btn-box">
                                            <ul>
                                                <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                                                <li><a href='{{ url('/broker-agent/agentcompany') }}' data-dismiss="modal" class="btn btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel </a></li>
                                            </ul>
                                        </div>
                                       
                                    </div>

                                </div>
                                <div class="tab-pane {{$active2}}" id="2">
                                    <div class="continfo_tabs_main">

                                        <!-- <div class="col-md-12 col-sm-12 col-xs-12"> -->
                                        <div class="add-btns">
                                            <!-- <a class="btn btn-primary note contact-table" data-toggle="modal"
                                                    data-target="#securityinfo">Security </a> -->
                                            <a class="btn btn-primary note contact-table add-button" data-toggle="modal" data-target="#addContact" style="margin-right:0px;">Add Contact</a>
                                            <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                        </div>
                                        <div id="addContactTable">
                                            @if(count($insContactData))
                                            <div class="table-responsive">
                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTable">
                                                    <thead class="table-thead">
                                                        <tr>
                                                            <th style="text-align: center;width: 4% !important;">No</th>
                                                            <th style="text-align: center;width: 18% !important;">Name</th>
                                                            <th style="text-align: center">Department</th>
                                                            <th style="text-align: center;width: 17% !important;">Position</th>
                                                            <th style="text-align: center;width: 20% !important;">Email</th>
                                                            <th style="text-align: center;width: 12% !important;">Telephone</th>
                                                            <th style="text-align: center;width: 8% !important;" class="noExport">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($insContactData as $ins)
                                                        <tr>
                                                            <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                            <td style="width: 18% !important;"><a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getContact({{ $ins->id }})" data-id="{{ $ins->id }}">{{ ucfirst($ins->ins_name) }}</a></td>
                                                            <td>{{ $ins->ins_department }}
                                                            </td>
                                                            <td style="width: 17% !important;">{{ $ins->ins_position }}
                                                            </td>
                                                            <td style="width: 20% !important;">{{ $ins->ins_email }}</td>
                                                            <td style="text-align: center;width: 12% !important;">{{ $ins->ins_direct_call }}
                                                            </td>
                                                            <td style="text-align:center;width: 8% !important;">
                                                                <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getContact({{ $ins->id }})" data-id="{{ $ins->id }}"><i class="fa fa-edit"></i></a>
                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault(); document.getElementById('delete_id_{{$ins->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                <form action="{{ route('deleteInsContactInfo2', $ins->id) }}" method="post" style="display:none" id="delete_id_{{ $ins->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>
                                                                <form action="{{ route('deleteInsContactInfo2', $ins->id) }}" method="post" style="display:none" id="delete_id_{{ $ins->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                                <!-- Contact Information -->
                                <div id="addContact" class="modal fade" role="dialog" style="padding-right: 0 !important;">
                                    <div class="modal-dialog">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4 modal-heading" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4 modal-heading" style="font-weight:700;">Add Contact</h4>
                                                <span class="pull-right col-md-4 modal-heading" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal">×</button>
                                            </div>
                                            <form action="" method="post">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%">
                                                    <div class="form-group name-box" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Name : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <div class="row">
                                                                <div class="col-md-2 col-xs-2">
                                                                    <select name="ins_typename" id="ins_typename" onchange="checkasterisk('ins_typename')" class="form-control mrs-btn">
                                                                        <option value="mr">Mr.</option>
                                                                        <option value="mrs">Mrs.</option>
                                                                        <option value="miss">Miss.</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4 col-xs-4">
                                                                    <input type="text" name="ins_fname" class="form-control" id="ins_fname" onkeyup="checkasterisk('ins_fname')" placeholder="First Name" required>
                                                                </div>
                                                                <div class="col-md-2 col-xs-2">
                                                                    <input type="text" name="ins_mname" id="ins_mname" data-inputmask-regex="[A-Za-z]{2}-[\w]{2}-\d{2}" maxlength="1" class="form-control" placeholder="M">

                                                                </div>
                                                                <div class="col-md-4 col-xs-4">
                                                                    <input type="text" name="ins_lname" id="ins_lname"  onkeyup="checkasterisk('ins_mname')" class="form-control" placeholder="Last Name" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1 businesasterisk error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Department : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <div class="row">
                                                                <div class="col-md-8 col-xs-10">

                                                                    <?php

                                                                    $typesofbonds1 = DB::table('department')->orderBy('department_name')->get();

                                                                    ?>

                                                                    <select id="ins_department" name="ins_department" class="form-control" placeholder="Type of Department">

                                                                        <option value="">Select</option>

                                                                        <?php

                                                                        if (!empty($typesofbonds1))

                                                                            foreach ($typesofbonds1 as $keynmae) {

                                                                        ?>

                                                                            <option value="{{ $keynmae->department_name }}">{{ $keynmae->department_name }}</option>

                                                                        <?php



                                                                            }

                                                                        ?>

                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4 col-xs-2">
                                                                    <div class="icons">
                                                                        <a href="" data-toggle="modal" data-target="#Addtypeofdepartment" class="redius"><i class="fa fa-plus"></i></a><br>
                                                                        <a href="" data-toggle="modal" data-target="#typeofdepartment" class="redius"><i class="fa fa-minus"></i></a>
                                                                    </div>

                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Position : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <div class="row">
                                                                <div class="col-md-8  col-xs-10">
                                                                    <?php

                                                                    $typesofbonds1 = DB::table('position')->orderBy('position_name')->get();

                                                                    ?>

                                                                    <select id="ins_position" name="ins_position" class="form-control" placeholder="Type of position">

                                                                        <option value="">Select</option>

                                                                        <?php

                                                                        if (!empty($typesofbonds1))

                                                                            foreach ($typesofbonds1 as $keynmae) {

                                                                        ?>

                                                                            <option value="{{ $keynmae->position_name }}">{{ $keynmae->position_name }}</option>

                                                                        <?php



                                                                            }

                                                                        ?>

                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4 col-xs-2">
                                                                    <div class="icons">

                                                                        <a href="" data-toggle="modal" data-target="#Addposition" class="redius"><i class="fa fa-plus"></i></a><br>
                                                                        <a href="" data-toggle="modal" data-target="#typeofposition" class="redius"><i class="fa fa-minus"></i></a>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group number-box" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Telephone1 :</label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <div class="row" style="margin:0px;">
                                                                <div class="col-md-5 col-xs-4" style="padding-left:0px;">
                                                                    <input name="ins_direct_call" value="" type="text" id="ins_direct_call" onkeyup="checkasterisk('ins_direct_call')" maxlength="14" class="form-control" onkeypress="return isNumberKey(event)" required>
                                                                </div>
                                                                <div class="col-md-4 tele col-xs-4" style="padding-left:0px;">
                                                                    <select name="ins_direct_call_type" id="ins_direct_call_type" onkeyup="checkasterisk('ins_direct_call_type')" class="form-control" placeholder="">
                                                                        <option value="">Select</option>
                                                                        <option value="Mobile">Mobile
                                                                        </option>
                                                                        <option value="Home">Home
                                                                        </option>
                                                                        <option value="Work">Work
                                                                        </option>
                                                                        <option value="Other">Other
                                                                        </option>
                                                                        <option value="Office">Office</option>

                                                                        <option value="Other">Contact</option>
                                                                        <option value="Other">Cust. Ser. Rep.</option>
                                                                        <option value="Other">Inquiry</option>
                                                                        <option value="Other">Agent Line</option>
                                                                        <option value="Other">Head Office</option>
                                                                        <option value="Direct">Direct</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3 col-xs-4" style="padding-left:0px;padding-right:0px;">
                                                                    <input name="ins_ext" value="" placeholder="Ext" type="text" id="ins_ext" class="form-control" onkeypress="return isNumberKey(event)" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1 business_no-asterisk error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                                    </div>
                                                    <div class="form-group number-box" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Telephone2 :</label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <div class="row" style="margin:0px;">
                                                                <div class="col-md-5  col-xs-4" style="padding-left:0px;">
                                                                    <input name="ins_direct_call1" value="" type="text" id="ins_direct_call1" onkeyup="checkasterisk('ins_direct_call1')" maxlength="14" class="form-control" onkeypress="return isNumberKey(event)">
                                                                </div>
                                                                <div class="col-md-4 tele col-xs-4" style="padding-left:0px;">
                                                                    <select name="ins_direct_call_type1" id="ins_direct_call_type1" onkeyup="checkasterisk('ins_direct_call_type1')" class="form-control" placeholder="">
                                                                        <option value="">Select</option>
                                                                        <option value="Mobile">Mobile
                                                                        </option>
                                                                        <option value="Home">Home
                                                                        </option>
                                                                        <option value="Work">Work
                                                                        </option>
                                                                        <option value="Other">Other
                                                                        </option>
                                                                        <option value="Office">Office</option>

                                                                        <option value="Contact">Contact</option>
                                                                        <option value="Cust. Ser. Rep.">Cust. Ser. Rep.</option>
                                                                        <option value="Inquiry">Inquiry</option>
                                                                        <option value="Agent Line">Agent Line</option>
                                                                        <option value="Head Office">Head Office</option>
                                                                        <option value="Direct">Direct</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3 col-xs-4" style="padding-left:0px;padding-right:0px;">
                                                                    <input name="ins_ext1" value="" placeholder="Ext" type="text" id="ins_ext1" class="form-control" onkeypress="return isNumberKey(event)" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Email : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control ins_email" id="ins_email" name="ins_email" value="">
                                                        </div>
                                                        <div class="col-md-1 purchase_estimate_date-asteriskins_email error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Notes :</label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control ins_notes" id="ins_notes" name="ins_notes" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Facebook ID: </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="ins_facebook_id" name="ins_facebook_id" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Linkedin ID:</label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="ins_linkedin_id" name="ins_linkedin_id" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Twitter ID: </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="ins_twitter_id" name="ins_twitter_id" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="addContactInfo" name="submit" value="Save" style="padding:0px !important; width: 78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height: 26px !important;border-radius: 7px !important;"> Cancel </a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Security Information -->
                                <div id="securityinfo" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="width:850px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note" style="width:850px;">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Security Information</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form action="" method="post">
                                                {{ csrf_field() }}
                                                <div class="modal-body">
                                                    <div class="form-tab">
                                                        <label class="col-md-3">User Name :</label>
                                                        <div class="col-lg-7 col-md-8">
                                                            <input id="uname" class="form-control" placeholder="User Name" value="{{ $insurance->email }}" readonly="" name="uname" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="form-tab">
                                                        <label class="col-md-3">Password :</label>
                                                        <div class="col-lg-7 col-md-8">
                                                            <input placeholder="Password" class="form-control" id="password" name="password" value="{{ $insurance->npassword }}" readonly="" type="password">
                                                            <span toggle="#password-field" class="fa fa-fw fa-eye field_icon toggle-password" style="float: right; cursor: pointer; font-size: 15px; margin-top: -27px; margin-right: 10px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-tab">
                                                        <label class="col-md-3">Reset Days : </label>
                                                        <div class="col-md-2">
                                                            <select name="reset" id="resetdays" class="form-control" readonly="" disabled onchange="addday(this)">
                                                                <!--<option value="120">120</option>-->
                                                                <option value="">Sel</option>
                                                                <option value="30" @if ($insurance->reset == '30') selected @endif>
                                                                    30</option>
                                                                <option value="45" @if ($insurance->reset == '45') selected @endif>
                                                                    45</option>
                                                                <option value="60" @if ($insurance->reset == '60') selected @endif>
                                                                    60</option>
                                                                <option value="120" @if ($insurance->reset == '120') selected @endif>
                                                                    120</option>
                                                            </select>
                                                        </div>
                                                        <label class="col-md-2">Reset Date : </label>
                                                        <div class="col-md-3">
                                                            <input type="text" name="reset_date" id="reset_date" value="{{ $insurance->resetdate }}" class="form-control reset_date" readonly="">
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <label class="control-label col-md-3">Question 1 :</label>
                                                        <div class="col-lg-6 col-md-8">
                                                            <select name="question1" id="question1" class="form-control fsc-input disabledd" readonly="" style="pointer-events:none;">
                                                                <option value="">Select</option>
                                                                <option value="What was your favorite place to visit as a child?">
                                                                    What was your favorite place to visit as a child?
                                                                </option>
                                                                <option value="Who is your favorite actor, musician, or artist?">
                                                                    Who is your favorite actor, musician, or artist?
                                                                </option>
                                                                <option value="What is the name of your favorite pet?">
                                                                    What is the name of your favorite pet?</option>
                                                                <option value="In what city were you born?" selected="selected">In what city were you born?
                                                                </option>
                                                                <option value="What is the name of your first school?">
                                                                    What is the name of your first school?</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-tab">
                                                        <label class="control-label col-md-3">Answer 1 :</label>
                                                        <div class="col-lg-6 col-md-8">
                                                            <input placeholder="answer1" class="form-control fsc-input" id="answer1" name="answer1" value="" readonly="" type="password"> <span toggle="#answer1" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-tab">
                                                        <label class="control-label col-md-3">Question 2 :</label>
                                                        <div class="col-lg-6 col-md-8">
                                                            <select name="question2" id="question2" class="form-control fsc-input disabledd" readonly="" style="pointer-events:none;">
                                                                <option value="">Select</option>
                                                                <option value="What is your favorite movie?">What is
                                                                    your favorite movie?</option>
                                                                <option value="What was the make of your first car?">
                                                                    What was the make of your first car?</option>
                                                                <option value="What is your favorite color?" selected="selected">What is your favorite color?
                                                                </option>
                                                                <option value="What is your father's middle name?">What
                                                                    is your fathers middle name?</option>
                                                                <option value="What is the name of your first grade teacher?">
                                                                    What is the name of your first grade teacher?
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-tab">
                                                        <label class="control-label col-md-3">Answer 2 :</label>
                                                        <div class="col-lg-6 col-md-8">
                                                            <input placeholder="answer2" class="form-control fsc-input" id="answer2" name="answer2" value="" readonly="" type="password"> <span toggle="#answer2" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-tab">
                                                        <label class="control-label col-md-3">Question 3 :</label>
                                                        <div class="col-lg-6 col-md-8">
                                                            <select name="question3" id="question3" class="form-control fsc-input disabledd" readonly="" style="pointer-events:none;">
                                                                <option value="">Select</option>
                                                                <option value="What was your high school mascot?">What
                                                                    was your high school mascot?</option>
                                                                <option value="Which is your favorite web browser?">
                                                                    Which is your favorite web browser?</option>
                                                                <option value="In what year was your father born?">In
                                                                    what year was your father born?</option>
                                                                <option value="What is the name of your favorite childhood friend?" selected="selected">What is the name of your
                                                                    favorite childhood friend?</option>
                                                                <option value="What was your favorite food as a child?">
                                                                    What was your favorite food as a child?</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-tab">
                                                        <label class="control-label col-md-3">Answer 3 :</label>
                                                        <div class="col-lg-6 col-md-8">
                                                            <input placeholder="answer3" class="form-control fsc-input" id="answer3" name="answer3" value="" readonly="" type="password"> <span toggle="#answer3" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div id="editContact" class="modal fade" role="dialog" style="padding-right: 0 !important;">
                                    <div class="modal-dialog">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4 modal-heading" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4 modal-heading" style="font-weight:700;">Edit Contact</h4>
                                                <span class="pull-right col-md-4 modal-heading" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal">×</button>
                                            </div>
                                            <form method="post">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%;">
                                                    <input name="editcontactid" value="" type="hidden" placeholder="" id="editcontactid" class="form-control">
                                                    <input name="edit_ins_id" value="" type="hidden" placeholder="" id="edit_ins_id" class="form-control">
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Name : <span class="star-required"></span></label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">
                                                            <div class="row">
                                                                <div class="col-md-2" style="padding-right:0px;">
                                                                    <select name="edit_ins_typename" id="edit_ins_typename" class="form-control mrs-btn">
                                                                        <option value="mr">Mr.</option>
                                                                        <option value="mrs">Mrs.</option>
                                                                        <option value="miss">Miss.</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4" style="padding-right:0px;">
                                                                    <input type="text" name="edit_fname" class="form-control" id="edit_fname" placeholder="First Name">
                                                                </div>
                                                                <div class="col-md-2 " style="padding-right:0px;">
                                                                    <input type="text" name="edit_mname" id="edit_mname" data-inputmask-regex="[A-Za-z]{2}-[\w]{2}-\d{2}" maxlength="1" class="form-control" placeholder="M">

                                                                </div>
                                                                <div class="col-md-4" style="padding-right:0px;">
                                                                    <input type="text" name="edit_lname" id="edit_lname" class="form-control" placeholder="Last Name">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Department : </label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">


                                                            <div class="row">
                                                                <div class="col-md-8">

                                                                    <?php

                                                                    $typesofbonds1 = DB::table('department')->get();

                                                                    ?>

                                                                    <select id="edit_department" name="edit_department" class="form-control" placeholder="Type of Department">

                                                                        <option value="">Select</option>

                                                                        <?php

                                                                        if (!empty($typesofbonds1))

                                                                            foreach ($typesofbonds1 as $keynmae) {

                                                                        ?>

                                                                            <option value="{{ $keynmae->department_name }}">{{ $keynmae->department_name }}</option>

                                                                        <?php



                                                                            }

                                                                        ?>

                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="icons">
                                                                        <a href="" data-toggle="modal" data-target="#Addtypeofdepartment" class="redius"><i class="fa fa-plus"></i></a><br>

                                                                        <a href="" data-toggle="modal" data-target="#typeofdepartment" class="redius"><i class="fa fa-minus"></i></a>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Position : </label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">
                                                            <div class="row">
                                                                <div class="col-md-8">
                                                                    <!--<input name="edit_position" value=""
                                                                        type="text" id="edit_position"
                                                                        class="form-control">-->
                                                                    <?php

                                                                    $typesofbonds1 = DB::table('position')->get();

                                                                    ?>

                                                                    <select id="edit_position" name="edit_position" class="form-control" placeholder="Type of position">

                                                                        <option value="">Select</option>

                                                                        <?php

                                                                        if (!empty($typesofbonds1))

                                                                            foreach ($typesofbonds1 as $keynmae) {

                                                                        ?>

                                                                            <option value="{{ $keynmae->position_name }}">{{ $keynmae->position_name }}</option>

                                                                        <?php



                                                                            }

                                                                        ?>

                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="icons">
                                                                        <a href="" data-toggle="modal" data-target="#Addposition" class="redius"><i class="fa fa-plus"></i></a><br>

                                                                        <a href="" data-toggle="modal" data-target="#typeofposition" class="redius"><i class="fa fa-minus"></i></a>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Telephone1 :</label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">
                                                            <div class="row" style="margin:0px;">
                                                                <div class="col-md-5" style="padding-left:0px;">
                                                                    <input name="edit_direct_call" value="" type="text" id="edit_direct_call" maxlength="14" class="form-control" onkeypress="return isNumberKey(event)">
                                                                </div>
                                                                <div class="col-md-4 tele" style="padding-left:0px;">
                                                                    <select name="edit_direct_call_type" id="edit_direct_call_type" class="form-control" placeholder="">
                                                                        <option value="">Select</option>
                                                                        <option value="Mobile">Mobile
                                                                        </option>
                                                                        <option value="Home">Home
                                                                        </option>
                                                                        <option value="Work">Work
                                                                        </option>
                                                                        <option value="Other">Other
                                                                        </option>
                                                                        <option value="Office">Office</option>

                                                                        <option value="Other">Contact</option>
                                                                        <option value="Other">Cust. Ser. Rep.</option>
                                                                        <option value="Other">Inquiry</option>
                                                                        <option value="Other">Agent Line</option>
                                                                        <option value="Other">Head Office</option>
                                                                        <option value="Direct">Direct</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3" style="padding-left:0px;padding-right:0px;">
                                                                    <input name="edit_ext" value="" placeholder="Ext" type="text" id="edit_ext" class="form-control" onkeypress="return isNumberKey(event)" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Telephone2 : </label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">
                                                            <div class="row" style="margin:0px;">
                                                                <div class="col-md-5" style="padding-left:0px;">
                                                                    <input name="edit_direct_call1" value="" type="text" id="edit_direct_call1" maxlength="14" class="form-control" onkeypress="return isNumberKey(event)">
                                                                </div>
                                                                <div class="col-md-4 tele" style="padding-left:0px;">
                                                                    <select name="edit_direct_call_type1" id="edit_direct_call_type1" class="form-control" placeholder="">
                                                                        <option value="">Select</option>
                                                                        <option value="Mobile">Mobile
                                                                        </option>
                                                                        <option value="Home">Home
                                                                        </option>
                                                                        <option value="Work">Work
                                                                        </option>
                                                                        <option value="Other">Other
                                                                        </option>
                                                                        <option value="Office">Office</option>

                                                                        <option value="Contact">Contact</option>
                                                                        <option value="Cust. Ser. Rep.">Cust. Ser. Rep.</option>
                                                                        <option value="Inquiry">Inquiry</option>
                                                                        <option value="Agent Line">Agent Line</option>
                                                                        <option value="Head Office">Head Office</option>
                                                                        <option value="Direct">Direct</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3" style="padding-left:0px;padding-right:0px;">
                                                                    <input name="edit_ext1" value="" placeholder="Ext" type="text" id="edit_ext1" class="form-control" onkeypress="return isNumberKey(event)" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Email : </label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">
                                                            <input type="text" class="form-control ins_email" id="edit_email" name="edit_email" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Notes: <span class="star-required">&nbsp;&nbsp;</span></label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_ins_notes" name="edit_ins_notes" value="">
                                                        </div>
                                                    </div>

                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Facebook ID: <span class="star-required">&nbsp;&nbsp;</span></label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">
                                                            <div class="col-md-9" style="margin-top:5px;margin-left: -14px;">
                                                                <input type="text" class="form-control" id="edit_ins_facebook_id" name="edit_ins_facebook_id" value="">
                                                            </div>
                                                            <div class="col-md-3" style="margin-top:5px;">
                                                                <a href="" id="edit_ins_facebook_id1" target="_blank"><input type="button" name="Go" value="Go"></a>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Linkedin ID: <span class="star-required">&nbsp;&nbsp;</span></label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">
                                                            <div class="col-md-9" style="margin-top:5px;margin-left: -14px;">
                                                                <input type="text" class="form-control" id="edit_ins_linkedin_id" name="edit_ins_linkedin_id" value="">
                                                            </div>
                                                            <div class="col-md-3" style="margin-top:5px;">
                                                                <a href="" id="edit_ins_linkedin_id1" target="_blank"><input type="button" name="Go" value="Go"></a>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Twitter ID: <span class="star-required">&nbsp;&nbsp;</span></label></div>
                                                        <div class="col-md-9" style="margin-top:5px;">
                                                            <div class="col-md-9" style="margin-top:5px;margin-left: -14px;">
                                                                <input type="text" class="form-control" id="edit_ins_twitter_id" name="edit_ins_twitter_id" value="">
                                                            </div>
                                                            <div class="col-md-3" style="margin-top:5px;">
                                                                <a href="" id="edit_ins_twitter_id1" target="_blank"><input type="button" name="Go" value="Go"></a>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>
                                                <div class="modal-footer">                                                   
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="editContactInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel </a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- end credit-card information -->

                                <!-- Start License edit -->
                                <div id="editLicense" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width: 600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit License</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form method="post" action="{{route('updateInsLicenseInfo2')}}" id="EditLicenseForm" enctype="multipart/form-data">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%;">
                                                    <input name="editlicenseid" value="" type="hidden" placeholder="" id="editlicenseid" class="form-control">
                                                    <input name="edit_ins_id" value="" type="hidden" placeholder="" id="edit_ins_id_new" class="form-control">
                                                    <input name="uploadtype" value="" type="hidden" placeholder="" id="uploadtypelic" class="form-control">


                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>Country : </label></div>
                                                        <div class="col-md-7" style="margin-top:5px;">
                                                            <select name="edit_country" id="edit_country" data-country="USA" class="form-control bfh-countries countryId" placeholder="State" style="pointer-events:none;appearance:none" readonly>

                                                            </select>
                                                        </div>
                                                        <!-- <div class="col-xs-1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                                    </div>

                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>State : </label></div>
                                                        <div class="col-md-7" style="margin-top:5px;">
                                                            <select id="edit_state" name="edit_state" class="form-control bfh-states" data-country="edit_country" data-state="GA" placeholder="State">
                                                            </select>
                                                        </div>
                                                        <!-- <div class="col-xs-1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>Type of License : </label></div>
                                                        <div class="col-md-7" style="margin-top:5px;">

                                                            <?php if (!empty($insurance->type_of_insurance_company)) {
                                                                $typeofinsu = explode(',', $insurance->type_of_insurance_company);

                                                            ?>
                                                                <select id="edit_typeoflicense" name="edit_typeoflicense" class="form-control">
                                                                    <?php
                                                                    foreach ($typeofinsu as $key => $value) { ?>

                                                                        <option value="{{$value}}">{{$value}}</option>
                                                                    <?php
                                                                    } ?>
                                                                </select>
                                                            <?php } ?>
                                                        </div>
                                                        <!-- <div class="col-xs-1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;" id="">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>License No : </label></div>
                                                        <div class="col-md-7" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_license_no" name="edit_license_no" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;" id="">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>Document file: </label></div>
                                                        <div class="col-md-7" style="margin-top:5px;">
                                                        <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                                        Browse for File... 
                                                            <input type="file" class="form-control" id="edit_license_no1" name="license_file" value="">
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="submit" class="btn_new_save" id="editLicenseInfo123" name="submit" value="Save" style="padding:0px !important; width: 78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- End License edit -->

                                <!-- start question information -->
                                <div id="editQuestion" class="modal fade" role="dialog">
                                    <div class="modal-dialog"  style="max-width: 600px;">
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Question</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form method="post" id="editQuestionForm">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%;">
                                                    <input name="editquestionid" value="" type="hidden" placeholder="" id="editquestionid" class="form-control">
                                                    <input name="edit_ins_id" value="" type="hidden" placeholder="" id="edit_ins_id" class="form-control">

                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Question : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_question" name="edit_question" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Answer : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_answer" name="edit_answer" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="editQuestionInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                            </ul>  
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>




                                <div id="editTasktodo" class="modal fade" role="dialog">
                                    <div class="modal-dialog"  style="max-width: 600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Task to Do</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form method="post" id="edittasktodoForm">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%;">
                                                    <input name="edittasktodoid" value="" type="hidden" placeholder="" id="edittasktodoid" class="form-control">
                                                    <input name="edit_ins_id" value="" type="hidden" placeholder="" id="edit_ins_task_id" class="form-control">

                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Task to Do :</label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_tasktodo" name="edit_tasktodo" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Note : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_note" name="edit_note" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Status : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <select type="text" name="edit_status" id="edit_status" class="form-control">
                                                                <option value="">Select</option>
                                                                <option value="Done" class="Green">Done</option>
                                                                <option value="In Progress" class="Yellow">In Progress</option>
                                                                <option value="Waiting" class="White">Waiting</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Requirement : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_Norequire" name="edit_Norequire" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="editTasktodoInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- start question information -->
                                <div id="editQuestionup" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width: 600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Follow up</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form method="post" id="editQuestionFormup">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%;">
                                                    <input name="editquestionidup" value="" type="hidden" placeholder="" id="edit_idup" class="form-control">
                                                    <input name="edit_ins_id" value="" type="hidden" placeholder="" id="edit_ins_idup" class="form-control">

                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Date : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_date" name="edit_date" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;display: none;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Time : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_time" name="edit_time" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Whom : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_whom" name="edit_whom" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>subject : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_subject" name="edit_subject" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Result : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_result" name="edit_result" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;text-align:right;"><label>Particulars : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="edit_particulars" name="edit_particulars" value="">
                                                        </div>
                                                    </div>                                                    
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="editQuestionInfoup" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                            </ul>                                                           
                                                        </div>                                                        
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>


                                <!-- start question information -->
                                <div id="editagreements" class="modal fade" role="dialog">
                                    <div class="modal-dialog"  style="max-width: 600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Agreement</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form action="{{ route('updateInsagreement') }}" method="post" enctype="multipart/form-data">
                                                {{ csrf_field() }} {{ method_field('POST') }}
                                                <div class="modal-body" style="width:100%;">
                                                    <input name="agreementid" value="" type="hidden" placeholder="" id="edit_idagree" class="form-control">
                                                    <input name="edit_ins_id" value="" type="hidden" placeholder="" id="edit_ins_idagree" class="form-control">


                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-12  col-xs-12">
                                                            <div class="col-md-5" style="text-align:right;margin-top:5px;"><label>Type of Agreement : </label>
                                                            </div>
                                                            <div class="col-md-6" style="margin-top:5px;">
                                                                <input type="text" class="form-control" id="edittypeofagreement" name="edittypeofagreement" value="" required>
                                                            </div>
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-12  col-xs-12">
                                                            <div class="col-md-5" style="text-align:right;margin-top:5px;"><label>Effective date :</label></div>
                                                            <div class="col-md-6" style="margin-top:5px;">
                                                                <input type="text" class="form-control edit_dateagreedate" id="edit_dateagree" name="edit_date" placeholder="Effective Date (MM/DD/YYYY)" value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-12  col-xs-12">
                                                            <div class="col-md-5" style="margin-top:5px;text-align:right;"><label>Upload Document : </label></div>
                                                            <div class="col-md-6" style="margin-top:5px;">
                                                            <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                                                 Browse for File... 
                                                                <input type="file" class="form-control" id="type_of_agreement" name="type_of_agreement" value="">
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="submit" class="btn_new_save" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                            </ul>
                                                        </div>                                                        
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- end question information -->
                                
                                <!-- start edit bond information -->
                                <div id="editBond" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width: 600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Bond</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form method="post" id="editBondForm">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%">
                                                    <input name="editbondid" value="" type="hidden" placeholder="" id="editbondid" class="form-control">
                                                    <input name="edit_bond_ins_id" value="" type="hidden" placeholder="" id="edit_bond_ins_id" class="form-control">

                                                    <div class="form-group mar">
                                                        
                                                        <label class="col-md-5">State : </label>
                                                        
                                                        <div class="col-md-7">
                                                            <input type="text" class="form-control" id="edit_bond_state" name="edit_bond_state" readonly>
                                                        </div>

                                                    </div>
                                                    <div class="form-group mar">
                                                        
                                                        <label class="col-md-5">Bond Type : </label>
                                                        
                                                        <div class=" col-md-7">

                                                            <input type="text" class="form-control" id="bond_category" name="bond_category" readonly>
                                                        </div>

                                                    </div>
                                                    <div class="form-group mar">
                                                      
                                                        <label class="col-md-5">Type of Category : </label>
                                                        
                                                        <div class=" col-md-7">
                                                            <input type="text" class="form-control" id="type_of_bond" name="type_of_bond" readonly>
                                                        </div>

                                                    </div>
                                                    <div class="form-group mar">
                                                        
                                                        <label class="col-md-5">Type of Bond : </label>
                                                      
                                                        <div class=" col-md-7">

                                                            <input type="text" class="form-control" id="obilgee_name" name="obilgee_name" readonly>
                                                        </div>

                                                    </div>
                                                    <div class="form-group mar">
                                                       
                                                        <label class="col-md-5">Commission Rate New % : </label>
                                                       
                                                        <div class=" col-md-7">
                                                            <input type="text" class="form-control commission_rate" id="commission_rate" name="commission_rate">
                                                        </div>

                                                    </div>
                                                    <div class="form-group mar">
                                                       
                                                        <label class="col-md-5">Commission Renew Rate % : </label>
                                                       
                                                        <div class=" col-md-7">
                                                            <input type="text" class="form-control commission_rate_renew" id="commission_rate_renew" name="commission_rate_renew">
                                                        </div>

                                                    </div>
                                                    <div class="form-tab-button">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="editBondInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                            </ul>
                                                        </div>
                                                        
                                                    </div>

                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- end question information -->

                                <!-- start edit health information -->
                                <div id="edithealth" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width:700px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Health</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form method="post" id="edithealthForm">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%;">
                                                    <input name="edithealthid" value="" type="hidden" placeholder="" id="edithealthid" class="form-control">
                                                    <input name="edit_health_ins_id" value="" type="hidden" placeholder="" id="edit_health_ins_id" class="form-control">

                                                    <div class="form-group" style="display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;">                                                    
                                                        <label class="control-label col-md-4">State : </label>                                                    
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control" id="edit_health_state" name="edit_health_state" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="form-group" style="display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;">
                                                        <label class="control-label col-md-4">Type of Category : </label>
                                                        <div class=" col-md-8">
                                                            <input type="text" class="form-control" id="type_of_health" name="type_of_bond" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;">
                                                        <label class="control-label col-md-4">Helth Product : </label>
                                                        <div class=" col-md-8">
                                                            <input type="text" class="form-control" id="health_obilgee_name" name="obilgee_name" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;">
                                                        <label class="control-label col-md-4">Commission Rate New % : </label>
                                                        <div class=" col-md-8">
                                                            <input type="text" class="form-control commission_rate" id="health_commission_rate" name="commission_rate">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;">
                                                        <label class="control-label col-md-4 ws-n">Commission Renew Rate % : </label>
                                                        <div class=" col-md-8">
                                                            <input type="text" class="form-control commission_rate_renew" id="health_commission_rate_renew" name="commission_rate_renew">
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="edithealthInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                            </ul>
                                                        </div>                                                        
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- </div> -->

                                <!-- end question information -->

                                

                                <div class="tab-pane {{$active3}}" id="3">
                                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                        <input type="hidden" id="adminformId" value="{{ $insurance->id }}">
                                        <div class="bs-example" id="bs-example" style="padding: 5px;border: 1px solid #b7b7b7;background: #f7f7f7;margin-bottom: 5px;">
                                            <?php
                                            $produclist = DB::table('ins_license')->where('ins_id', $insurance->id)->get();

                                            $produclistdata = array();
                                            $produclistdatastatus = array();
                                            foreach ($produclist as $key => $valuepro) {
                                                $produclistdata[] = $valuepro->typeofInsurance;
                                                $produclistdatastatus[] = $valuepro->state;
                                            }
                               
                                            $productType = explode(',', $insurance->product_type);
                                            $sub_type_of_insurance = explode(',', $insurance->sub_type_of_insurance_company);
                                           
                                            if (count($productType) == 1) {
                                                if ($productType[0]) {
                                                    $productType = $productType;
                                                } else {
                                                    $productType = array();
                                                }
                                            }
                                           
                                            ?>
                                          
                                            <div class="product_check_box" style="text-align:center;">
                                                <b style="margin-right: 20px!important;">Select :&nbsp;&nbsp;&nbsp;</b>

                                                <!--<label for="Commercial" class="checkbox-inline"
                                                        style="font-weight: 700;">
                                                        <input type="checkbox" id="Commercial" name="product_type[]"
                                                            value="Commercial"
                                                            @if (is_array($productType) && in_array('Commercial', $productType)) {{ "checked='checked'" }} @endif
                                                            class="product_type tab-check">&nbsp;&nbsp;&nbsp;Commercial (Business)
                                                    </label>-->
                                                    <?php
                                                    if (in_array('Property-Casualty', $produclistdata)) {
                                                ?>
                                                @if (is_array($productType) && in_array('Personal Line', $sub_type_of_insurance))
                                                    <label for="personal" class="checkbox-inline" style="font-weight: 700;">
                                                        <input type="checkbox" id="personal" name="product_type[]" value="Personal" @if (is_array($produclistdata) && in_array('Personal Line', $sub_type_of_insurance)) {{ "checked='checked'" }} @endif class="product_type tab-check">&nbsp;&nbsp;&nbsp;Personal
                                                    </label>
                                                    @endif
                                                    @if (is_array($productType) && in_array('Commercial Line', $sub_type_of_insurance))
                                                    <label for="Commercial" class="checkbox-inline"
                                                        style="font-weight: 700;">
                                                        <input type="checkbox" id="Commercial" name="product_type[]"
                                                            value="Commercial"
                                                            @if (is_array($productType) && in_array('Commercial Line', $sub_type_of_insurance)) {{ "checked='checked'" }} @endif
                                                            class="product_type tab-check">&nbsp;&nbsp;&nbsp;Commercial (Business)
                                                    </label>
                                                    @endif
                                                     @if (is_array($productType) && in_array('Commercial & Personal', $sub_type_of_insurance))
                                                      <label for="personal" class="checkbox-inline" style="font-weight: 700;">
                                                        <input type="checkbox" id="personal" name="product_type[]" value="Personal" @if (is_array($produclistdata) && in_array('Commercial & Personal', $sub_type_of_insurance)) {{ "checked='checked'" }} @endif class="product_type tab-check">&nbsp;&nbsp;&nbsp;Personal
                                                    </label>
                                                     <label for="Commercial" class="checkbox-inline"
                                                        style="font-weight: 700;">
                                                        <input type="checkbox" id="Commercial" name="product_type[]"
                                                            value="Commercial"
                                                            @if (is_array($productType) && in_array('Commercial & Personal', $sub_type_of_insurance)) {{ "checked='checked'" }} @endif
                                                            class="product_type tab-check">&nbsp;&nbsp;&nbsp;Commercial (Business)
                                                    </label>
                                                     @endif
                                                <?php }
                                              
                                                ?>

                                                <?php
                                                if (in_array('Life-Health', $produclistdata)) {
                                                ?>
                                                    <label for="Life" class="checkbox-inline" style="font-weight: 700;">
                                                        <input type="checkbox" id="Life" name="product_type[]" value="Life" @if (is_array($produclistdata) && in_array('Life-Health', $produclistdata)) {{ "checked='checked'" }} @endif class="product_type tab-check">&nbsp;&nbsp;&nbsp;Life & Health
                                                    </label>
                                                <?php } ?>
                                             
                                                <?php
                                                if (in_array('Annuity', $produclistdata)) {
                                                ?>
                                                    <label for="Annuity" class="checkbox-inline" style="font-weight: 700;">
                                                        <input type="checkbox" id="Annuity" name="product_type[]" value="Annuity" @if (is_array($produclistdata) && in_array('Annuity', $produclistdata)) {{ "checked='checked'" }} @endif class="product_type tab-check">&nbsp;&nbsp;&nbsp;Annuity
                                                    </label>
                                                <?php } ?>
                                                <?php
                                                if (in_array('Bond', $produclistdata)) {
                                                ?>
                                                    <label for="Bond" class="checkbox-inline" style="font-weight: 700;">
                                                        <input type="checkbox" id="Bond" name="product_type[]" @if (is_array($produclistdata) && in_array('Bond', $produclistdata)) {{ "checked='checked'" }} @endif value="Bond" class="product_type tab-check">&nbsp;&nbsp;&nbsp;Bond
                                                    </label>
                                                <?php } ?>
                                            </div>
                                        </div>

                                        
                                      @php
                                            $active31 = 'active';
                                            $active36 = '';

                                            if (request('active') == 'bond') {
                                                $active36 = 'active';
                                                $active31 = '';
                                            }
                                        @endphp

                                        @if(request('active') == 'bond')
                                            <script>
                                                $(document).ready(function() {
                                                    $('#Bond1_tab').trigger('click');
                                                });
                                            </script>
                                        @else
                                            <script>
                                                $(document).ready(function() {
                                                    $('#Commercial1_tab').trigger('click');
                                                });
                                            </script>
                                        @endif
                                        <div class="bs-example" id="tabbed">
                                            <ul class="nav nav-tabs tabs" id="navClick" @if(!count($produclistdata)) style="display:none;" @endif>
                                            <li class="nav-item <?php 
                                            if ((is_array($produclistdata) && in_array('Commercial Line', $sub_type_of_insurance) || in_array('Commercial & Personal', $sub_type_of_insurance)) && $active31 == 'active') { 
                                                echo 'navActive active'; 
                                            } 
                                        ?>" data-id="Commercial" 
                                            style="display: <?php 
                                                if (is_array($produclistdata) && (in_array('Commercial Line', $sub_type_of_insurance) || in_array('Commercial & Personal', $sub_type_of_insurance))) { 
                                                    echo 'navActive active'; 
                                                } else { 
                                                    echo 'none'; 
                                                } 
                                            ?>;">
                                            <a href="#Commercial1" data-id="2" class="nav-link" data-toggle="tab">Commercial</a>
                                        </li>

                                        <li class="nav-item <?php 
                                            if ((is_array($produclistdata) && in_array('Personal Line', $sub_type_of_insurance) || in_array('Commercial & Personal', $sub_type_of_insurance)) && count($produclistdata) == 1) { 
                                                /* echo 'navActive active';  */
                                            } 
                                        ?>" data-id="Personal" 
                                            style="display: <?php 
                                                if (is_array($produclistdata) && (in_array('Personal Line', $sub_type_of_insurance) || in_array('Commercial & Personal', $sub_type_of_insurance))) { 
                                                    echo 'block'; 
                                                } else { 
                                                    echo 'none'; 
                                                } 
                                            ?>;">
                                            <a href="#Personal1" data-id="1" class="nav-link" data-toggle="tab">Personal</a>
                                        </li>

                                                <li class="nav-item <?php if (is_array($produclistdata) && in_array('Life-Health', $produclistdata) && count($produclistdata) == 1) { ?>navActive active<?php } ?>" data-id="Life" style="display: none <?php if (is_array($produclistdata) && in_array('Life-Health', $produclistdata)) { ?>block <?php } ?>;">
                                                    <a href="#Life1" data-id="3" class="nav-link" data-toggle="tab">Health</a>
                                                </li>
                                                <!--<li class="nav-item <?php if (is_array($produclistdata) && in_array('Health', $produclistdata) && count($produclistdata) == 1) { ?>navActive <?php } ?>" data-id="Health"
                                                        style="display: none <?php if (is_array($produclistdata) && in_array('Health', $produclistdata)) { ?>block <?php } ?>;">
                                                        <a href="#Health1" data-id="4" class="nav-link"
                                                            data-toggle="tab">Health</a>
                                                    </li>-->
                                                <li class="nav-item <?php if (is_array($produclistdata) && in_array('Annuity', $produclistdata) && count($produclistdata) == 1) { ?>navActive  active<?php } ?>" data-id="Annuity" style="display: none <?php if (is_array($produclistdata) && in_array('Annuity', $produclistdata)) { ?>block <?php } ?>;">
                                                    <a href="#Annuity1" data-id="5" class="nav-link" data-toggle="tab">Annuity</a>
                                                </li>
                                                <li class="nav-item <?php if (is_array($produclistdata) && in_array('Bond', $produclistdata) && count($produclistdata) == 1 && $active36 == 'active') { ?>navActive active <?php } ?>" data-id="Bond" style="display: none <?php if (is_array($produclistdata) && in_array('Bond', $produclistdata)) { ?>block <?php } ?>;">
                                                    <a href="#Bond1" id="Bond1_tab" data-id="6" class="nav-link" <?php if (is_array($produclistdata) && in_array('Bond', $produclistdata) && count($produclistdata) == 1 && $active36 == 'active') { ?> area-selected='true' area-expanded='true' <?php } ?> data-toggle="tab">Bond</a>
                                                </li>
                                            </ul>
                                            </ul>
                                            <div class="tab-content">
                                            <div class="tab-pane fade <?php 
                                                        if (is_array($produclistdata) && 
                                                            (in_array('Commercial Line', $sub_type_of_insurance) || in_array('Commercial & Personal', $sub_type_of_insurance)) && 
                                                            $active31 == 'active') { 
                                                            echo 'active in'; 
                                                        } 
                                                    ?>" id="Commercial1">
                                                        <?php 
                                                            if (is_array($produclistdata) && 
                                                                (in_array('Commercial Line', $sub_type_of_insurance) || in_array('Commercial & Personal', $sub_type_of_insurance))) { 
                                                            /*  echo 'navActive active'; */ 
                                                            } else { 
                                                                echo 'none';
                                                            } 
                                                        ?>

                                                    <div style="float: right;">
                                                        <a href="#"
                                                            class="btn btn-primary btn-block exampleModalProduct"
                                                            data-toggle="modal"
                                                            data-target="#exampleModalProductUpdate">Add Product</a>
                                                    </div>

                                                        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                                       
                                                                <div class="panel-body">

                                                                    <div class="col-md-12" style="padding:0px;">

                                                                        <table class="table table-bordered dataTable no-footer" id="ProductCommercialDataTable">
                                                                            <thead>
                                                                                <tr role="row">
                                                                                    <th>No</th>
                                                                                    <th>Product Name</th>
                                                                                    <th>Capacity</th>
                                                                                    <th style="width:25%;">Country</th>
                                                                                    <th style="width:8%;">State</th>
                                                                                    <th style="width:13%;">Action</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @if(count($product_insurance))
                                                                                    @foreach ($product_insurance as $pro)
                                                                                        @foreach ($insuranceProduct as $key => $cate)
                                                                                            @if ($cate->industry_id == $pro->id)
                                                                                                <?php
                                                                                                $state_list = DB::table('insurance_state_product')
                                                                                                    ->where('insurance_id', $insurance->id)
                                                                                                    ->where('product_id', $cate->id)
                                                                                                    ->get();

                                                                                                $state_list_first = DB::table('insurance_state_product')
                                                                                                    ->where('insurance_id', $insurance->id)
                                                                                                    ->where('product_id', $cate->id)
                                                                                                    ->first();
                                                                                                ?>
                                                                                                <tr>
                                                                                                    <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                                                    <td>
                                                                                                        <a class="btn-action exampleModalProduct1" 
                                                                                                            data-toggle="modal" 
                                                                                                            data-productName="{{ $cate->productname }}" 
                                                                                                            data-productCapacity="{{ $cate->product_capacity }}" 
                                                                                                            data-countryName="{{ $cate->country }}" 
                                                                                                            data-id="{{ $cate->id }}" 
                                                                                                            data-insuranceStateProductId="{{ $cate->id }}" 
                                                                                                            data-industryId="{{ $pro->id }}" 
                                                                                                            data-industryName="{{ $pro->name }}" 
                                                                                                            data-productType="Commercial" 
                                                                                                            data-target="#exampleModalProductUpdate1" 
                                                                                                            id="stateEdit{{ $key }}" 
                                                                                                            data-product_image="{{ $cate->product_image }}" 
                                                                                                            @if($insurance->type =='Insurance Company Wholesaler' || $insurance->type == 'Insurance Company Broker') 
                                                                                                                data-productinsurancecompany="{{ $state_list_first->productinsurancecompany }}" 
                                                                                                                data-billing="{{ $state_list_first->billing }}" 
                                                                                                                data-commissionrate="{{ $state_list_first->commission_rate }}" 
                                                                                                            @endif>
                                                                                                            {{ ucwords($cate->productname) }}
                                                                                                        </a>
                                                                                                    </td>
                                                                                                    <td style="text-align: center">{{ ucwords($cate->product_capacity) }}</td>
                                                                                                    <td style="text-align:center;">{{ ucwords($cate->country) }}</td>
                                                                                                    <td style="text-align:center;">
                                                                                                        <a class="btn-action" data-toggle="popover" title="State" data-placement="top" 
                                                                                                            data-content="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach">
                                                                                                            <i class="fa fa-eye"></i>
                                                                                                        </a>
                                                                                                    </td>
                                                                                                    <td style="width:13%;padding: 5px;text-align: center;">
                                                                                                        <a class="btn-action exampleModalProduct1" 
                                                                                                            data-toggle="modal" 
                                                                                                            data-productName="{{ $cate->productname }}" 
                                                                                                            data-productCapacity="{{ $cate->product_capacity }}" 
                                                                                                            data-countryName="{{ $cate->country }}" 
                                                                                                            data-id="{{ $cate->id }}" 
                                                                                                            data-insuranceStateProductId="{{ $cate->id }}" 
                                                                                                            data-industryId="{{ $pro->id }}" 
                                                                                                            data-industryName="{{ $pro->name }}" 
                                                                                                            data-productType="Commercial" 
                                                                                                            data-target="#exampleModalProductUpdate1" 
                                                                                                            id="stateEdit{{ $key }}" 
                                                                                                            data-product_image="{{ $cate->product_image }}" 
                                                                                                            @if($insurance->type =='Insurance Company Wholesaler' || $insurance->type == 'Insurance Company Broker') 
                                                                                                                data-productinsurancecompany="{{ $state_list_first->productinsurancecompany }}" 
                                                                                                                data-billing="{{ $state_list_first->billing }}" 
                                                                                                                data-commissionrate="{{ $state_list_first->commission_rate }}" 
                                                                                                            @endif>
                                                                                                            <i class="fa fa-edit"></i>
                                                                                                        </a>
                                                                                                        <a class="btn-action btn-delete" 
                                                                                                            onclick="if(confirm('Are you sure, You want to delete this record')) { 
                                                                                                                event.preventDefault(); 
                                                                                                                document.getElementById('delete-id-{{ $cate->id }}').submit(); 
                                                                                                            } else { 
                                                                                                                event.preventDefault(); 
                                                                                                            }" 
                                                                                                            href="{{ route('agent.deleteInsuranceProductss', $cate->id) }}" 
                                                                                                            style="margin: 0 !important;background:transparent;">
                                                                                                            <i class="fa fa-trash" style="color: #d9534f !important;"></i>
                                                                                                        </a>
                                                                                                        <form action="{{ route('agent.deleteInsuranceProductss', $cate->id) }}" method="post" 
                                                                                                            style="display:none" id="delete-id-{{ $cate->id }}">
                                                                                                            {{ csrf_field() }}
                                                                                                            {{ method_field('POST') }}
                                                                                                            <input type="hidden" name="insurance_id" value="{{ $insurance->id }}">
                                                                                                            <input type="hidden" name="product_id" value="{{ $cate->id }}">
                                                                                                            <input type="hidden" name="product_type" value="Commercial">
                                                                                                            <input type="hidden" name="delete_product_type" value="Commercial1">
                                                                                                        </form>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            @endif
                                                                                        @endforeach
                                                                                    @endforeach
                                                                                @else
                                                                                    <tr>
                                                                                        <td colspan="6" style="text-align:center;">No products found.</td>
                                                                                    </tr>
                                                                                @endif
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                <div class="tab-pane" id="Personal1">
                                                    <div style="float: right;">
                                                        <a href="#" class="btn btn-primary btn-block exampleModalProduct" data-toggle="modal" data-target="#exampleModalProductUpdates">Add Personal</a>
                                                    </div>
                                                    
                                                    <?php
                                                    $getcount = DB::table('insurance_bond')->where('insurance_id', $insurance->id)->get()->count();

                                                    if ($getcount > 0) {
                                                    ?>
                                                        <!-- <div class="col-md-12" style="padding:0px;">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered dataTable no-footer" id="PersonalDataTable">
                                                                    <thead>
                                                                        <tr role="row">
                                                                            <th>No</th>
                                                                            <th>State</th>
                                                                            <th>Type of Bond Category</th>
                                                                            <th>Type of Bond</th>
                                                                            <th>Commission New Rate </th>
                                                                            <th>Commission Renew Rate </th>
                                                                            <th>Action
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        $i == 1;

                                                                        ?>
                                                                        @foreach ($insuranceBond as $key => $bond)
                                                                        <tr class="odd">
                                                                            <td style="text-align: center">{{ $i}}</td>
                                                                            <td>{{ ucwords($bond->bond_state) }}</td>
                                                                            <td><a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $bond->id }})" data-id="{{ $bond->id }}">{{ ucwords($bond->type_of_bond) }}</a></td>
                                                                            <td><a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $bond->id }})" data-id="{{ $bond->id }}">{{ ucwords($bond->obilgee_name) }}</a></td>
                                                                            <td>@if(isset($bond->commission_rate)){{ ucwords($bond->commission_rate) }} % @endif</td>
                                                                            <td>@if(isset($bond->commission_rate_renew)){{ ucwords($bond->commission_rate_renew) }} % @endif</td>
                                                                            <td style="text-align:center;">
                                                                                <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $bond->id }})" data-id="{{ $bond->id }}"><i class="fa fa-edit"></i></a>
                                                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record')){event.preventDefault(); document.getElementById('delete-bond-id-{{ $bond->id }}').submit(); } else{event.preventDefault(); }" href="{{ route('agent.deleteInsuranceBondsd', $bond->id) }}" style="margin: 0 !important;background:transparent;"><i class="fa fa-trash" style="color: #d9534f !important;"></i></a>
                                                                                <form action="{{ route('agent.deleteInsuranceBondsd', $bond->id) }}" method="post" style="display:none" id="delete-bond-id-{{ $bond->id }}">
                                                                                    {{ csrf_field() }}
                                                                                    {{ method_field('POST') }}
                                                                                    <input type="hidden" name="insurance_id" id="insurance_id" value="{{ $insurance->id }}">
                                                                                    <input type="hidden" name="product_id" id="product_id" value="{{ $bond->id }}">
                                                                                </form>
                                                                            </td>
                                                                        </tr>
                                                                        <?php
                                                                        $i++;
                                                                        ?>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div> -->
                                                    <?php } ?>
                                                </div>
                                              
                                                <div class="tab-pane fade <?php if (is_array($produclistdata) && in_array('Life-Health', $produclistdata) && (count($produclistdata) == 1 || $active36 = 'active')) { ?> active in <?php } ?>" id="Life1">
                                                    <div class="add-btns">
                                                        <a href="#" class="btn btn-primary btn-block exampleModalProduct" data-toggle="modal" data-target="#exampleModalhelthProductUpdate">Add Health</a>
                                                    </div>
                                                    <?php
                                                    $getcount = DB::table('insurance_helth')->where('insurance_id', $insurance->id)->get()->count();
                                                    $insurancehelth = DB::table('insurance_helth')->where('insurance_id', $insurance->id)->get();
                                                    if ($getcount > 0) {
                                                    ?>
                                                        <div class="col-md-12" style="padding:0px;">
                                                            <div class="table-responsive">
                                                            <table class="table table-bordered dataTable no-footer" id="BondDataTable">
                                                                <thead>
                                                                    <tr role="row">
                                                                        <th>No</th>
                                                                        <th>State</th>
                                                                        <th>Type of Health Category</th>
                                                                        <th>Type of Health</th>
                                                                        <th>Commission New Rate </th>
                                                                        <th>Commission Renew Rate </th>
                                                                        <th>Action
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i == 1;

                                                                    ?>
                                                                    @foreach ($insurancehelth as $key => $bond)
                                                                    <tr class="odd">
                                                                        <td style="text-align: center">{{ $i}}</td>
                                                                        <td>{{ ucwords($bond->helth_state) }}</td>
                                                                        <td>
                                                                            <?php
                                                                            $helthcategory = DB::table('helthcategory')->where('id', $bond->helth_category)->first();
                                                                            ?>
                                                                            <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $bond->id }})" data-id="{{ $bond->id }}">{{ ucwords($helthcategory->name) }}</a>
                                                                        </td>
                                                                        <td><a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $bond->id }})" data-id="{{ $bond->id }}">{{ ucwords($bond->obilgee_name) }}</a></td>
                                                                        <td>@if(isset($bond->commission_rate)){{ ucwords($bond->commission_rate) }} % @endif</td>
                                                                        <td>@if(isset($bond->commission_rate_renew)){{ ucwords($bond->commission_rate_renew) }} % @endif</td>
                                                                        <td style="text-align:center;">
                                                                            <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="gethealth({{ $bond->id }})" data-id="{{ $bond->id }}"><i class="fa fa-edit"></i></a>
                                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record')){event.preventDefault(); document.getElementById('delete-bond-id-{{ $bond->id }}').submit(); } else{event.preventDefault(); }" href="{{ route('deleteInsurancehelth', $bond->id) }}" style="margin: 0 !important;background:transparent;"><i class="fa fa-trash" style="color: #d9534f !important;"></i></a>
                                                                            <form action="{{ route('deleteInsurancehelth', $bond->id) }}" method="post" style="display:none" id="delete-bond-id-{{ $bond->id }}">
                                                                                {{ csrf_field() }}
                                                                                {{ method_field('POST') }}
                                                                                <input type="hidden" name="insurance_id" id="insurance_id" value="{{ $insurance->id }}">
                                                                                <input type="hidden" name="product_id" id="product_id" value="{{ $bond->id }}">
                                                                            </form>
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
                                                    <?php } ?>

                                                </div>
                                                <div class="tab-pane fade" id="Health1">
                                                    <h3>tabs4</h3>
                                                </div>
                                                <div class="tab-pane fade" id="Annuity1">
                                                    <h3>tabs5</h3>
                                                </div>
                                                <div class="tab-pane fade <?php if (is_array($produclistdata) && in_array('Bond', $produclistdata) && (count($produclistdata) == 1 || $active36 = 'active')) { ?> active in <?php } ?>" id="Bond1" <?php if (is_array($produclistdata) && in_array('Bond', $produclistdata) && (count($produclistdata) == 1 || $active36 = 'active')) { ?> area-hidden='false' <?php } ?>>
                                                    <div style="float: right;">
                                                        <a href="#" class="btn btn-primary btn-block exampleModalProduct" data-toggle="modal" data-target="#exampleModalBondProductUpdate">Add Bond</a>
                                                    </div>
                                                    
                                                    <?php
                                                    $getcount = DB::table('insurance_bond')->where('insurance_id', $insurance->id)->get()->count();

                                                    if ($getcount > 0) {
                                                    ?>
                                                        <div class="col-md-12" style="padding:0px;">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered dataTable no-footer" id="BondDataTable">
                                                                    <thead>
                                                                        <tr role="row">
                                                                            <th>No</th>
                                                                            <th>State</th>
                                                                            <th>Type of Bond Category</th>
                                                                            <th>Type of Bond</th>
                                                                            <th>Commission New Rate </th>
                                                                            <th>Commission Renew Rate </th>
                                                                            <th>Action
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        $i == 1;

                                                                        ?>
                                                                        @foreach ($insuranceBond as $key => $bond)
                                                                        <tr class="odd">
                                                                            <td style="text-align: center">{{ $i}}</td>
                                                                            <td style="text-align: center">{{ ucwords($bond->bond_state) }}</td>
                                                                            <td style="text-align: left"><a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $bond->id }})" data-id="{{ $bond->id }}">{{ ucwords($bond->type_of_bond) }}</a></td>
                                                                            <td style="text-align: left"><a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $bond->id }})" data-id="{{ $bond->id }}">{{ ucwords($bond->obilgee_name) }}</a></td>
                                                                            <td style="text-align: center">@if(isset($bond->commission_rate)){{ ucwords($bond->commission_rate) }} % @endif</td>
                                                                            <td style="text-align: center">@if(isset($bond->commission_rate_renew)){{ ucwords($bond->commission_rate_renew) }} % @endif</td>
                                                                            <td style="text-align:center;">
                                                                                <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $bond->id }})" data-id="{{ $bond->id }}"><i class="fa fa-edit"></i></a>
                                                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record')){event.preventDefault(); document.getElementById('delete-bond-id-{{ $bond->id }}').submit(); } else{event.preventDefault(); }" href="{{ route('agent.deleteInsuranceBondsd', $bond->id) }}" style="margin: 0 !important;background:transparent;"><i class="fa fa-trash" style="color: #d9534f !important;"></i></a>
                                                                                <form action="{{ route('agent.deleteInsuranceBondsd', $bond->id) }}" method="post" style="display:none" id="delete-bond-id-{{ $bond->id }}">
                                                                                    {{ csrf_field() }}
                                                                                    {{ method_field('POST') }}
                                                                                    <input type="hidden" name="insurance_id" id="insurance_id" value="{{ $insurance->id }}">
                                                                                    <input type="hidden" name="product_id" id="product_id" value="{{ $bond->id }}">
                                                                                </form>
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
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-tab-button">
                                            <div class="btn-box" style="justify-content: center;">
                                                <input type="submit" class="btn_new_save" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                <a href='{{url('/broker-agent/agentcompany')}}' class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel </a>
                                            </div>
                                        </div>

                                    </div>
                                  
                                    <!-- panel-group -->
                                    <!-- <div class="form-tab" style="margin:10px 0; padding:0 15px;">
                                            <div class="col-md-7 col-md-offset-3">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <button type="submit" class="btn_new_save">Save</button>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <a href='{{ url('/Ganesh-Admin/insurance') }}' data-dismiss="modal"
                                                            class="btn btn-danger btn_new_cancel">
                                                            Cancel </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                </div>

                                <div class="tab-pane {{$active5}}  Agreement" id="5">
                                    <div class="responsibility-8">
                                        <div id="responsibility">
                                            <div class="tabbable-custom nav-justified">
                                                <!-- Start Tab -->
                                                <?php
                                                $active_licence = '';
                                                    $active_agreement = '';

                                                    if (request('active') === 'licence') {
                                                        $active_licence = 'active';
                                                    } else {
                                                        $active_agreement = 'active';
                                                    }
                                                ?>
                                                <ul class="nav nav-tabs nav-tabs1 nav-justified " style="margin-top: 10px;">
                                                    <li class="{{$active_agreement}}"> <a href="#agreement" data-toggle="tab" class="tab_click new_color1" id="" aria-expanded="true"> Agreement
                                                        </a> </li>
                                                    <li class="{{$active_licence}}"> <a href="#licence" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> License </a> </li>
                                                </ul>
                                                <!-- End Tab -->
                                                <div class="tab-content">
                                                    <!-- Start Company Info Tab -->

                                                    <div class="tab-pane {{$active_agreement}}" id="agreement" style="margin-top:10px;">
                                                        <?php

                                                        $getdataal = DB::table('insurance_agreement_need')->where('insurance_id', $insurance->id)->first();

                                                        ?>
                                                        <!-- === -->
                                                        <div class="agreement-group">
                                                            <div class="form-tab col-12 {{ $errors->has('country') ? ' has-error' : '' }}">
                                                                <div class="row">
                                                                    <label class="col-md-5 col-xs-5">Do you need agreement :<!-- <span class="star-required">*</span> --></label>
                                                                    <div class="col-lg-7 col-md-7 col-xs-7">
                                                                        <div class="row">
                                                                            <div class="col-md-6  col-xs-10 ">
                                                                                <select name="youneedagreement" id="youneedagreement" class="form-control">
                                                                                    <option value="">Select</option>
                                                                                    <option value="Yes" <?php if (isset($getdataal->youneedagreement) && $getdataal->youneedagreement == "Yes") {
                                                                                                            echo "selected";
                                                                                                        } ?>>Yes</option>
                                                                                    <option value="No" <?php if (isset($getdataal->youneedagreement) && $getdataal->youneedagreement == "No") {
                                                                                                            echo "selected";
                                                                                                        } ?>>No</option>
                                                                                </select>
                                                                                @if ($errors->has('license_country'))
                                                                                <span class="help-block">
                                                                                    <strong>{{ $errors->first('license_country') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                            <!-- <div class="col-xs-1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                                                            <!-- <div class="col-lg-1 purchase_estimate_date-asteriskyouneedagreement error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="agreement-group">
                                                            <div class="row">
                                                                <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                                                    <label class="col-md-5 col-xs-5">Producer ID (Account #) :<!-- <span class="star-required">*</span> --></label>
                                                                    <div class="col-lg-7 col-md-7 col-xs-7">
                                                                    <div class="row">
                                                                        <div class="col-md-6 col-xs-10">
                                                                        <input type="text" name="producerid" id="producerid" class="form-control producerid" value="@if(isset($getdataal->producerid)){{$getdataal->producerid}}@endif" style="margin-top: 4px;">

                                                                        </div>
                                                                        <!-- <div class="col-lg-1 purchase_estimate_date-asteriskproducerid error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                                                                    </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="agreement-group">
                                                            <div class="row">
                                                                <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                                                    <label class="col-md-5 col-xs-5">Effective Date :</label>
                                                                    <div class="col-lg-7 col-md-7 col-xs-7">
                                                                    <div class="row">

                                                                        <div class="col-md-6 col-xs-10">
                                                                            <input type="text" name="effectivedate" class="form-control" id="effective_dateagree" value="@if(isset($getdataal->effectivedate)){{$getdataal->effectivedate}} @endif" class="effective_date1 opendate" style="margin-top: 4px;" placeholder="(MM/DD/YYYY)">
                                                                        </div>
                                                                    </div>
                                                                    </div>
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="agreement-group add-btn-box">
                                                            <div class="row">
                                                                <div class="col-lg-6 col-md-offset-5  col-xs-offset-6 col-md-7  col-xs-6">
                                                                    <div class="btn-box">
                                                                        <ul>
                                                                            <li><input type="button" class="btn_new_save add-btn" id="addLicenseInfoagreem" name="savedata" value="Add" style="height: 30px !important;"></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        
                                                        <div class="add-btns" <?php if (isset($getdataal->youneedagreement) && $getdataal->youneedagreement == 'Yes') { ?> style="" <?php } else { ?> style="display:none;" <?php } ?>>
                                                            <a class="btn btn-primary note contact-table add-button" data-toggle="modal" data-target="#addagreement">Add Agreement</a>
                                                            <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                        </div>
                                                        <input type="hidden" name="tabtoredirect" value="12">
                                                        <div id="" <?php if (isset($getdataal->youneedagreement) && $getdataal->youneedagreement == 'Yes') { ?> style="" <?php } else { ?> style="display:none;" <?php } ?>>
                                                        <div class="table-responsive">
                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="QuestionDataTableagreement">
                                                                <thead class="table-thead">
                                                                    <tr>
                                                                        <th style="text-align: center;width: 50px;padding-right: 0 !important;min-width: 40px;">No</th>
                                                                        <th style="text-align: center">Type of Agreement</th>
                                                                        <th>Date</th>
                                                                        <th style="text-align: center">Document File</th>
                                                                        <th style="text-align: center">Time</th>
                                                                        <th style="text-align: center;width: 50px;" class="noExport">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($insagreement as $agreement)


                                                                    <tr>
                                                                        <td style="text-align: center;">{{ $loop->index + 1 }}</td>
                                                                        <td style="">{{ ucfirst($agreement->typeofagreement) }}</td>
                                                                        <td style="">{{ ucfirst($agreement->date) }}</td>
                                                                        <td style="">
                                                                            @if(!empty($agreement->type_of_agreement))
                                                                            <img src="{{ s3_private_url('type_of_agreement/' . $agreement->type_of_agreement) }}" style="height:40px;">
                                                                            @endif
                                                                        </td>
                                                                        <td style="">
                                                                            <?php

                                                                            $time = explode(' ', $agreement->created_at);
                                                                            ?>
                                                                            {{$time['1']}}
                                                                        </td>

                                                                        <td> <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getgreement({{ $agreement->id }})" data-id="{{ $agreement->id }}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                                                                            <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_id_{{$agreement->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                            <form action="{{ route('deleteInsQuestionInfoagreement2', $agreement->id) }}" method="post" style="display:none" id="delete_id_{{ $agreement->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        </div>
                                                        <div class="clearfix"></div>
                                                        <!--<div class="form-group QuestionsubmitButton" style="margin-top:20px;display:@if(count($insQuestionData)) block @else none @endif" >
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input class="btn_new_save"  type="submit"
                                                        name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                </div>
                                                <div class="col-md-2">
                                                    <a class="btn_new_cancel" href='{{ url('/Ganesh-Admin/insurance') }}' style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">Cancel</a>
                                                </div>
                                            </div>
                                        </div>-->
                                                    </div>
                                                    <div class="tab-pane {{$active_licence}}" id="licence" style="margin-top:10px;">
                                                        <form action="{{route('insurance.agentaddInsLicenseInfos')}}" id="AddLicenseForm" method="post" enctype="multipart/form-data">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" id="id" name="insuranceid" value="{{$insurance->id}}">
                                                            <!--  -->
                                                            <div class="licence-group">
                                                                <div class="row">
                                                                    <label class="col-md-5 col-xs-5">Country : <span class="star-required"></span></label>
                                                                    <div class="col-lg-7 col-md-7 col-xs-7">
                                                                        <div class="row">
                                                                            <div class="col-md-6  col-xs-10">
                                                                                <select name="license_country" id="license_country" data-country="{{ $insurance->country }}" class="form-control bfh-countries countryId">

                                                                                </select>
                                                                                @if ($errors->has('license_country'))
                                                                                <span class="help-block">
                                                                                    <strong>{{ $errors->first('license_country') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="licence-group">
                                                                <div class="row">
                                                                    <label class="col-md-5 col-xs-5">State : <span class="star-required"></span></label>
                                                                    <div class="col-lg-7 col-md-7 col-xs-7">
                                                                        <div class="row">
                                                                            <div class="col-md-6 col-xs-10">
                                                                                <select id="license_state" name="license_state" class="form-control bfh-states" data-state="{{ $insurance->state }}" data-country="license_country" placeholder="State">

                                                                                </select>
                                                                                @if ($errors->has('license_state'))
                                                                                <span class="help-block">
                                                                                    <strong>{{ $errors->first('license_state') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- <div class="licence-group">
                                                                <div class="row">
                                                                    <label class="col-md-5 col-xs-5">Type of License : <span class="star-required"></span></label>
                                                                    <div class="col-lg-7 col-md-7 col-xs-7">
                                                                        <div class="row">
                                                                            <div class="col-md-6 col-xs-10">
                                                                                /* $typeexiting = DB::table('ins_license')->select('typeofInsurance')->where('ins_id', $insurance->id)->get();

                                                                                $exitingdata = [];
                                                                                foreach ($typeexiting as $key => $value) {
                                                                                    $exitingdata[] = $value->typeofInsurance;
                                                                                }
                                                                                if (!empty($insurance->type_of_insurance_company)) {
                                                                                    $typeofinsu = explode(',', $insurance->type_of_insurance_company);
                                                                                ?> */
                                                                                    <select name="typeodinsurancecompanylice" class="form-control">
                                                                                    <option value="Property-Casualty">Property-Casualty</option>
                                                                                    </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div> -->

                                                            <div class="licence-group">
                                                                <div class="row">
                                                                    <label class="col-md-5 col-xs-5">Type of License : <span class="star-required"></span></label>
                                                                    <div class="col-lg-7 col-md-7 col-xs-7">
                                                                        <div class="row">
                                                                            <div class="col-md-6 col-xs-10">
                                                                            @if (!empty($insurance->type_of_insurance_company))
                                                                                @php
                                                                                    $typeofinsu = explode(',', $insurance->type_of_insurance_company);
                                                                                @endphp
                                                                                <select id="typeodinsurancecompanylice" name="typeodinsurancecompanylice" class="form-control">
                                                                                   <option value="">--Select--</option> 
                                                                                    @foreach ($typeofinsu as $value)
                                                                                        <option value="{{ $value }}">{{ $value }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="licence-group">
                                                                <div class="row">
                                                                    <label class="col-md-5 col-xs-5"> License No :</label>
                                                                    <div class="col-lg-7 col-md-7 col-xs-7">
                                                                        <div class="row">
                                                                            <div class="col-md-6 col-xs-10">
                                                                     
                                                                                    <input type="text" class="form-control" id="license_no" name="license_no" placeholder="License No" onkeydown="return (event.keyCode!=13);">
                                                                                
                                                                                @if ($errors->has('license_no'))
                                                                                <span class="help-block">
                                                                                    <strong>{{ $errors->first('license_no') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="licence-group">
                                                                <div class="row">
                                                                    <label class="col-md-5 col-xs-5">Document file :</label>

                                                                    <div class="col-lg-7 col-md-7 col-xs-7">
                                                                        <div class="row">
                                                                            <div class="col-md-6 col-xs-10">
                                                                            <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                                                            Browse for File... 
                                                                                <input type="file" class="form-control" id="license_no" name="license_file" placeholder="License No" onkeydown="return (event.keyCode!=13);">
                                                                                </label>
                                                                                @if ($errors->has('license_no'))
                                                                                <span class="help-block">
                                                                                    <strong>{{ $errors->first('license_no') }}</strong>
                                                                                </span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="licence-group">
                                                                <div class="row">
                                                                    <label class="col-md-5"></label>
                                                                    <div class="col-lg-7 col-md-7">
                                                                        <input type="submit" class="btn_new_save add-btn" id="addLicenseInfo123" name="submit" value="Add" style="height: 30px !important;">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!--  -->


                                                            <!-- <div class="row">
                                                                <div class="col-md-12  col-xs-12">
                                                                    <div class="col-md-2" style="padding:0px;">
                                                                        <div class="form-tab col-md-6 {{ $errors->has('country') ? ' has-error' : '' }}">
                                                                            <label class="col-md-5">Country : <span class="star-required">*</span></label>
                                                                            <div class="col-lg-7 col-md-8">
                                                                                <div class="row">
                                                                                    <div class="col-md-12  col-xs-12">
                                                                                        <select name="license_country" id="license_country" data-country="{{ $insurance->country }}" class="form-control bfh-countries countryId">

                                                                                        </select>
                                                                                        @if ($errors->has('license_country'))
                                                                                        <span class="help-block">
                                                                                            <strong>{{ $errors->first('license_country') }}</strong>
                                                                                        </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                                                            <label class="col-md-4" style="margin-left: -37px;">State : <span class="star-required">*</span></label>
                                                                            <div class="col-md-6">
                                                                                <div class="row">
                                                                                    <div class="col-md-12  col-xs-12">
                                                                                        <select id="license_state" name="license_state" class="form-control bfh-states" data-state="{{ $insurance->state }}" data-country="license_country" placeholder="State">

                                                                                        </select>
                                                                                        @if ($errors->has('license_state'))
                                                                                        <span class="help-block">
                                                                                            <strong>{{ $errors->first('license_state') }}</strong>
                                                                                        </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2" style="margin-left: 1px;">
                                                                        <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                                                            <label class="col-md-4" style="/* align-content: space-around; */white-space: nowrap;margin-left: -92px;">Type of License : <span class="star-required">*</span></label>
                                                                            <div class="col-md-8">
                                                                                <div class="row">
                                                                                    <div class="col-md-12" style="margin-left: 15px;width: 145%;">
                                                                                        <?php

                                                                                        $typeexiting = DB::table('ins_license')->select('typeofInsurance')->where('ins_id', $insurance->id)->get();

                                                                                        $exitingdata = [];
                                                                                        foreach ($typeexiting as $key => $value) {
                                                                                            $exitingdata[] = $value->typeofInsurance;
                                                                                        }
                                                                                        if (!empty($insurance->type_of_insurance_company)) {
                                                                                            $typeofinsu = explode(',', $insurance->type_of_insurance_company);

                                                                                        ?>
                                                                                            <select name="typeodinsurancecompanylice" class="form-control">
                                                                                                <?php
                                                                                                foreach ($typeofinsu as $key => $value) {
                                                                                                    if (in_array($value, $exitingdata)) {
                                                                                                    } else {
                                                                                                ?>
                                                                                                        <option value="{{$value}}">{{$value}}</option>
                                                                                                <?php }
                                                                                                } ?>
                                                                                            </select>
                                                                                        <?php } ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-md-2" style="padding:0px;" id="showlicensenmber">
                                                                        <div class="form-tab {{ $errors->has('license_no') ? ' has-error' : '' }}">
                                                                            <label class="col-md-3" style="white-space: nowrap;"> License No :</label>
                                                                            <div class="col-md-8">
                                                                                <div class="row">
                                                                                    <div class="col-md-12  col-xs-12">
                                                                                        <input type="text" class="form-control" id="license_no" name="license_no" placeholder="License No" onkeydown="return (event.keyCode!=13);">
                                                                                        @if ($errors->has('license_no'))
                                                                                        <span class="help-block">
                                                                                            <strong>{{ $errors->first('license_no') }}</strong>
                                                                                        </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3" style="padding:0px;" id="uploadfileshow">
                                                                        <div class="form-tab {{ $errors->has('license_no') ? ' has-error' : '' }}">
                                                                            <label class="col-md-3" style="white-space: nowrap;">Document file :</label>
                                                                            <div class="col-md-8">
                                                                                <div class="row">
                                                                                    <div class="col-md-12  col-xs-12">
                                                                                        <input type="file" class="form-control" id="license_no" name="license_file" placeholder="License No" onkeydown="return (event.keyCode!=13);">
                                                                                        @if ($errors->has('license_no'))
                                                                                        <span class="help-block">
                                                                                            <strong>{{ $errors->first('license_no') }}</strong>
                                                                                        </span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2" style="padding:0px;width:55px; ">
                                                                        <input type="submit" class="btn_new_save" id="addLicenseInfo123" name="submit" value="Add">
                                                                    </div>
                                                                </div>
                                                            </div> -->
                                                        </form>

                                                        
                                                        <div class="row">
                                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                                <span class="recordLicense" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                                                    <?php $usa_license = 0;
                                                                    $ind_license = 0;
                                                                    ?>
                                                                    @foreach ($insLicenseData as $lic)
                                                                    @if($lic->country == 'USA')
                                                                    <?php $usa_license++; ?>
                                                                    @endif
                                                                    @if($lic->country == 'IND')
                                                                    <?php $ind_license++; ?>
                                                                    @endif
                                                                    @endforeach
                                                                    <div class="panel panel-default" @if($usa_license==0) style="display:none;" @endif>
                                                                        <div class="panel-heading" role="tab" id="heading-usalicence">
                                                                            <h4 class="panel-title">
                                                                                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-licence-usalicence" aria-expanded="true" aria-controls="collapse-usalicence">
                                                                                    USA</a>
                                                                            </h4>
                                                                        </div>
                                                                        <div id="collapse-licence-usalicence" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-usalicence">
                                                                            <div class="panel-body">

                                                                                <!--<ul id="ul" style="list-style-type: none;">-->
                                                                                <div class="col-md-12" style="padding:0px;" id="addLicenseTable_USA">
                                                                                    <div class="table-responsive">
                                                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="DataTable_USA">
                                                                                            <thead class="table-thead">
                                                                                                <tr>
                                                                                                    <th style="text-align: center; width: 0;padding-right: 0 !important;max-width: 20px !important;min-width: 40px;">No</th>
                                                                                                    <th style="text-align: center">State</th>
                                                                                                    <th style="text-align: center">Type of License</th>
                                                                                                    <th style="text-align: center">License No</th>
                                                                                                    <th style="text-align: center">Views file</th>
                                                                                                    <th style="text-align: center;" class="noExport">Action</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                @foreach ($insLicenseData as $lic)
                                                                                                @if($lic->country == 'USA')
                                                                                                <tr>
                                                                                                    <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                                                    <td style="text-align: center;">{{ $lic->state }}</td>
                                                                                                    <td>{{ $lic->typeofInsurance }} </td>
                                                                                                    <td>{{ $lic->license_no }}
                                                                                                    </td>
                                                                                                    <td style="text-align: center"> @if(isset($lic->license_file)) <img src="{{$lic->license_file}}" style="height:50px;width: 50px;"><a href="{{$lic->license_file}}" target="_blank"><i class="fa fa-eye" style="font-size:24px;"></i></a>@endif
                                                                                                    </td>
                                                                                                    <td style="text-align:center;">
                                                                                                        <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getLicense({{ $lic->id }})" data-id="{{ $lic->id }}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                                                                                                        <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                                        {event.preventDefault(); document.getElementById('deletelic_id_{{$lic->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                                                        <form action="{{ route('deleteInsLicenseInfo2', $lic->id) }}" method="post" style="display:none" id="deletelic_id_{{ $lic->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                @endif
                                                                                                @endforeach
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div><!-- panel-group -->
                                                                    <div class="panel panel-default" @if($ind_license==0) style="display:none;" @endif>
                                                                        <div class="panel-heading" role="tab" id="heading-indlicence">
                                                                            <h4 class="panel-title">
                                                                                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-licence-indlicence" aria-expanded="true" aria-controls="collapse-indlicence">
                                                                                    IND</a>
                                                                            </h4>
                                                                        </div>
                                                                        <div id="collapse-licence-indlicence" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-indlicence">
                                                                            <div class="panel-body">

                                                                                <!--<ul id="ul" style="list-style-type: none;">-->
                                                                                <div class="col-md-12" style="padding:0px;" id="addLicenseTable_IND">
                                                                                <div class="table-responsive">
                                                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="DataTable_IND">
                                                                                        <thead class="table-thead">
                                                                                            <tr>
                                                                                                <th style="text-align: center;">No</th>
                                                                                                <th style="text-align: center">State</th>
                                                                                                <th style="text-align: center">Type of License</th>
                                                                                                <th style="text-align: center">License No</th>
                                                                                                <th style="text-align: center">Views file</th>
                                                                                                <th style="text-align: center;" class="noExport">Action</th>
                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                                                                            @foreach ($insLicenseData as $lic)
                                                                                            @if($lic->country == 'IND')
                                                                                            <tr>
                                                                                                <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                                                <td style="text-align: center;">{{ $lic->state }}</td>
                                                                                                <td>{{ $lic->typeofInsurance }} </td>
                                                                                                <td>{{ $lic->license_no }}
                                                                                                </td>
                                                                                                <td> @if(isset($lic->license_file)) <img src="{{$lic->license_file}}" style="height:50px;width: 50px;"><a href="{{$lic->license_file}}" target="_blank"><i class="fa fa-eye" style="font-size:24px;"></i></a>@endif
                                                                                                </td>
                                                                                                <td style="text-align:center;">
                                                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getLicense({{ $lic->id }})" data-id="{{ $lic->id }}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                                                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                                    {event.preventDefault(); document.getElementById('deletelic_id_{{$lic->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                                                    <form action="{{ route('deleteInsLicenseInfo2', $lic->id) }}" method="post" style="display:none" id="deletelic_id_{{ $lic->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                                                </td>
                                                                                            </tr>
                                                                                            @endif
                                                                                            @endforeach
                                                                                        </tbody>
                                                                                    </table>
                                                                                </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div><!-- panel-group -->
                                                                </div>
                                                            </div>


                                                        </div>

                                                        <!-- <div class="form-tab ">
                                                                <label class="col-md-3"></label>
                                                                <div class="col-lg-7 col-md-8">
                                                                    <div class="row">
                                                                        <div class="col-md-3">
                                                                            <button type="submit" class="btn_new_save">Save</button>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <a href="#" data-dismiss="modal" class="btn btn-danger btn_new_cancel">
                                                                                Cancel </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div> -->
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Start Rating Tab -->

                                <div class="tab-pane {{$active10}} rating-tab" id="10">
                                    <div class="continfo_tabs_main">

                                        <!-- <div class="col-md-12 col-sm-12 col-xs-12"  style="text-align: end"> -->
                                        <div class="add-rating add-btns" >
                                            <a class="btn btn-primary add-button" data-toggle="modal" data-target="#addRating" style="margin-right:0px;">Add Rating</a>
                                        </div>
                                        <div id="addRatingTable">
                                            @if(count($insRatingData))
                                            <div class="table-responsive">
                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="RatingDataTable">
                                                    <thead class="table-thead">
                                                        <tr>
                                                            <th style="text-align: center;width: 4%;">No</th>
                                                            <th style="text-align: center;">Company</th>
                                                            <th style="text-align: center;width: 18%;">Rating</th>
                                                            <th style="text-align: center;width: 30%;">As Of Rating</th>
                                                            <th style="text-align: center;width: 8%;" class="noExport">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($insRatingData as $rating)
                                                        <tr>
                                                            <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                            <td><a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getRating({{ $rating->id }})" data-id="{{ $rating->id }}">{{ ucfirst($rating->rating_company) }}</a></td>
                                                            <td>
                                                                <div class="star-rating{{$loop->index}} starsListing">
                                                                    <span class="fa fa-star-o" data-rating="1"></span>
                                                                    <span class="fa fa-star-o" data-rating="2"></span>
                                                                    <span class="fa fa-star-o" data-rating="3"></span>
                                                                    <span class="fa fa-star-o" data-rating="4"></span>
                                                                    <span class="fa fa-star-o" data-rating="5"></span>
                                                                    <input type="hidden" name="rating" value="{{ $rating->rating }}" class="rating-value{{ $loop->index }}">
                                                                </div>
                                                                <script>
                                                                    $(document).ready(function() {
                                                                        var $star_rating1 = $('.star-rating{{$loop->index}} .fa');
                                                                        var SetRatingStar1 = function() {
                                                                            return $star_rating1.each(function() {
                                                                                if (parseInt($star_rating1.siblings('input.rating-value{{$loop->index}}').val()) >= parseInt($(this).data('rating'))) {
                                                                                    return $(this).removeClass('fa-star-o').addClass('fa-star');
                                                                                } else {
                                                                                    return $(this).removeClass('fa-star').addClass('fa-star-o');
                                                                                }
                                                                            });
                                                                        }
                                                                        SetRatingStar1();
                                                                    });
                                                                </script>
                                                            </td>
                                                            <td>{{ $rating->as_of_rating }}</td>
                                                            <td style="text-align:center;">
                                                                <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getRating({{ $rating->id }})" data-id="{{ $rating->id }}"><i class="fa fa-edit"></i></a>
                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault(); document.getElementById('delete_rating_id_{{$rating->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                <form action="{{ route('deleteInsRatingInfo3', $rating->id) }}" method="post" style="display:none" id="delete_rating_id_{{ $rating->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                <form action="{{ route('deleteInsRatingInfo3', $rating->id) }}" method="post" style="display:none" id="delete_rating_id_{{ $rating->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- rating Information -->
                                <div id="addRating" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width: 600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Add Rating</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form action="" method="post" id="addRatingForm">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%;">
                                                    <div class="form-group {{ $errors->has('ins_rating_company') ? ' has-error' : '' }}" style="margin-top:5px;">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>Rating Company : </label></div>
                                                        <div class="col-md-5" style="margin-top:5px;">
                                                            <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="ins_rating_company" id="ins_rating_company" required>
                                                                <option value="">--Select--</option>
                                                                @foreach($ratings as $rating)
                                                                @if(!in_array($rating->company_name,$ratings_used))
                                                                <option value="{{$rating->company_name}}">{{$rating->company_name}}</option>
                                                                @endif
                                                                @endforeach
                                                            </select>
                                                            @if ($errors->has('ins_rating_company'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('ins_rating_company') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        
                                                        <div class="col-md-2" style="margin-top:5px; display:flex ">
                                                            <a class="btn btn-primary" data-toggle="modal" data-target="#addRatingCompanyModal" style="margin-right: 5px    !important;" class="redius"><i class="fa fa-plus"></i></a>
                                                            <a class="btn btn-primary modalRatingCompany" style="margin-right: 0px;" data-toggle="modal" data-target="#deleteRatingCompanyModal" class="redius"><i class="fa fa-minus"></i></a>
                                                        </div>
                                                        <div class="col-md-1 purchase_estimate_date-asteriskins_rating_company error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>
                                                    <div class="form-group {{ $errors->has('rating') ? ' has-error' : '' }}" style="margin-top:5px">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>Rating : </label></div>
                                                        <div class="col-md-6" style="margin-top:5px;">
                                                            <div class="star-rating2">
                                                                <span class="fa fa-star-o" data-rating="1"></span>
                                                                <span class="fa fa-star-o" data-rating="2"></span>
                                                                <span class="fa fa-star-o" data-rating="3"></span>
                                                                <span class="fa fa-star-o" data-rating="4"></span>
                                                                <span class="fa fa-star-o" data-rating="5"></span>
                                                                <input type="hidden" name="rating" id="ins_rating" class="rating-value2">
                                                            </div>
                                                            @if ($errors->has('rating'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('rating') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="form-group {{ $errors->has('as_of_rating') ? ' has-error' : '' }}" style="margin-top:5px">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label> As Of Rating : </label></div>
                                                        <div class="col-md-7" style="margin-top:5px">
                                                            <input type="text" class="form-control" name="ins_as_of_rating" id="ins_as_of_rating" required>
                                                            @if ($errors->has('as_of_rating'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('as_of_rating') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-1 purchase_estimate_date-asteriskins_as_of_rating error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>


                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="addRatingInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                            </ul>                                                                                                                       
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div id="editRating" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width:650px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note" style="max-width:650px;">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Rating</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form method="post" id="editRatingForm">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width:100%;">
                                                    <input name="editratingid" value="" type="hidden" placeholder="" id="editratingid" class="form-control">
                                                    <input name="edit_rating_ins_id" value="" type="hidden" placeholder="" id="edit_rating_ins_id" class="form-control" style="margin-top:5px;">
                                                    <div class="form-group {{ $errors->has('rating_company') ? ' has-error' : '' }}">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>Rating Company : </label></div>
                                                        <div class="col-md-6" style="margin-top:5px">
                                                            <select class="form-control valid" aria-required="true" aria-invalid="false" name="edit_rating_company" id="edit_rating_company" readonly style="pointer-events:none;appearance:none;">
                                                                <option value="">--Select--</option>
                                                                @foreach($ratings as $rating)
                                                                <option value="{{$rating->company_name}}">{{$rating->company_name}}</option>
                                                                @endforeach
                                                            </select>
                                                            @if ($errors->has('rating_company'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('rating_company') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-2" style="margin-top:5px;display:flex;">
                                                            <a class="btn btn-primary" data-toggle="modal" data-target="#addRatingCompanyModal" style="margin-right: 2px    !important;" class="redius"><i class="fa fa-plus"></i></a>
                                                            <a class="btn btn-primary modalRatingCompany" style="margin-right: 0px;" data-toggle="modal" data-target="#deleteRatingCompanyModal" class="redius"><i class="fa fa-minus"></i></a>
                                                        </div>
                                                    </div>
                                                    <div class="form-group {{ $errors->has('rating') ? ' has-error' : '' }}" style="margin-top:5px;">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>Rating : </label></div>
                                                        <div class="col-md-6" style="margin-top:5px;">
                                                            <div class="star-rating">
                                                                <span class="fa fa-star-o" data-rating="1"></span>
                                                                <span class="fa fa-star-o" data-rating="2"></span>
                                                                <span class="fa fa-star-o" data-rating="3"></span>
                                                                <span class="fa fa-star-o" data-rating="4"></span>
                                                                <span class="fa fa-star-o" data-rating="5"></span>
                                                                <input type="hidden" name="edit_rating" id="edit_rating" class="rating-value">
                                                            </div>
                                                            @if ($errors->has('rating'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('rating') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="form-group {{ $errors->has('as_of_rating') ? ' has-error' : '' }}" style="margin-top:5px;">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label> As Of Rating : </label></div>
                                                        <div class="col-md-6" style="margin-top:5px;">
                                                            <input type="text" class="form-control" name="edit_as_of_rating" id="edit_as_of_rating" required>
                                                            @if ($errors->has('as_of_rating'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('as_of_rating') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="form-tab-button">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="editRatingInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                            </ul>
                                                        </div>

                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="addRatingCompanyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
                                    <div class="modal-dialog" role="document" style="max-width:600px;">
                                        <div class="modal-content" style=" padding: 0 !important;">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>
                                                <h4 class="modal-title col-md-5" style="font-weight:700;">Add Rating Company</h4>
                                                <span class="pull-right col-md-3" style="font-weight:700;text-align:right;">&nbsp;</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form action="" method="post" id="ajax3">
                                                {{csrf_field()}}
                                                <div class="modal-body" style="width:100%;">
                                                    <div class="form-group {{ $errors->has('rating_company_name') ? ' has-error' : '' }}" style="margin-top:5px;">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label>Company Name : </label></div>
                                                        <div class="col-md-7" style="margin-top:5px;">
                                                            <input type="text" class="form-control" name="rating_company_name" id="rating_company_name" required>
                                                            @if ($errors->has('rating_company_name'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('rating_company_name') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskrating_company_name error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>

                                                    <div class="form-group {{ $errors->has('rating_company_website') ? ' has-error' : '' }}" style="margin-top:5px;">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label> Website : </label></div>
                                                        <div class="col-md-7" style="margin-top: 5px;">
                                                            <input type="text" class="form-control" value="http://" name="rating_company_website" id="rating_company_website" required>
                                                            @if ($errors->has('rating_company_website'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('rating_company_website') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskrating_company_website error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>
                                                    <div class="form-group {{ $errors->has('rating_company_note') ? ' has-error' : '' }}" style="margin-top:5px;">
                                                        <div class="col-md-4" style="text-align:right;margin-top: 5px;"><label> Note : </label></div>
                                                        <div class="col-md-7" style="margin-top:5px;">
                                                            <textarea class="form-control" name="rating_company_note" id="rating_company_note"></textarea>
                                                            @if ($errors->has('rating_company_note'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('rating_company_note') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><button type="button" id="addRatingCompany" class="btn btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">Save</button></li>
                                                                <li><button type="button" class="btn btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">Cancel</button></li>
                                                            </ul>
                                                        </div>                                                        
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!--Minus Rating company Model Start-->
                                <div class="modal fade" id="deleteRatingCompanyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
                                    <div class="modal-dialog" role="document" style="max-width: 600px;">
                                        <div class="modal-content" style=" padding: 0 !important;">
                                            <div class="modal-header icon-header" style="">
                                                <h4 class="modal-title" id="deleteRatingCompanyModalLabel" style="text-align:center;">Rating Company
                                                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </h4>
                                            </div>
                                            <div class="modal-body" id="minus-ratingcompany-model-body" style="width:100%;  padding:20px !important;">

                                            </div>
                                            <div class="modal-footer" style="text-align:center;">
                                                <div class="btn-box">
                                                    <ul>
                                                        <li><button type="button" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;" class="btn btn-danger btn_new_cancel" data-dismiss="modal">Cancel</button></li>
                                                    </ul>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               
                                <!--Minus Rating company Model End-->
                                <!-- End Rating Tab -->

                                <div class="tab-pane {{$active11}}" id="11">
                                    @if($insurance->type == 'Insurance Company Wholesaler' || $insurance->type == 'Insurance Company Broker')
                                    <!-- <div class="col-md-12 col-sm-12 col-xs-12"> -->

                                    <input type="hidden" name="tabtoredirect" value="11">
                                    <div id="addCommissionTable22" style="margin-top:7px;">
                                        <div class="add-btns">
                                            <a class="btn btn-primary note contact-table  add-button" data-toggle="modal" data-target="#addCommission">Add Represent</a>
                                            <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="CommissionDataTable">
                                                <thead class="table-thead">
                                                    <tr>
                                                        <th style="text-align: center;width:5%">No</th>
                                                        <th style="text-align: center;width:15%">DMI No</th>
                                                        <th>Insurance Company</th>
                                                        <th>State</th>
                                                        <!-- <th style="text-align: center;width:10%">Product</th> -->
                                                        <th style="text-align: center;width:8%" class="noExport">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                 $index = 1;
                                                ?>
                                                @foreach ($insCommissionData as $commiss)
                                             
                                             <?php 
                                          $companyinforee= DB::table('insurancecompany')->where('id', $commiss->commission_insurance_company)->first();
                                             ?>
                                     <tr>
                                         <td style="text-align: center">{{$index}}</td>
                                         
                                         <td style="text-align: center">@if(isset($companyinforee->insuranceid)){{$companyinforee->insuranceid}}@endif</td>
                                         
                                         <td style="text-align: center">@if(isset($companyinforee->company_name)){{$companyinforee->company_name}}@endif</td>
                                        
                                         <td style="text-align: center">@if(isset($companyinforee->state))
                                          <?php
                                                                         $allste = explode(',', $commiss->statename);
                                                                         if(count($allste) > 1)
                                                                         {   
                                                                     ?>
                                                                     <a 
                                                                         class="btn-action" 
                                                                         data-toggle="popover" 
                                                                         title="State" 
                                                                         data-placement="top" 
                                                                         data-content="{{ count($allste) > 1 ? $commiss->statename : $allste[0] }}">
                                                                         <i class="fa fa-eye" style="font-size: 16px; color: #337ab7;"></i>
                                                                     </a>
                                                                     <?php }else{
                                                                         echo $commiss->statename;
                                                                     } ?>@endif</td>
                                                        <!-- <td style="text-align: center"><a class="btn-action btn-view-eye" style="background:transparent" href="javascript:void(0)" onclick="getCommissions({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-eye"></i></a> </td> -->
                                                        <td style="text-align:center;">
                                                            <!-- <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getCommission({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-edit"></i></a> -->
                                                            <a class="btn-action btn-delete" style="background:transparent " 
                                                                onclick="confirmDelete({{ $commiss->id }})" href="#">
                                                                    <i class="fa fa-trash" style="font-size: 16px; color:red;"></i>
                                                                </a>

                                                                <form action="{{ route('updateInsCommission', $commiss->id) }}" method="POST" 
                                                                    style="display:none" id="update_commission_id_{{ $commiss->id }}">
                                                                    @csrf
                                                                    <input type="hidden" name="insuranceid" value="{{ $commiss->id }}">
                                                                </form>
                                                                <script>
                                                                    function confirmDelete(id) {
                                                                        if (confirm('Are you sure you want to delete this record?')) {
                                                                            document.getElementById('update_commission_id_' + id).submit();
                                                                        }
                                                                    }
                                                                </script>
                                                        </td>
                                                    </tr>
                                                    <?php $index++; ?>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div id="addCommission" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="max-width: 700px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="max-width:700px;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Add Represent</h4>
                                                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                <form action="" method="post" id="addCommissionForm">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body " style="width: 100%;">
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="commission_insurance_company">Insurance Company : </label>
                                                            </div>                                                           
                                                            
                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                                <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="commission_insurance_company">
                                                                <option value="">--Select--</option>
                                                                    @foreach($InsuranceCompanies as $ins_cmp)
                                                                    @if(!in_array($ins_cmp->id,$usedInsuranceCompaniesForCommission))
                                                                    <option value="{{$ins_cmp->id}}">{{$ins_cmp->company_name}}</option>
                                                                    @endif
                                                                    @endforeach
                                                            
                                                                </select>
                                                            </div>

                                                            <div class="col-md-1 col-xs-2 ">
                                                                <a class="" href="https://domyinsurance.com/live/broker-agent/agentcompany/create" title="Work Status - Share Ledger">
                                                                    <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>
                                                                </a>
                                                            </div>
                                                            <div class="col-xs-1 purchase_estimate_date-asteriskcommission_insurance_company error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                        </div>
                                                        <!-- <div class="form-group" style="margin-top:5px;">
                                                                <div class="col-sm-4" style="text-align:right;margin-top: 5px;"><label for="commission_type_of_billing">Type of Billing : <span class="star-required">*</span></label></div>
                                                                <div class="col-md-8" style="margin-top:5px;">
                                                                    <select class="form-control valid" aria-required="true" aria-invalid="false" name="commission_type_of_billing" id="commission_type_of_billing">
                                                                        <option value="">--Select--</option>
                                                                        <option value="Agency Billing">Agency Billing</option>
                                                                        <option value="Direct Billing">Direct Billing</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="form-group" style="margin-top:5px;">
                                                                <div class="col-sm-4" style="text-align:right;margin-top: 5px;"><label for="ins_commission_rate">Commission Rate : <span class="star-required">*</span></label></div>
                                                                <div class="col-md-8" style="margin-top:5px;">
                                                                    <input type="text" name="ins_commission_rate" id="ins_commission_rate" class="form-control" >
                                                                </div>
                                                        </div>-->
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="commission_note">Note : <span class="star-required">&nbsp;&nbsp;</span></label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <textarea name="commission_note" id="commission_note" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label for="commission_note">state :</label></div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <?php
                                                                $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                                                ?>
                                                                <select name="stateoldRepresent[]" multiple id="stateoldRepresent" class="form-control fsc-input select2">
                                                                
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="col-xs-12">
                                                            <div class="btn-box">
                                                                <ul>
                                                                    <li><input type="button" class="btn_new_save" id="addCommissionInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="editCommission" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="max-width:650px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="width:650px;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Edit</h4>
                                                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                <form method="post" id="editCommissionForm">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body" style="width:100%;">
                                                        <input name="editcommissionid" value="" type="hidden" placeholder="" id="editcommissionid" class="form-control">
                                                        <input name="edit_ins_id" value="" type="hidden" placeholder="" id="edit_ins_id" class="form-control">

                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label>Insurance Company : <span class="star-required">&nbsp;&nbsp;</span></label></div>
                                                            <div class="col-md-8 col-xs-12" style="margin-top:5px;">
                                                                <select class="form-control valid" aria-required="true" aria-invalid="false" name="edit_commission_insurance_company" id="edit_commission_insurance_company" readonly style="pointer-events:none;appearance:none;">
                                                                    <option value="">--Select--</option>
                                                                    @foreach($InsuranceCompanies as $ins_cmp)
                                                                    <option value="{{$ins_cmp->company_name}}">{{$ins_cmp->company_name}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="form-group" style="margin-top:5px;">
                                                                <div class="col-sm-4" style="text-align:right;margin-top: 5px;"><label>Type of Billing : <span class="star-required">*</span></label></div>
                                                                <div class="col-md-8" style="margin-top:5px;">
                                                                    <select class="form-control valid" aria-required="true" aria-invalid="false" name="edit_commission_type_of_billing" id="edit_commission_type_of_billing">
                                                                        <option value="">--Select--</option>
                                                                        <option value="Agency Billing">Agency Billing</option>
                                                                        <option value="Direct Billing">Direct Billing</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="form-group" style="margin-top:5px;">
                                                                <div class="col-sm-4" style="text-align:right;margin-top: 5px;"><label>Commission Rate : <span class="star-required">*</span></label></div>
                                                                <div class="col-md-8" style="margin-top:5px;">
                                                                    <input type="text" name="edit_ins_commission_rate" id="edit_ins_commission_rate" class="form-control">
                                                                </div>
                                                            </div>-->

                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label>Note : <span class="star-required">&nbsp;&nbsp;</span></label></div>
                                                            <div class="col-md-8 col-xs-12" style="margin-top:5px;">
                                                                <textarea name="edit_commission_note" id="edit_commission_note" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label for="commission_note">state :</label></div>
                                                            <div class="col-md-8 col-xs-12" style="margin-top:5px;">
                                                                <?php
                                                                $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                                                ?>
                                                                <select name="editstateoldRepresent[]" multiple id="editstateoldRepresent" class="form-control fsc-input select2">
                                                                    @foreach($allstate as $allstlist)
                                                                    <option value="{{$allstlist->code}}">{{$allstlist->code}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-tab-button">
                                                            <div class="btn-box">
                                                                <ul>
                                                                    <li><input type="button" class="btn_new_save" id="editCommissionInfo" name="submit" value="Save" style="padding:0px !important; width: 78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>


                                <div id="addQuestion" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width: 600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Add Question</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form action="" method="post" id="addQuestionForm">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width: 100%;">
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Question : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control insquestion" id="ins_question" name="ins_question" value="" required>
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskinsquestion error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Answer :</label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control anwer" id="answer" name="answer" value="" required>
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskanwer error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="addQuestionInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div id="addTasktodo" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width: 600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Add Task to Do</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form action="" method="post" id="addtasktodoForm">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width: 100%;">
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Task to Do : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="ins_tasktodo" name="ins_tasktodo" value="" required>
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskins_tasktodo error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Note : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="ins_note" name="ins_note" value=" ">
                                                        </div>
                                                        
                                                    </div>

                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Status : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <select type="text" name="ins_status" id="ins_status" class="form-control" required>
                                                                <option value="">Select</option>
                                                                <option value="Done" class="Green">Done</option>
                                                                <option value="In Progress" class="Yellow">In Progress</option>
                                                                <option value="Waiting" class="White">Waiting</option>
                                                            </select>

                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskins_status error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Requirement :</label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="ins_Norequire" name="ins_Norequire" value="">
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="addtasktodoInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div id="addQuestionup" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width: 600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Add Follow up</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form action="" method="post" id="addQuestionFormup">
                                                {{ csrf_field() }}
                                                <div class="modal-body" style="width: 100%;">
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Date : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control datepicker opendate" id="date2" name="date" value="<?php echo date('m/d/Y'); ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;display:none;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Time : <span class="star-required">*</span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="answer" name="time" value="<?php echo date('H:i:s'); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Whom : <span class="star-required"></span></label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="whom" name="whom" value="" required>
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskwhom error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Subject : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="subject" name="subject" value="">
                                                        </div>
                                                    </div>
                                                    <!--<div class="form-group" style="margin-top:5px;"> 
                                                            <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Answer : <span class="star-required">*</span></label></div>
                                                            <div class="col-md-8" style="margin-top:5px;">
                                                                <input type="text" class="form-control"
                                                                    id="answer" name="answer"
                                                                    value="hello">
                                                            </div>
                                                        </div>-->
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Result : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="result" name="result" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-3" style="margin-top:5px;"><label>Particulars : </label></div>
                                                        <div class="col-md-8" style="margin-top:5px;">
                                                            <input type="text" class="form-control" id="particulars" name="particulars" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-xs-12">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input type="button" class="btn_new_save" id="addQuestionInfoup" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">                                                                </li>
                                                                <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel</a></li>
                                                            </ul>                                                        
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div id="addagreement" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="max-width:600px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4 modal-heading" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4 modal-heading" style="font-weight:700;">Add Agreement</h4>
                                                <span class="pull-right col-md-4 modal-heading" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>

                                            <form action="{{ route('brokeragent.addInsagreement2') }}" method="post" enctype="multipart/form-data">
                                                {{ csrf_field() }} {{ method_field('POST') }}
                                                <input type="hidden" name="ins_id_agree" value="{{$insurance->id}}">
                                                <div class="modal-body" style="width: 100%;">
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-12 col-xs-12 ">
                                                            <div class="col-md-5" style="text-align:right;margin-top:5px;"><label>Type of Agreement : <span class="star-required"></span></label>
                                                            </div>
                                                            <div class="col-md-6" style="margin-top:5px;">
                                                                <input type="text" class="form-control" id="typeofagreement" name="typeofagreement" value="" required>
                                                            </div>
                                                            <div class="col-lg-1 purchase_estimate_date-asterisktypeofagreement error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-12 col-xs-12">
                                                            <div class="col-md-5" style="text-align:right;margin-top:5px;"><label>Effective date :</label></div>
                                                            <div class="col-md-6" style="margin-top:5px;">
                                                                <input type="text" class="form-control" id="effectiondate" name="date" value="" placeholder="Effective Date (MM/DD/YYYY)" required>
                                                            </div>
                                                            <div class="col-lg-1 purchase_estimate_date-asteriskeffectiondate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group" style="margin-top:5px;">
                                                        <div class="col-md-12  col-xs-12">
                                                            <div class="col-md-5" style="text-align:right;margin-top:5px;"><label>Upload Document :</label></div>
                                                            <div class="col-md-6" style="margin-top:5px;">
                                                            <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                                                Browse for File... 
                                                                <input type="file" class="form-control image" id="type_of_agreement" name="type_of_agreement" value="" required>
                                                            </label>
                                                            </div>
                                                            <div class="col-lg-1 purchase_estimate_date-asteriskimage error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="btn-box">
                                                        <ul>
                                                            <li><input type="submit" class="btn_new_save" id="" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                                            <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane {{$active13}}" id="13">
                                    <div class="responsibility-8">
                                        <div id="responsibility">
                                            <div class="tabbable-custom nav-justified">
                                                <!-- Start Tab -->
                                                <?php
// Default active tab
$active_state = 'active'; // First tab active by default
$active_throu = '';       // Second tab inactive by default
$aria_state = 'true';
$aria_throu = 'false';

$active_state = 'active';
$active_throu = '';
$aria_state = 'true';
$aria_throu = 'false';

if (request('active') == 2) {
    $active_state = '';
    $active_throu = 'active';
    $aria_state = 'false';
    $aria_throu = 'true';
}
?>
                                                      <!-- Start Tabs -->
        <ul class="nav nav-tabs nav-tabs1 nav-justified">
            <!-- Business In State Tab -->
            <li class="<?php echo $active_state; ?>">
                <a href="#state1111" 
                   data-toggle="tab" 
                   class="tab_click new_color1" 
                   id="tab-state" 
                   aria-expanded="<?php echo $aria_state; ?>">
                    Business In State
                </a>
            </li>
            <!-- Thru Tab -->
            <li class="<?php echo $active_throu; ?>">
                <a href="#throu1111" 
                   data-toggle="tab" 
                   class="tab_click new_color1" 
                   id="tab-throu" 
                   aria-expanded="<?php echo $aria_throu; ?>">
                    Thru
                </a>
            </li>
        </ul>
                                                <div class="tab-content">
                                                        <!-- Start Agreement Tab -->
                                                        <div class="tab-pane {{ $active_state }}" id="state1111">
                                                            <?php
                                                                $selectedStates = DB::table('business_state')->where('insurancecompanyid', $insurance->id)->get();

                                                                // Group selected states by countrycode
                                                                $usaStatesChecked = $selectedStates->where('countrycode', 'USA')->pluck('statecode')->toArray();
                                                                $indStatesChecked = $selectedStates->where('countrycode', 'IND')->pluck('statecode')->toArray();

                                                                $usa_states = DB::table('statemaster')->where('countrycode', 'USA')->get();
                                                                $ind_states = DB::table('statemaster')->where('countrycode', 'IND')->get();
                                                                ?>
                                                            
                                                            <form method="POST" action="{{ route('add.addagentbusinessstate') }}">
                                                            <input type="hidden" value="{{$insurance->id}}" name="insurancecompanyid">
                                                                @csrf
                                                                <!-- USA Section -->
                                                                <div class="panel panel-default">
                                                                    <div class="panel-heading" role="tab" id="headingUSA">
                                                                        <h4 class="panel-title">
                                                                            <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseUSA" aria-expanded="true" aria-controls="collapseUSA">
                                                                                USA
                                                                            </a>
                                                                        </h4>
                                                                    </div>
                                                                    <div id="collapseUSA" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingUSA">
                                                                        <div class="panel-body">
                                                                            <div class="form-group d-flex" style="padding:20px 45px; flex-wrap: wrap;">
                                                                                @foreach($usa_states as $state)
                                                                                <div>
                                                                                    <input 
                                                                                        type="checkbox" 
                                                                                        id="usa_state_{{ $state->code }}" 
                                                                                        value="{{ $state->code }}" 
                                                                                        name="usa_states[]"
                                                                                        @if(in_array($state->code, $usaStatesChecked)) checked @endif
                                                                                        >
                                                                                    <label style="margin:10px;" for="usa_state_{{ $state->code }}">{{ $state->code }}</label>
                                                                                </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <!-- India Section -->
                                                                <div class="panel panel-default">
                                                                    <div class="panel-heading" role="tab" id="headingIndia">
                                                                        <h4 class="panel-title">
                                                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseIndia" aria-expanded="false" aria-controls="collapseIndia">
                                                                                IND
                                                                            </a>
                                                                        </h4>
                                                                    </div>
                                                                    <div id="collapseIndia" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingIndia">
                                                                        <div class="panel-body">
                                                                            <div class="form-group d-flex" style="flex-wrap: wrap; padding:20px 45px;">
                                                                                @foreach($ind_states as $state)
                                                                                <div>
                                                                                    <input 
                                                                                        type="checkbox" 
                                                                                        id="ind_state_{{ $state->code }}" 
                                                                                        value="{{ $state->code }}" 
                                                                                        name="ind_states[]"
                                                                                        @if(in_array($state->code, $indStatesChecked)) checked @endif
                                                                                    >
                                                                                    <label style="margin:10px;" for="ind_state_{{ $state->code }}">{{ $state->code }}</label>
                                                                                </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="btn-box">
                                                                    <ul>
                                                                        <li><input type="submit" class="btn_new_save" id="" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                                                        <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel</a></li>
                                                                    </ul>
                                                            </div>
                                                            </form>



                                                        </div>
                                                        

                                                    <!-- End Agreement Tab -->
                                                    <!-- Start Licence Tab -->
                                                    <div class="tab-pane {{ $active_throu }}" id="throu1111">
                                                    
                                                                                                    <div id="addCommissionTable" style="margin-top:7px;">
                                                                <div class="add-btns">
                                                                    <a class="btn btn-primary note contact-table  add-button" data-toggle="modal" data-target="#addCommission232">Add Represent</a>
                                                                    <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                                </div>
                                                                <div class="table-responsive">
                                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="CommissionDataTablebusibess">
                                                                        <thead class="table-thead">
                                                                            <tr>
                                                                                <th style="text-align: center;">No</th>
                                                                                <th style="text-align: center;">DMI ID</th>
                                                                                <th style="">Insurance Company</th>
                                                                                <th style="">State</th>
                                                                                <!-- <th style="text-align: center;width:10%">Product</th> -->
                                                                                <th style="text-align: center;" class="noExport">Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        <?php
                                                                    
                                                                        $index = 1;
                                                                                    $insCommissionDatacompany=DB::table('ins_commission_info')->where('commission_insurance_company', $insurance->id)->get();
                                                                        ?>
                                                                        
                                                                        @foreach ($insCommissionDatacompany as $commiss)
                                                                    
                                                                                    <?php 
                                                                                $companyinforee= DB::table('insurancecompany')->where('id', $commiss->ins_id)->first();
                                                                                    ?>
                                                                            <tr>
                                                                                <td style="text-align: center; width:50px;">{{$index}}</td>
                                                                                
                                                                                <td style="text-align: center;  width:50px;">@if(isset($companyinforee->insuranceid)){{$companyinforee->insuranceid}}@endif</td>
                                                                                
                                                                                <td style="text-align: center">@if(isset($companyinforee->company_name)){{$companyinforee->company_name}}@endif</td>
                                                                            
                                                                                <td style="text-align: center">  @if(isset($commiss->statename))
                                                                                 <?php
                                                                                        $allste = explode(',', $commiss->statename);
                                                                                        if(count($allste) > 1)
                                                                                        {   
                                                                                    ?>
                                                                                    <a 
                                                                                        class="btn-action" 
                                                                                        data-toggle="popover" 
                                                                                        title="State" 
                                                                                        data-placement="top" 
                                                                                        data-content="{{ count($allste) > 1 ? $commiss->statename : $allste[0] }}">
                                                                                        <i class="fa fa-eye" style=" color: #337ab7;"></i>
                                                                                    </a>
                                                                                    <?php }else{
                                                                                        echo $commiss->statename;
                                                                                    } ?>
                                                                                @endif</td>
                                                                                <!-- <td style="text-align: center"><a class="btn-action btn-view-eye" style="background:transparent" href="javascript:void(0)" onclick="getCommissions({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-eye"></i></a> </td> -->
                                                                                <td style="text-align:center;">
                                                                                     <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getCommissionedit({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-edit" style="font-size: 16px; color: #337ab7;"></i></a>
                                                                                    <a class="btn-action btn-delete" style="background:transparent" 
                                                                                        onclick="confirmDelete({{ $commiss->id }})" href="#">
                                                                                            <i class="fa fa-trash" style="font-size: 16px; color: red;"></i>
                                                                                        </a>

                                                                                        <form action="{{ route('updateagentInsCommission', $commiss->id) }}" method="POST" 
                                                                                            style="display:none" id="update_agent_commission_id_{{ $commiss->id }}">
                                                                                            @csrf
                                                                                            <input type="hidden" name="insuranceid" value="{{ $commiss->id }}">
                                                                                            <input type="hidden" value="{{$insurance->id}}" id="comide" name="insuranceid121111">
                                                                                        </form>
                                                                                        <script>
                                                                                            function confirmDelete(id) {
                                                                                                if (confirm('Are you sure you want to delete this record?')) {
                                                                                                    document.getElementById('update_agent_commission_id_' + id).submit();
                                                                                                }
                                                                                            }
                                                                                        </script>
                                                                                </td>
                                                                            </tr>
                                                                            <?php $index++; ?>
                                                                    
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                        </div>
                                                    
                                                    </div>
                                                    <!-- End Licence Tab -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="addCommission232" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="max-width: 700px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="max-width:700px;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Add Represent</h4>
                                                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                <form action="" method="post" id="addCommissionFormwholeseler">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body " style="width: 100%;">
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="commission_insurance_company">Insurance Company : </label>
                                                            </div>                                                           
                                                              <?php 
                                                                $Insurancewhores = DB::table('insurancecompany')->where('type','=','Insurance Company Wholesaler')->orderBy('company_name','ASC')->get();                  
                                                               $usedInsurancewhole = array();
                                                                
                                                                                         
                                                                foreach($insCommissionDatacompany as $insCommissionDat)
                                                                {
                                                                    array_push($usedInsurancewhole,$insCommissionDat->ins_id);
                                                                }
                                                              ?>
                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                                <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="commission_insurance_companywhole">
                                                                    <option value="">--Select--</option>
                                                                    @foreach($Insurancewhores as $ins_cmp)
                                                                    @if(!in_array($ins_cmp->id,$usedInsurancewhole))
                                                                    <option value="{{$ins_cmp->id}}">{{$ins_cmp->company_name}}</option>
                                                                    @endif
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="col-md-1 col-xs-2 ">
                                                                <a class="" href="https://domyinsurance.com/live/broker-agent/agentcompany/create" title="Work Status - Share Ledger">
                                                                    <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>
                                                                </a>
                                                            </div>
                                                            <div class="col-xs-1 purchase_estimate_date-asteriskcommission_insurance_company error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                        </div>
                                                        <!-- <div class="form-group" style="margin-top:5px;">
                                                                <div class="col-sm-4" style="text-align:right;margin-top: 5px;"><label for="commission_type_of_billing">Type of Billing : <span class="star-required">*</span></label></div>
                                                                <div class="col-md-8" style="margin-top:5px;">
                                                                    <select class="form-control valid" aria-required="true" aria-invalid="false" name="commission_type_of_billing" id="commission_type_of_billing">
                                                                        <option value="">--Select--</option>
                                                                        <option value="Agency Billing">Agency Billing</option>
                                                                        <option value="Direct Billing">Direct Billing</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="form-group" style="margin-top:5px;">
                                                                <div class="col-sm-4" style="text-align:right;margin-top: 5px;"><label for="ins_commission_rate">Commission Rate : <span class="star-required">*</span></label></div>
                                                                <div class="col-md-8" style="margin-top:5px;">
                                                                    <input type="text" name="ins_commission_rate" id="ins_commission_rate" class="form-control" >
                                                                </div>
                                                        </div>-->
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="commission_note">Note : <span class="star-required">&nbsp;&nbsp;</span></label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <textarea name="commission_note" id="commission_notewhole" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label for="commission_note">state :</label></div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <?php
                                                                $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                                                     $selectstate = DB::table('business_state')->where('countrycode', 'USA')->where('insurancecompanyid',$insurance->id)->get();
                                                                     $selectstateall = array();
                                                                    foreach($selectstate as $selectst)
                                                                    {
                                                                        array_push($selectstateall,$selectst->statecode);
                                                                    }
                                                                ?>
                                                                <select name="stateoldRepresent[]" multiple id="stateoldRepresentwhole" class="form-control fsc-input select2">
                                                                    @foreach($allstate as $allstlist)
                                                                        @if(in_array($allstlist->code,$selectstateall))
                                                                        <option value="{{$allstlist->code}}">{{$allstlist->code}}</option>
                                                                        @endif
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="col-xs-12">
                                                            <div class="btn-box">
                                                                <ul>
                                                                    <li><input type="button" class="btn_new_save" id="addCommissionInfowholeseler" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="editCommission22121" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="max-width:650px;">
                                            <div class="modal-content note" style="width:650px;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Edit</h4>
                                                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                    <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                <form method="post" id="editCommissionForm1231" action="{{ route('edit.editagentCommissionInfoinc') }}">
                                                <input type="hidden" value="" id="bisineidget" name="businessidupdate">
                                                <input type="hidden" value="{{$insurance->id}}" id="comide" name="insuranceid121111">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body" style="width: 100%;">
                                                        
                                                        <!-- Insurance Company Dropdown -->
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="edit_commission_insurance_company">Insurance Company:</label>
                                                            </div>
                                                            
                                                            <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                            <select class="form-control valid " name="commission_insurance_company" id="edit_commission_insurance_company123">
                                                                <option value="">--Select--</option>
                                                                @foreach($Insurancewhores as $ins_cmp)
                                                                        <option value="{{ $ins_cmp->id }}">{{ $ins_cmp->company_name }}</option>      
                                                                @endforeach
                                                            </select>

                                                            </div>
                                                        </div>

                                                        <!-- Commission Note -->
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="edit_commission_note">Note:</label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <textarea name="commission_notebusibe" id="edit_commission_note" class="form-control"></textarea>
                                                            </div>
                                                        </div>

                                                        <!-- State Dropdown -->
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="editstateoldRepresent">State:</label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <select name="stateoldRepresentbusiness[]" multiple id="editstateoldRepresent" class="form-control fsc-input select2">
                                                                @foreach($allstate as $allstlist)
                                                                            @if(in_array($allstlist->code,$selectstateall))
                                                                            <option value="{{$allstlist->code}}">{{$allstlist->code}}</option>
                                                                            @endif
                                                                        @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                            <div class="col-xs-12">
                                                                <div class="btn-box">
                                                                    <ul>
                                                                        <li><input type="submit" class="btn_new_save" id="addCommissionInfowholeseler122" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                                        <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                <div class="tab-pane {{$active14}}" id="14">
                                    <h1>2</h1>
                                </div>

                                <!--<div class="tab-pane {{$active13}}" id="13">-->
                                <!--            <ul class="nav nav-tabs tabs ui-tabs-nav ui-helper-reset ui-helper-clearfix ui-widget-header ui-corner-all" id="navClick" role="tablist">-->
                                <!--                <li class="nav-item navActive ui-state-default ui-corner-top active" data-id="Exclusive" style="display: none block ;" role="tab" tabindex="-1" aria-controls="Exclusive1" aria-labelledby="ui-id-Exclusive" aria-selected="false" aria-expanded="false">-->
                                <!--                    <a href="#Exclusive1" data-id="2" class="nav-link ui-tabs-anchor" data-toggle="tab" role="presentation" tabindex="-1" id="ui-id-Exclusive" aria-expanded="true">Exclusive</a>-->
                                <!--                </li>-->
                                <!--                <li class="nav-item navActive ui-state-default ui-corner-top" data-id="Personal" style="display: none block ;" role="tab" tabindex="-1" aria-controls="General1" aria-labelledby="ui-id-General" aria-selected="false" aria-expanded="false">-->
                                <!--                    <a href="#General1" data-id="1" class="nav-link ui-tabs-anchor" data-toggle="tab" role="presentation" tabindex="-1" id="ui-id-General" aria-expanded="true">General</a>-->
                                <!--                </li>-->
                                <!--            </ul>-->
                                <!--            <div class="tab-content">-->
                                <!--                <div class="tab-pane fade ui-tabs-panel ui-widget-content ui-corner-bottom in active" id="Exclusive1" aria-labelledby="ui-id-Exclusive" role="tabpanel" aria-hidden="false">-->
                                <!--                    <h3>Exclusive</h3>-->
                                <!--                </div>-->
                                <!--                <div class="tab-pane fade ui-tabs-panel ui-widget-content ui-corner-bottom" id="General1" aria-labelledby="ui-id-General" role="tabpanel" aria-hidden="false">-->
                                <!--                    <h3>General</h3>-->
                                <!--                </div>-->
                                <!--            </div>-->
                                <!--</div>-->


                                <div class="tab-pane {{$active4}}" id="4">


                                    <div class="responsibility-4">
                                        <div id="responsibility">
                                            <div class="tabbable-custom nav-justified">
                                                <!-- Start Tab -->
                                                <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                    <li class="active"> <a href="#license" data-toggle="tab" class="tab_click" aria-expanded="true"> License </a>
                                                    </li>
                                                    <li> <a href="#rating" data-toggle="tab" class="tab_click" aria-expanded="true"> Rating </a> </li>

                                                </ul>
                                                <!-- End Tab -->
                                                <div class="tab-content">
                                                    <!-- Start Company Info Tab -->
                                                    <div class="tab-pane active" id="license">

                                                        <div class="col-md-6 col-sm-6 col-xs-6 text-right">
                                                            <div class="clear"></div>
                                                            <table class="table table-hover table-bordered dataTable no-footer text-left">
                                                                <thead class="table-thead">
                                                                    <tr>
                                                                        <th width="4%">No.</th>
                                                                        <th width="13%">License Name</th>
                                                                        <th width="36%">State Name</th>
                                                                        <th width="17%">Expire Date</th>
                                                                        <th width="15%" class="noExport">Action
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>


                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane" id="rating">
                                                        <div class="tabbable-custom nav-justified">
                                                            <!-- Start Tab -->

                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>


                                    </div>
                                </div>

                                <div class="tab-pane {{$active6}}" id="6">


                                    <div class="form-tab">
                                        <label class="col-md-3">User Name :</label>
                                        <div class="col-md-4">
                                            <input id="uname" class="form-control" placeholder="User Name" value="{{ $insurance->email }}" readonly="" name="uname" type="text">
                                        </div>
                                    </div>
                                    <div class="form-tab">
                                        <label class="col-md-3">Password :</label>
                                        <div class="col-md-4">
                                            <input placeholder="Password" class="form-control" id="password" name="password" value="{{ $insurance->npassword }}" readonly="" type="password">
                                            <span toggle="#password-field" class="fa fa-fw fa-eye field_icon toggle-password" style="float: right; cursor: pointer; font-size: 15px; margin-top: -27px; margin-right: 10px;"></span>
                                        </div>
                                    </div>
                                    <div class="form-tab">
                                        <label class="col-md-3">Reset Days : </label>
                                        <div class="col-md-1">
                                            <select name="reset" id="resetdays" class="form-control" readonly="" disabled onchange="addday(this)">
                                                <!--<option value="120">120</option>-->
                                                <option value="">Sel</option>
                                                <option value="30" @if ($insurance->reset == '30') selected @endif>30</option>
                                                <option value="45" @if ($insurance->reset == '45') selected @endif>45</option>
                                                <option value="60" @if ($insurance->reset == '60') selected @endif>60</option>
                                                <option value="120" @if ($insurance->reset == '120') selected @endif>120</option>
                                            </select>
                                        </div>
                                        <label class="col-md-1">Reset Date : </label>
                                        <div class="col-md-2">
                                            <input type="text" name="reset_date" id="reset_date" value="{{ $insurance->resetdate }}" class="form-control reset_date" readonly="">
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane {{$active7}}" id="7">
                                    <div class="responsibility-8">
                                        <div id="responsibility">
                                            <h1>History</h1>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane {{$active8}}" id="8">
                                    <div class="responsibility-8">
                                        <div id="responsibility">
                                            <div class="tabbable-custom nav-justified"style="margin-top: 10px;">
                                                <!-- Start Tab -->
                                                <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                    <?php
                                                    $sub_active1 = 'active';
                                                    $sub_active2 = '';

                                                    if (isset(request('active'))) {

                                                        if (request('active') == 1) {
                                                            $sub_active1 = 'active';
                                                            $sub_active2 = '';
                                                        } else {
                                                            $sub_active2 = 'active';
                                                            $sub_active1 = '';
                                                        }
                                                    }
                                                    ?>
                                                    <li class="{{$sub_active1}}"> <a href="#conversation" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Conversation
                                                        </a> </li>
                                                    <li class="{{$sub_active2}}"> <a href="#note" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Note </a> </li>
                                                    <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->
                                                    <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>-->
                                                </ul>
                                                <!-- End Tab -->
                                                <div class="tab-content">
                                                    <!-- Start Company Info Tab -->
                                                    <div class="tab-pane {{$sub_active1}}" id="conversation">
                                                        <!-- style="min-width:30px !important;float: right;" -->

                                                        <div class="col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
                                                            <div class="add-btns">
                                                                <a class="btn btn-primary  add-button" href="javascript:void(0)" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add
                                                                    Conversation</a>
                                                            </div>
                                                            <div class="table-responsive">
                                                                <table class="table table-hover table-bordered dataTable no-footer" id="QuestionDataTable1">
                                                                    <thead class="table-thead">
                                                                        <tr>
                                                                            <th width="4%">No.</th>
                                                                            <th width="10%">Date - Day - Time</th>
                                                                            <th style="width: 10%;">Subject</th>
                                                                            <th width="17%">Details</th>
                                                                            <th width="5%" class="noExport">Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @if(count($conversations))
                                                                        @foreach ($conversations as $key => $conv)
                                                                        <tr>
                                                                            <td style="text-align:center;width:4%">
                                                                                {{ ++$key }}
                                                                            </td>
                                                                            <td>
                                                                                {{ date('m/d/Y',strtotime($conv->creattiondate)) }}--
                                                                                {{ $conv->day }} -
                                                                                {{ $conv->time }}
                                                                            <td>
                                                                                {{ $conv->condescription }}
                                                                            </td>
                                                                            <td>
                                                                                {{ $conv->connotes }}
                                                                            </td>
                                                                            <td class="action" style="text-align:center;vertical-align:middle;width:8%">
                                                                                <span>
                                                                                    <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-edit" style="color:#0f4cc5;margin: 0;"></i></a>

                                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_id_{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                    <form action="{{ route('deletecoversationsheet_ico1', $conv->id) }}" method="post" style="display:none" id="delete_id_{{ $conv->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="insurancecompanyid"> </form>
                                                                                </span>
                                                                            </td>
                                                                        </tr>
                                                                        @endforeach
                                                                        @endif
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane {{$sub_active2}}" id="note">
                                                        <div class="tabbable-custom nav-justified">
                                                            <div class="tab-content">
                                                                <!-- Start Company Info Tab -->
                                                                <div class="tab-pane active" id="temp_note">
                                                                    <div class="add-btns">
                                                                        <a class="btn btn-primary  add-button" href="javascript:void(0)" style="min-width:30px !important;float: right;padding: 0px 5px;" data-toggle="modal" data-target="#myModalnotes">Add Note</a>
                                                                    </div>

                                                                    <div class="col-md-12 col-sm-12 col-xs-12" style="padding-left: 0;padding-right: 0;">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="QuestionDataTable2">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th width="4%">No.</th>
                                                                                        <th width="10%">Date - Day
                                                                                            - Time</th>
                                                                                        <th style="width: 14%;">Types
                                                                                            of Notes</th>
                                                                                        <th width="17%">Notes</th>
                                                                                        <th width="5%" class="noExport">Action
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @if(count($notes))
                                                                                    @foreach ($notes as $key => $note)
                                                                                    <tr>
                                                                                        <td style="text-align:center;width:4%">
                                                                                            {{ ++$key }}
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ date('m/d/Y',strtotime($note->creattiondate)) }}--
                                                                                            - {{ $note->noteday }}
                                                                                            -
                                                                                            {{ $note->notetime }}
                                                                                        <td>
                                                                                            {{ $note->notesrelatedcat }}
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ $note->notes }}
                                                                                        </td>
                                                                                        <td class="action" style="text-align:center;vertical-align:middle;width:9%">
                                                                                            <span>
                                                                                                <a class="btn-action btn-view-edit" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{ $note->id }})" data-id="{{ $note->id }}" style="background:transparent"><i class="fa fa-edit"></i></a>
                                                                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                                {event.preventDefault(); document.getElementById('delete-id-{{ $note->id }}').submit(); } else{event.preventDefault(); }" href="{{ route('agentdeletenotesheetss', $note->id) }}" style="background:transparent"><i class="fa fa-trash"></i></a>
                                                                                                <form action="{{ route('agentdeletenotesheetss', $note->id) }}" method="post" style="display:none" id="delete-id-{{ $note->id }}">
                                                                                                    {{ csrf_field() }}
                                                                                                    {{ method_field('POST') }}
                                                                                                    <input type="hidden" name="noteinsurancecompanyid" value="{{$insurance->id}}"/>
                                                                                                </form>
                                                                                            </span>
                                                                                        </td>
                                                                                    </tr>
                                                                                    @endforeach
                                                                                    @endif
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="tab-pane" id="per_note">

                                                                    <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                                        <div class="Branch" style="text-align:left; padding-left:15px;">
                                                                            <h1 class="text-center">Permenant Note
                                                                                <a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;padding: 0px 5px;" data-toggle="modal" data-target="#myModalnotes">Add
                                                                                    Note</a>
                                                                            </h1>
                                                                        </div>
                                                                        <div class="clear"></div>
                                                                        <table class="table table-hover table-bordered dataTable no-footer text-left">
                                                                            <thead class="table-thead">
                                                                                <tr>
                                                                                    <th width="4%">No.</th>
                                                                                    <th width="13%">Date - Day
                                                                                        - Time</th>
                                                                                    <th style="width: 14%;">Types
                                                                                        of Notes</th>
                                                                                    <th width="17%">Notes</th>
                                                                                    <th width="15%" class="noExport">Action
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($notes->where('notesrelatedcat', 'Permenant Note') as $keyNote => $note)
                                                                                <tr>
                                                                                    <td>
                                                                                        {{ ++$keyNote }}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{ date('m/d/Y',strtotime($note->creattiondate)) }}
                                                                                        - {{ $note->noteday }}
                                                                                        -
                                                                                        {{ $note->notetime }}
                                                                                    <td>
                                                                                        {{ $note->notesrelatedcat }}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{ $note->notes }}
                                                                                    </td>
                                                                                    <td class="action" style="text-align:center;vertical-align:middle;">
                                                                                        <span>
                                                                                            <a class="btn-action btn-view-edit" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{ $note->id }})" data-id="{{ $note->id }}"><i class="fa fa-edit"></i></a>
                                                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                                {event.preventDefault(); document.getElementById('delete-id-{{ $note->id }}').submit(); } else{event.preventDefault(); }" href="{{ route('agentdeletenotesheetss', $note->id) }}"><i class="fa fa-trash"></i></a>
                                                                                            <form action="{{ route('agentdeletenotesheetss', $note->id) }}" method="post" style="display:none" id="delete-id-{{ $note->id }}">
                                                                                                {{ csrf_field() }}
                                                                                                {{ method_field('POST') }}
                                                                                                <input type="hidden" name="noteinsurancecompanyid" value="{{$insurance->id}}"/>
                                                                                            </form>
                                                                                        </span>
                                                                                    </td>
                                                                                </tr>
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
                                    </div>

                                </div>

                                <div class="tab-pane {{$active9}}" id="9">
                                    <ul class="nav nav-tabs nav-tabs1 nav-justified "style="margin-top: 10px;">
                                        <?php
                                       $sub_active19 = '';
                                        $sub_active20 = '';
                                        $sub_active21 = '';
                                        $sub_active22 = '';
                                        $sub_active23 = '';

                                        switch (request('question', 1)) {
                                            case '1':
                                            case 1:
                                                $sub_active19 = 'active';
                                                break;
                                            case '2':
                                            case 2:
                                                $sub_active21 = 'active';
                                                break;
                                            case '3':
                                            case 3:
                                                $sub_active22 = 'active';
                                                break;
                                            case '4':
                                            case 4:
                                                $sub_active23 = 'active';
                                                break;
                                            default:
                                                $sub_active19 = 'active';
                                                break;
                                        }
                                        ?>


                                        <li class="{{$sub_active19}}" id="questionclass">
                                            <a href="#questiontab" id="question1tab" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Question </a>
                                        </li>
                                        <li class="{{$sub_active21}}" id="followupclass"> <a href="#followup" id="question2tab" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Follow up </a> </li>
                                        <li class="{{$sub_active22}} stateclass"> <a href="#applicationstatus" id="question3tab" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Status
                                            </a> </li>
                                        <li class="{{$sub_active23}} tasktodoclass">
                                            <a href="#tasktodotab" id="tasktodo1tab" data-toggle="tab" class="tab_click new_color1" aria-expanded="true"> Task to Do </a>
                                        </li>
                                    </ul>
                                    <input type="hidden" name="tabtoredirect" value="9">

                                    <div class="tab-content">
                                        <div class="tab-pane {{$sub_active22}}" id="applicationstatus" style=" margin-top: 10px;">
                                            <div class="form-tab ">
                                                <label class="col-md-4">Application through :</label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-4 col-xs-6">
                                                            <select class="form-control valid" aria-required="true" name="application_through" id="application_through" aria-invalid="false" @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                                <option value="">--Select--</option>
                                                                <option value="Email Submission" @if($insurance->application_through == 'Email Submission') selected @endif>Email Submission</option>
                                                                <option value="Online Submission" @if($insurance->application_through == 'Online Submission') selected @endif>Online Submission</option>
                                                                <option value="Paper Submission" @if($insurance->application_through == 'Paper Submission') selected @endif>Paper Submission</option>
                                                                <option value="Other" @if($insurance->application_through == 'Other') selected @endif>Other</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 col-xs-6">
                                                            <input type="text" class="form-control" value="{{$insurance->application_link}}" name="application_through_link" id="application_through_link" style="display:@if($insurance->application_through == 'Paper Submission') none @else block @endif ;@if($insurance->itype == 'Accepted') pointer-events:none @endif">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-tab other_submission {{ $errors->has('other_submission') ? ' has-error' : '' }}" style="display:@if($insurance->application_through == 'Other') block @else none @endif;  @if($insurance->itype == 'Accepted') pointer-events:none @endif">
                                                <label class="col-md-4">Other Details :
                                                    <!--<span class="star-required">*</span>-->
                                                </label>
                                                <div class="col-md-7" @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                    <textarea class="form-control" rows="1" name="other_submission" placeholder="Other Submission Details">{{ $insurance->other_submission }}</textarea>
                                                    @if ($errors->has('other_submission'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('other_submission') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="form-tab paper_submission {{ $errors->has('paper_submission_address') ? ' has-error' : '' }}" style="display:@if($insurance->application_through == 'Paper Submission' || $insurance->application_through == 'Other Submission') block @else none @endif;  @if($insurance->itype == 'Accepted') pointer-events:none @endif">
                                                <label class="col-md-4">Address :
                                                    <!--<span class="star-required">*</span>-->
                                                </label>
                                                <div class="col-md-7" @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                    <textarea class="form-control" rows="1" name="paper_submission_address" placeholder="Address">{{ $insurance->paper_submission_address }}</textarea>
                                                    @if ($errors->has('paper_submission_address'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('paper_submission_address') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>


                                            <div class="form-tab paper_submission {{ $errors->has('paper_submission_city') ? ' has-error' : '' }}{{ $errors->has('paper_submission_state') ? ' has-error' : '' }}{{ $errors->has('paper_submission_zip') ? ' has-error' : '' }}" style="display:@if($insurance->application_through == 'Paper Submission' || $insurance->application_through == 'Other Submission') block @else none @endif; @if($insurance->itype == 'Accepted') pointer-events:none @endif">
                                                <label class="col-md-4">City / State / Zip :
                                                    <!--<span class="star-required">*</span>-->
                                                </label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-4 {{ $errors->has('paper_submission_city') ? ' has-error' : '' }}">
                                                            <input type="text" name="paper_submission_city" id="paper_submission_city" value="{{ $insurance->paper_submission_city }}" class="form-control" placeholder="City">
                                                            @if ($errors->has('paper_submission_city'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('paper_submission_city') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-4">
                                                            <select id="paper_submission_state" name="paper_submission_state" class="form-control bfh-states" data-country="countries_states1" data-state="{{ $insurance->paper_submission_state }}" placeholder="State">

                                                            </select>
                                                            @if ($errors->has('paper_submission_state'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('paper_submission_state') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-4 {{ $errors->has('paper_submission_zip') ? ' has-error' : '' }}">
                                                            <input type="text" id="paper_submission_zip" name='paper_submission_zip' value="{{ $insurance->paper_submission_zip }}" onkeypress="return isNumberKey(event)" maxlength="6" class="form-control" placeholder="Zip">
                                                            @if ($errors->has('paper_submission_zip'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('paper_submission_zip') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-tab " @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                <label class="col-md-4">Application Upload:</label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-12  col-xs-12">
                                                            <label for="application_document" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                                                Browse for File... <input type="file" onchange="pressedfed_file()" class="form-control" id="application_document" name="application_document" placeholder="" style="visibility:hidden;position: absolute; top:0px;">
                                                            </label>
                                                            <span id="photo_file1"></span>
                                                            @if($insurance->application_document)
                                                            <?php
                                                            $doc = explode(".", $insurance->application_document);
                                                            $ext = $doc[1];
                                                            ?>
                                                            <a target="_blank" href="{{ s3_public_url('application_document/' . $insurance->application_document) }}">{{$insurance->application_document}}</a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-tab " @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                <label class="col-md-4">Requirement :</label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-4 col-xs-4">
                                                            <select class="form-control valid" name="application_requirement" id="application_requirement" aria-required="true" aria-invalid="false">
                                                                <option value="">--Select--</option>
                                                                @foreach($insApplicationRequirements as $req)
                                                                @if(!in_array($req->requirement,$used_requirements))
                                                                <option value="{{$req->requirement}}">{{$req->requirement}}</option>
                                                                @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 col-xs-4 addd-btn">
                                                            <button class="btn btn-success addbtn" type="button" onclick="AddRequirement();" style="width: 100%;font-size: 12px ;padding: 7px !IMPORTANT; @if($insurance->itype == 'Accepted') pointer-events:none @endif"> Add Requirement </button>
                                                        </div>
                                                        <div class="col-md-2 col-xs-2 plus-btn" style="padding: 0; width: 50px">
                                                            <button class="btn btn-success addbtn" type="button" data-toggle="modal" data-target="#AddRequirement" style="width: 100%;font-size: 22px !important;padding: 0px !IMPORTANT; @if($insurance->itype == 'Accepted') pointer-events:none @endif"> + </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            @if(count($ins_app_requirements))
                                            <div id="addRequirementsTable" style="margin:20px 85px">
                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="RequirementDatatable">
                                                    <thead class="table-thead">
                                                        <tr>
                                                            <th style="text-align: center;width: 4%;">No</th>
                                                            <th style="text-align: center;">Requirement</th>
                                                            <th style="text-align: center;width: 18%;">Is Done</th>
                                                            <th style="text-align: center;width: 8%;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 1; ?>
                                                        @foreach ($ins_app_requirements as $app_req)
                                                        <tr>
                                                            <td style="text-align: center">{{ $i }}</td>
                                                            <td>{{$app_req->requirement}}</td>
                                                            <td style="text-align:center;"><input type="checkbox" value="1" name="application_req[{{$app_req->id}}]" @if($app_req->is_done) checked @endif></td>
                                                            <td style="text-align:center;">
                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault(); document.getElementById('delete_req_id_{{$app_req->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                <form action="{{ route('deleteInsAppRequirementInfo', $app_req->id) }}" method="post" style="display:none" id="delete_req_id_{{ $app_req->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"></form>
                                                                <form action="{{ route('deleteInsAppRequirementInfo', $app_req->id) }}" method="post" style="display:none" id="delete_req_id_{{ $app_req->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"></form>
                                                            </td>
                                                        </tr>
                                                        <?php $i++; ?>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            @endif
                                            <div class="clearfix"></div>

                                            <div id="AddRequirement" class="modal fade" role="dialog">
                                                <div class="modal-dialog" style="max-width:650px;">

                                                    <!-- Modal content-->
                                                    <div class="modal-content note">
                                                        <div class="modal-header icon-header">
                                                            <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>
                                                            <h4 class="modal-title col-md-4" style="font-weight:700;">Add Requirement</h4>
                                                            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>
                                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                        </div>
                                                        <form action="" method="post" id="ajax4">
                                                            {{ csrf_field() }}
                                                            <div class="modal-body" style="width: 100%;">
                                                                <div class="form-group">
                                                                    <div class="col-md-4" style="text-align:right"><label>Requirement : <span class="star-required">*</span></label></div>
                                                                    <div class="col-lg-7 col-md-8">
                                                                        <input id="requirement" class="form-control" placeholder="Requirement" name="requirement" type="text">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <div class="col-xs-12">
                                                                    <div class="btn-box">
                                                                        <ul>
                                                                            <li><input type="button" class="btn_new_save" id="addRequirementInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                                                            <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-tab " @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                <label class="col-md-4">Application Completed Date / By :</label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-4 col-xs-6">
                                                            <input type="text" class="form-control datepicker" @if($insurance->application_completed_date) value="{{date('m/d/Y',strtotime($insurance->application_completed_date))}}" @endif name="application_completed_date" id="application_completed_date">
                                                        </div>
                                                        
                                                        <div class="col-md-4 col-xs-6">
                                                            <input type="text" class="form-control" value="Admin" name="application_completed_by" id="application_completed_by" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-tab " @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                <label class="col-md-4">Application Submitted Date / By :</label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-4 col-xs-6">
                                                            <input type="text" class="form-control datepicker" @if($insurance->application_submitted_date) value="{{date('m/d/Y',strtotime($insurance->application_submitted_date))}}" @endif name="application_submitted_date" id="application_submitted_date">
                                                        </div>
                                                        
                                                        <div class="col-md-4 col-xs-6">
                                                            <input type="text" class="form-control" value="Admin" name="application_submitted_by" id="application_submitted_by" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-tab ">
                                                <label class="col-md-4">Note :</label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control" name="application_status_note" id="application_status_note" value="{{$insurance->application_note}}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-tab ">
                                                <label class="col-md-4">Application Status :</label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-8  col-xs-8">
                                                            <select name="itypes" id="application_status" class="form-control fsc-input @if($insurance->itype == 'database') White @elseif($insurance->itype == 'To Apply') Aqua @elseif($insurance->itype == 'Application under process') Orange @elseif($insurance->itype == 'Submitted') LYellow @elseif($insurance->itype == 'Waiting for Reply') LOrange @elseif($insurance->itype == 'Hold By DMI') Cream @elseif($insurance->itype == 'Hold by Ins Co') Yellow @elseif($insurance->itype == 'Accepted') Green @else Red @endif">
                                                                <option value="database" class="White" @if ($insurance->itype == 'database') selected @endif>Database</option>
                                                                <option value="To Apply" class="Aqua" @if ($insurance->itype == 'To Apply') selected @endif>To Apply</option>
                                                                <option value="Application under process" class="Orange" @if ($insurance->itype == 'Application under process') selected @endif>Application under process</option>
                                                                <option value="Submitted" class="LYellow" @if ($insurance->itype == 'Submitted') selected @endif>Submitted</option>
                                                                <option value="Waiting for Reply" class="LOrange" @if ($insurance->itype == 'Waiting for Reply') selected @endif>Waiting for Reply</option>
                                                                <option value="Hold By DMI" class="Cream" @if ($insurance->itype == 'Hold By DMI') selected @endif>Hold By DMI</option>
                                                                <option value="Hold by Ins Co" class="Yellow" @if ($insurance->itype == 'Hold by Ins Co') selected @endif>Hold by Ins Co</option>
                                                                <option value="Accepted" class="Green" @if ($insurance->itype == 'Accepted') selected @endif>Appointed</option>
                                                                <option value="Denied" class="Red" @if ($insurance->itype == 'Denied') selected @endif>Denied</option>
                                                                <option value=" Only Through Wholesaler" class="Through" @if ($insurance->itype == 'Only Through Wholesaler') selected @endif>Only Through Wholesaler</option>

                                                            </select>
                                                        </div>

                                                        <div class="col-md-3  col-xs-4 pull-right-add statushistory">
                                                            <a class="btn btn-primary note contact-table" data-toggle="modal" data-target="#statushistory" style="margin: 0 !important;">History</a>
                                                            <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="Appointed form-tab"  @if ($insurance->itype == 'Accepted') style="display:block;" @endif style="display:none;">
                                                <label class="col-md-4" style="">Appointed Date :</label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control datepicker opendate" value="{{$insurance->adate}}" name="adate" id="adate">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        
                                            <div class="form-tab reason_hold_reject" style="display:none;">
                                                <label class="col-md-4">Reason :</label>
                                                <div class="col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control" value="{{$insurance->hold_reject_reason}}" name="reason_hold_reject" id="reason_hold_reject">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-tab ">
                                                <div class="btn-box">
                                                    <ul>
                                                        <li><button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                                        <li><a href='{{ url('/broker-agent/agentcompany') }}' class="btn btn-danger btn_new_cancel" style="padding: 0px !important; width:78px !important; height:26px !important">Cancel </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane {{$sub_active19}}" id="questiontab">

                                            <div class="add-btns">
                                                <a class="btn btn-primary note contact-table add-button" data-toggle="modal" data-target="#addQuestion">Add Question</a>
                                                <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                            </div>
                                            <input type="hidden" name="tabtoredirect" value="12">
                                            <div id="addQuestionTable">
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="QuestionDataTable">
                                                        <thead class="table-thead">
                                                            <tr>
                                                                <th style="text-align: center;width:5%">No</th>
                                                                <th>Question</th>
                                                                <th style="text-align: center">Answer</th>
                                                                <th style="text-align: center;width:8%" class="noExport">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($insQuestionData as $que)
                                                            <tr>
                                                                <td style="text-align: center;width:5%">{{ $loop->index + 1 }}</td>
                                                                <td style="width:25%">{{ ucfirst($que->question) }}</td>
                                                                <td style="width:35%">{{$que->answer}}</td>
                                                                <td style="text-align:center;width:8%">
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getQuestion({{ $que->id }})" data-id="{{ $que->id }}"><i class="fa fa-edit"></i></a>
                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_id_{{$que->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                    <form action="{{ route('deleteInsQuestionInfo2', $que->id) }}" method="post" style="display:none" id="delete_id_{{ $que->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <!--<div class="form-group QuestionsubmitButton" style="margin-top:20px;display:@if(count($insQuestionData)) block @else none @endif" >
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input class="btn_new_save" id="recInserts" type="submit"
                                                        name="submit" value="Save" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 489px;">
                                                </div>
                                                <div class="col-md-2">
                                                    <a class="btn_new_cancel" href='{{ url('/Ganesh-Admin/insurance') }}' style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">Cancel</a>
                                                </div>
                                            </div>
                                            </div>-->

                                        </div>
                                        <div class="tab-pane {{$sub_active23}}" id="tasktodotab">

                                            <div class="add-btns">
                                                <a class="btn btn-primary note contact-table add-button" data-toggle="modal" data-target="#addTasktodo">Add Task to Do</a>
                                                <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                            </div>
                                            <input type="hidden" name="tabtoredirect" value="12">
                                            <div id="addQuestionTable">
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="TasktodoDataTable">
                                                        <thead class="table-thead">
                                                            <tr>
                                                                <th style="text-align: center;width:5%">No</th>
                                                                <th>Task to Do</th>
                                                                <th style="text-align: center">Note</th>
                                                                <th style="text-align: center">Status</th>
                                                                <th style="text-align: center;width:8%" class="noExport">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($instasktodoData as $taskdoto)
                                                            <tr>
                                                                <td style="text-align: center;width:5%">{{ $loop->index + 1 }}</td>
                                                                <td style="width:25%">{{ ucfirst($taskdoto->tasktodo) }}</td>
                                                                <td style="width:35%">{{$taskdoto->note}}</td>
                                                                <td style="width:15%">{{$taskdoto->status}}</td>
                                                                <td style="text-align:center;width:20%">
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getTasktodo({{ $taskdoto->id }})" data-id="{{ $taskdoto->id }}"><i class="fa fa-edit"></i></a>
                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_id_{{$taskdoto->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                    <form action="{{ route('deleteInstasktodoInfo2', $taskdoto->id) }}" method="post" style="display:none" id="delete_id_{{ $taskdoto->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <!--<div class="form-group QuestionsubmitButton" style="margin-top:20px;display:@if(count($insQuestionData)) block @else none @endif" >
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input class="btn_new_save" id="recInserts" type="submit"
                                                        name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                </div>
                                                <div class="col-md-2">
                                                    <a class="btn_new_cancel" href='{{ url('/Ganesh-Admin/insurance') }}' style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">Cancel</a>
                                                </div>
                                            </div>
                                            </div>-->

                                        </div>
                                        <div class="tab-pane {{$sub_active21}}" id="followup">

                                            <div class="add-btns">
                                                <a class="btn btn-primary note contact-table add-button" data-toggle="modal" data-target="#addQuestionup">Add follow up</a>
                                                <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                            </div>
                                            <input type="hidden" name="tabtoredirect" value="12">
                                            <div id="addQuestionTable">
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="QuestionDataTableup">
                                                        <thead class="table-thead">
                                                            <tr>
                                                                <th style="text-align: center;width:5%">No</th>
                                                                <th style="padding-right : 25px;">Date</th>
                                                                <th style="text-align: center">Time</th>
                                                                <th style="text-align: center">Whom</th>
                                                                <th style="text-align: center;width:8%" class="noExport">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($insfollowupData as $queup)
                                                            <tr>
                                                                <td style="text-align: center;width:5%">{{ $loop->index + 1 }}</td>
                                                                <td style="width:25%">{{ ucfirst($queup->Date) }}</td>
                                                                <td style="width:35%">{{$queup->time}}</td>
                                                                <td style="width:35%">{{$queup->whom}}</td>
                                                                <td> <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getQuestionup({{ $queup->id }})" data-id="{{ $queup->id }}"><i class="fa fa-edit"></i></a>
                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_id_{{$queup->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                    <form action="{{ route('agentcompany.deleteInsQuestionInfoup2', $queup->id) }}" method="post" style="display:none" id="delete_id_{{ $queup->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <!--<div class="form-group QuestionsubmitButton" style="margin-top:20px;display:@if(count($insQuestionData)) block @else none @endif" >
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input class="btn_new_save" id="recInserts" type="submit"
                                                        name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                </div>
                                                <div class="col-md-2">
                                                    <a class="btn_new_cancel" href='{{ url('/Ganesh-Admin/insurance') }}' style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">Cancel</a>
                                                </div>
                                            </div>
                                            </div>-->

                                        </div>
                                    </div>

                                </div>
                                </div>

                                


                                <!-- <div class="clearfix"></div>                              -->


                                <!-- </form> -->
                           

                        </form>



                        <!-- Modal Convesation Start-->
                        <div id="myModalcustomershseetAdd" class="modal fade" role="dialog">
                            <div class="modal-dialog"style="max-width: 800px;width: 100%;"  >
                                <form method="post" id="AddConversation" action="{{ route('agent.addcoversationsheet_icos') }}" class="form-horizontal" enctype="multipart/form-data">
                                    {{ csrf_field() }}

                                    <!-- Modal content-->
                                    <div class="modal-content" style=" padding: 0 !important;">
                                        <div class="modal-header icon-header">
                                            <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                            <h4 class="modal-title col-md-4" style="font-weight:700;">Add Conversation Sheet</h4>
                                            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                        </div>
                                        <div class="modal-body">
                                            <div style="">
                                                <div class="form-group mt-3">
                                                                
                                                    <label class="control-label col-md-2 col-xs-12 text-right ws-n"><strong>Date :</strong></label>
                                                    <div class="col-md-3 col-xs-4">
                                                        <!--<input type="text" class="form-control effective_date2"/>-->
                                                        <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly="">
                                                    </div>
                                                    
                                                    <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Day :</strong></label>
                                                    <div class="col-md-2 col-xs-4 p-0">
                                                    <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly="">
                                                    </div>
                                                    
                                                    <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time :</strong></label>
                                                    <div class="col-md-2 col-xs-4 p-0">
                                                    <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly="">
                                                    </div>
                                                    
                                                </div>
                                            <!-- <div class="form-group mt-3" style="">



                                                <div class="col-md-4">

                                                    <div class="form-group">

                                                    <div class="row">

                                                        <label class="control-label col-md-2 col-xs-12 text-right ws-n" style="padding-right:28px!important;"><strong>Date:</strong></label> -->

                                                        <!-- <div class="col-md-5" style="padding-left:2px!important; padding-right:0px!important"> -->

                                                            <!--<input type="text" class="form-control effective_date2"/>-->
                                                    <!-- 
                                                            <input type="text" name="date" id="date" class="form-control" value="12-20-2024" placeholder="Date" readonly>

                                                        </div>

                                                    </div>

                                                    </div>

                                                </div>

                                                    <div class="col-md-3">

                                                        <div class="form-group">

                                                        <div class="row">

                                                    <label class="control-label col-md-3 text-right" style="padding-left: 0px; padding-right: 25px!important;" ><strong>Day:</strong></label>

                                                    <div class="col-md-7" style="padding-right: 0px!important; padding-left: 0px;">

                                                    <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="Friday" readonly>

                                                    </div>

                                                    </div>

                                                    </div>

                                                </div>

                                                    <div class="col-md-4">

                                                        <div class="form-group">

                                                        <div class="row">

                                                        <label class="control-label col-md-3"><strong>Time:</strong></label>

                                                        <div class="col-md-8" style="width: 174px;">

                                                                <input type="text" name="time" id="time" class="form-control" value="12:09 am" placeholder="Time" readonly>

                                                        </div>

                                                    </div>

                                                    </div>

                                                </div>

                                            </div> -->

                                            <div class="form-group">
                                                <label class="control-label col-md-2 text-right" style=""><strong>Select:</strong></label>
                                                        <div class="col-md-3" style="">
                                                            <div class="">
                                                            <select class="form-control fsc-input" name="type_user" id="type_user">
                                                                <option value="">Select</option>
                                                                <option value="EE-User">EE-User</option>
                                                                <option value="Insurance Company">Insurance Company</option>
                                                                <option value="Member">Member</option>
                                                                <option value="Agent/Agency">Agent/Agency</option>
                                                            </select>
                                                            </div>
                                                                            </div>
                                                            <div class="col-lg-1 purchase_estimate_date-asterisktype_user error" style="color:red;padding: 0px;width: auto;"> <i class="fa fa-asterisk "></i> </div>
                                                <div class="row col-md-6">

                                                <div class="">

                                                        <label class="control-label col-md-4" style=" text-align:right; width:115px;"><strong>Related to:</strong></label>

                                                            <div class="col-md-4 p-0">
                                                            <div class="">
                                                                                        <select class="form-control" name="conrelatedname" id="conrelatedname" required="">
                                                                    <option value="">Select</option>
                                                                                                    <option value="Q-A111">Q-A111</option>
                                                                                                    <option value="Yogin">Yogin</option>
                                                                                                    <option value="mitul note">mitul note</option>
                                                                                            </select>
                                                                </div>
                                                            
                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskconrelatedname error" style="color:red;"> <i class="fa fa-asterisk "></i> </div>
                                                        <div class="col-md-3 pr-0" style="display:flex;">

                                                            <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal"><i class="fa fa-plus"></i></a>

                                                            <a href="#" class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3"><i class="fa fa-minus"></i></a> 

                                                        </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="form-group" id="employeeuserid" style="display:none;">
                                                                <div class="">
                                                                    <label class="control-label col-md-2 text-right"><strong>EE-User:</strong></label>
                                                                    <div class="col-md-9 pr-0">
                                                                        <select class="form-control" name="employeeuserid">
                                                                            <option value="">Select</option>
                                                                                                                    <option value="108">abhay  dabhi</option>
                                                                                                                    <option value="76">mittul s dabhi</option>
                                                                                                                    <option value="22">Sunil P Vaghela</option>
                                                                                                                    <option value="33">Yogin H Patel</option>
                                                                                                                </select>
                                                                    </div>
                                                                    <div class="col-lg-1 purchase_estimate_date-asteriskemployeeuserid error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group" id="insurancecompanyid" style="display:none;">
                                                                <div class="">
                                                                    <label class="control-label col-md-2 text-right"><strong>Insurance Company :</strong></label>
                                                                    <div class="col-md-9 pr-0">
                                                                        <select class="form-control" name="insurancecompanyid">
                                                                            <option value="">Select</option>
                                                                                                                    <option value="165">First Connect Insurance Services</option>
                                                                                                                    <option value="166">Appalachian Underwriters, Inc.</option>
                                                                                                                    <option value="167">Attune Insurance</option>
                                                                                                                    <option value="177">Simon Agency LLC</option>
                                                                                                                    <option value="178">Ambetter</option>
                                                                                                                    <option value="182">CareSource</option>
                                                                                                                    <option value="183">Oscar</option>
                                                                                                                    <option value="184">Anthem</option>
                                                                                                                    <option value="191">Pie Insurance</option>
                                                                                                                    <option value="193">Evergreen Gift &amp; Food Mart LLC</option>
                                                                                                                    <option value="194">BDH Associates Inc</option>
                                                                                                                    <option value="214">mitul testing</option>
                                                                                                                    <option value="217">test abhay</option>
                                                                                                                    <option value="218">demo</option>
                                                                                                                </select>
                                                                    </div>
                                                                    <div class="col-lg-1 purchase_estimate_date-asteriskinsurancecompanyid error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group" id="customerid" style="display:none;">
                                                                <div class="">
                                                                    <label class="control-label col-md-2 text-right"><strong>Customer:</strong></label>
                                                                    <div class="col-md-9 pr-0">
                                                                        <select class="form-control" name="customerid">
                                                                            <option value="">Select</option>
                                                                                                                    <option value="102">Abhay A. Vekariya</option>
                                                                                                                    <option value="104">demo demo demo</option>
                                                                                                                    <option value="106">anu m test</option>
                                                                                                                </select>
                                                                    </div>
                                                                    <div class="col-lg-1 purchase_estimate_date-asteriskcustomerid error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>  
                                                                </div>
                                                            </div>

                                                            <div class="form-group" id="agentbrokerid" style="display:none;">
                                                                <div class="">
                                                                    <label class="control-label col-md-2 text-right"><strong>Agent / Agency:</strong></label>
                                                                    <div class="col-md-9 pr-0">
                                                                        <select class="form-control" name="agentbrokerid">
                                                                            <option value="">Select</option>
                                                                                                                    <option value="17">VIJAY M BOMBAYWALA</option>
                                                                                                                    <option value="21">abhay d test</option>
                                                                                                                    <option value="22">Mitul s dabhi</option>
                                                                                                                    <option value="23">test m dabhi</option>
                                                                                                                </select>
                                                                    </div>
                                                                    <div class="col-lg-1 purchase_estimate_date-asteriskagentbrokerid error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                                </div>
                                                            </div>
                                        
                                            <div class="form-group">

                                                <div class="">

                                                    <label class="control-label col-md-2" style="text-align:right;"><strong>Conversation:</strong></label>

                                                    <div class="col-md-9 pr-0">

                                                        <textarea rows="3" cols="12" class="form-control" name="condescription"> </textarea>

                                                </div>

                                                </div>

                                        </div>

                                        

                                            <div class="form-group">

                                            <div class="">

                                                    <label class="control-label col-md-2" style="text-align:right;"><strong>Note:</strong></label>

                                                    <div class="col-md-9 pr-0">

                                                    <textarea rows="3" cols="12" class="form-control" name="connotes"> </textarea>

                                                    </div>

                                            </div>

                                        </div>

                                        

                                        <!-- <div class="form-group">
                                                <div class="row">
                                                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>
                                                    <div class="col-md-2" style="margin-left: 22% !important;">
                                                        <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">
                                                    </div>
                                                    <div class="col-md-2" style="margin-left: -5% !important;">
                                                        <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a>
                                                </div>
                                                </div>
                                        </div> -->

                                        

                                        

                                        </div>

                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-xs-12">
                                                <div class="btn-box" style="justify-content: center;">
                                                    <ul>
                                                        <li><input class="btn_new_save" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height: 26px !important;"></li>
                                                        <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a></li>
                                                    </ul>
                                                        
                                                        
                                                    </div>
                                            </div>
                                            <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                        <!-- Modal Convesation End-->

                        <!-- Modal Note Start-->
                        <div id="myModalsnotes" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <form method="post" id="AddNote" action="{{ route('addcoversationsheet_ico') }}" class="form-horizontal" enctype="multipart/form-data">
                                    {{ csrf_field() }}

                                    <!-- Modal content-->
                                    <div class="modal-content" style=" padding: 0 !important;">
                                        <div class="modal-header icon-header">
                                            <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                            <h4 class="modal-title col-md-4" style="font-weight:700;">Add Note</h4>
                                            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                        </div>
                                        <div class="modal-body">
                                            <div>
                                                <div class="form-group">
                                                  
                                                    <label class="control-label col-md-3 col-xs-12 text-right ws-n"><strong>Date:</strong></label>
                                                    <div class="col-md-3 col-xs-4">
                                                        <input type="text" name="notedate" id="date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                                                    </div>
                                                
                                            
                                                    <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Day:</strong></label>
                                                    <div class="col-md-2 col-xs-4">
                                                        <input type="text" name="noteday" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                                                    </div>
                                
                                        
                                                    <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time:</strong></label>
                                                    <div class="col-md-2 col-xs-4">
                                                        <input type="text" name="notetime" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                                                    </div>
                                                
                                                </div>
                                                <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }} related-box">
                                                    <label class="control-label col-md-3 text-right "><strong>Select:</strong></label>
                                                    <div class="col-md-3">
                                                        <select class="form-control fsc-input" name="notetype_user" id="" required readonly style="pointer-events:none; appearance none:">
                                                            <option>Select</option>
                                                            <option>EE-User</option>
                                                            <option selected>Insurance Company</option>
                                                            <option>Customer</option>
                                                            <option>Agent/Broker</option>
                                                        </select>
                                                        @if ($errors->has('type_user'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('type_user') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>

                                                    <label class="control-label col-md-1 text-right ws-n px-0"><strong>Related to:</strong> <span class="star-required"></span></label>
                                                    
                                                    <div class="col-md-3">
                                                    
                                                            <select class="form-control" name="conrelatedname" id="conrelatednames" required>
                                                                <option value="">Select</option>
                                                                @foreach (DB::table('relatednames')->get() as $relatedNames)
                                                                <option value="{{ $relatedNames->relatednames }}">
                                                                    {{ $relatedNames->relatednames }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        
                                                        @if ($errors->has('conrelatedname'))
                                                        <span class="help-block">
                                                            <strong>{{ $errors->first('conrelatedname') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-2 pm-btn" style="display: flex;">
                                                        <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a>
                                                        <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                                                    </div>
                                                   
                                                    
                                                </div>

                                                <div class="form-group" id="employeeuserid_add" style="display:none;">
                                                   
                                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>EE-User:</strong></label>
                                                    <div class="col-md-9">
                                                        <select class="form-control" name="employeeuserid">
                                                            <option value="">Select</option>
                                                            @foreach ($listemployeeuser as $employee)
                                                            <option value="{{ $employee->id }}">{{ $employee->fname }}
                                                                {{ $employee->mname }} {{ $employee->lname }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                  
                                                </div>
                                                <div class="form-group">
                                                   
                                                        <label class="control-label col-md-3 text-right">Insurance Company :</label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="insurancecompanyid" readonly style="pointer-events:none;">
                                                                <option value="">Select</option>
                                                                @foreach ($insuranceCompany as $Company)
                                                                <option value="{{ $Company->id }}" @if($Company->id == $insurance->id) selected @endif>{{ $Company->company_name }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                </div>

                                                <div class="form-group" id="customerid_add" style="display:none;">
                                                
                                                        <label class="control-label col-md-3 text-right"><strong>Customer:</strong></label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="customerid">
                                                                <option value="">Select</option>
                                                                @foreach ($customers as $customer)
                                                                <option value="{{ $customer->id }}">{{ $customer->fname }}
                                                                    {{ $customer->mname }} {{ $customer->lname }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                </div>

                                                <div class="form-group" id="agentbrokerid_add" style="display:none;">
                                                
                                                        <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent / Broker:</strong></label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="agentbrokerid">
                                                                <option value="">Select</option>
                                                                @foreach ($agentBroker as $agent)
                                                                <option value="{{ $agent->id }}">{{ $agent->fname }}
                                                                    {{ $agent->mname }} {{ $agent->lname }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                </div>

                                                <div class="form-group">
                                                 
                                                        <label class="control-label col-md-3 text-right"><strong>Subject:</strong> <span class="star-required"></span></label>
                                                        <div class="col-md-9">
                                                            <textarea rows="3" cols="12" class="form-control" name="condescription"></textarea>
                                                        </div>
                                                   
                                                </div>

                                                <div class="form-group">
                                                    
                                                        <label class="control-label col-md-3 text-right"><strong>Details:</strong></label>
                                                        <div class="col-md-9">
                                                            <textarea rows="3" cols="12" class="form-control" name="connotes"> </textarea>
                                                        </div>
                                                   
                                                </div>

                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-xs-12">
                                                <div class="btn-box" style="justify-content: center;">
                                                    <ul>
                                                        <li><input class="btn_new_save" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height: 26px !important;"></li>
                                                        <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a></li>
                                                    </ul>
                                                        
                                                        
                                                    </div>
                                            </div>
                                            <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                        <!-- Modal Note End-->


                        <div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">
                            <div class="modal-dialog">
                                <form method="post" id="saveConversation" action="{{ route('agent.updatecoversationsheet_icos') }}" class="form-horizontal" enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="cs_id" id="connotes_id" value="">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                            <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Conversation Sheet</h4>
                                            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                        </div>
                                        <div class="modal-body">
                                            <div>
                                            

                                                <div class="form-group">
                                                    
                                                    <label class="control-label col-md-3 col-xs-12 text-right ws-n">Date:</label>
                                                    <div class="col-md-3 col-xs-4">
                                                       
                                                        <input type="text" name="date" id="con_date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                                                        
                                                        <input type="hidden" name="ico_id" id="ico_id" class="form-control" value="{{ $insurance->insuranceid }}" readonly>
                                                    </div>                                                  
                                            
                                                    <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Day:</strong></label>
                                                    <div class="col-md-2 col-xs-4">
                                                        <input type="text" name="day" id="con_day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                                                    </div>
                                            
                                                    <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time:</strong></label>
                                                    <div class="col-md-2 col-xs-4">
                                                        <input type="text" name="time" id="con_time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                                                    </div>
                                                    
                                                </div>

                                                <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}" >
                                                  
                                                        <label class="control-label col-md-3 text-right"><strong>Select:</strong></label>
                                                        <div class="col-md-3">
                                                            <select class="form-control fsc-input type_users" name="type_user" id="type_user_edit_conversation">
                                                                <option>Select</option>
                                                                <option value="EE-User">Employee / User</option>
                                                                <option value="Insurance Company" selected>Insurance Company</option>
                                                                <option value="Customer">Customer</option>
                                                                <option value="Agent/Broker">Agent / Broker</option>
                                                            </select>
                                                            <input type="hidden" id="edittype_user_edit_conversation" name="edittype_user_edit_conversation" value>
                                                            @if ($errors->has('type_user'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('type_user') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                            
                                                        <label class="control-label col-md-1 text-right ws-n px-0"><strong>Related to:</strong></label>
                                                        <div class="col-md-3">
                                                            <select class="form-control" name="conrelatedname" id="conrelatedname_edit_conversation" required>
                                                                <option value="">Select</option>
                                                                @foreach (DB::table('relatednames')->get() as $relatedNames)
                                                                <option value="{{ $relatedNames->relatednames }}">
                                                                    {{ $relatedNames->relatednames }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                            @if ($errors->has('conrelatedname'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('conrelatedname') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-2 pm-btn" style="display: flex;">
                                                            <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                                            <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                                                        </div>
                                                    
                                                </div>
                                                <div class="form-group" id="employeeuserid_ins" style="display:none;">                                                     
                                                    <label class="control-label col-md-3 text-right" ><strong>EE-User:</strong></label>
                                                    <div class="col-md-9">
                                                        <select class="form-control" name="employeeuserid">
                                                            <option value="">Select</option>
                                                            @foreach ($listemployeeuser as $employee)
                                                            <option value="{{ $employee->id }}">{{ $employee->fname }}
                                                                {{ $employee->mname }} {{ $employee->lname }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>                                                       
                                                </div>
                                                <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>

                                                <div class="form-group" id="insurancecompanyid_ins" >                                                        
                                                    <label class="control-label col-md-3 text-right"><strong>Insurance Company:</strong></label>
                                                    <div class="col-md-9">
                                                        <select class="form-control" name="insurancecompanyid" id="insurancecompanyid">
                                                            <option value="">Select</option>
                                                            <option value="{{ $insurance->id }}" @if($insurance->id)selected @endif>{{ $insurance->company_name }}
                                                            </option>
                                                        </select>
                                                    </div>                                                      
                                                </div>
                                                <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>

                                                <div class="form-group" id="customerid_ins" style="display:none;">                                                      
                                                    <label class="control-label col-md-3 text-right"><strong>Customer:</strong></label>
                                                    <div class="col-md-9">
                                                        <select class="form-control" name="customerid">
                                                            <option value="">Select</option>
                                                            @foreach ($customers as $customer)
                                                            <option value="{{ $customer->id }}">{{ $customer->fname }}
                                                                {{ $customer->mname }} {{ $customer->lname }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>                                                     
                                                </div>

                                                <input type="hidden" id="editcustomerid" name="editcustomerid" value>

                                                <div class="form-group" id="agentbrokerid_ins" style="display:none;">                                                       
                                                    <label class="control-label col-md-3 text-right"><strong>Agent / Broker:</strong></label>
                                                    <div class="col-md-9">
                                                        <select class="form-control" name="agentbrokerid">
                                                            <option value="">Select</option>
                                                            @foreach ($agentBroker as $agent)
                                                            <option value="{{ $agent->id }}">{{ $agent->fname }}
                                                                {{ $agent->mname }} {{ $agent->lname }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>                                                      
                                                </div>

                                                <input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value>

                                                <div class="form-group">                                                      
                                                    <label class="control-label col-md-3 text-right"><strong>Subject:</strong></label>
                                                    <div class="col-md-9">
                                                        <textarea rows="3" cols="12" class="form-control" id="condescription_edit" name="condescription"> </textarea>
                                                    </div>                                                   
                                                </div>

                                                <div class="form-group">                                                       
                                                    <label class="control-label col-md-3 text-right"><strong>Details:</strong></label>
                                                    <div class="col-md-9">
                                                        <textarea rows="3" cols="12" class="form-control" id="connotes_edit" name="connotes"> </textarea>

                                                    </div>                                                      
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-xs-12">
                                                <div class="btn-box" style="justify-content: center;">
                                                    <ul>
                                                        <li><input class="btn_new_save" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important;width:78px !important; height:26px !important"></li>
                                                        <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a></li>
                                                    </ul>                                                          
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>



                        <!--Modal Notes Start-->
                        <div id="myModalnotesedit" class="modal fade" role="dialog" style="z-index: 1050;">
                            <div class="modal-dialog">
                                <form method="post" id="saveNotes" action="{{ route('updatenotesheet') }}" class="form-horizontal" enctype="multipart/form-data">
                                    {{ csrf_field() }}

                                    <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">
                                    <!-- Modal content-->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                            <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Note</h4>
                                            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="form-group">
                                                    <div class="row">
                                                        <label class="control-label col-md-4 "><strong>Date:</strong></label>
                                                        <div class="col-md-8">
                                                            <!--<input type="text" class="form-control effective_date2"/>-->
                                                            <input type="text" name="notedate" id="note_date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="row">
                                                        <label class="control-label col-md-4"><strong>Day:</strong></label>
                                                        <div class="col-md-8">
                                                            <input type="text" name="noteday" id="note_day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="row">
                                                        <label class="control-label col-md-4"><strong>Time:</strong></label>
                                                        <div class="col-md-8">
                                                            <input type="text" name="notetime" id="note_time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group" style="pointer-events:none;">
                                                    <div class="row">
                                                        <label class="control-label col-md-4"><strong>Select:</strong></label>
                                                        <div class="col-md-8">
                                                            <select class="form-control fsc-input" name="notetype_user" id="note_type_user_edit" readonly style="pointer-events:none;">
                                                                <option>Select</option>
                                                                <option value="EE-User">Employee / User</option>
                                                                <option value="Insurance Company" selected>Insurance Company</option>
                                                                <option value="Customer">Customer</option>
                                                                <option value="Agent/Broker">Agent / Broker</option>
                                                            </select>
                                                            <input type="hidden" id="editnote_type_user_edit" name="editnote_type_user_edit" value>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}">
                                                    <div class="row">
                                                        <label class="control-label col-md-4"><strong>Related to :</strong></label>
                                                        <div class="col-md-5">
                                                            <select class="form-control" name="noterelated" id="note_relatedname_edit" required>
                                                                <option>Select</option>
                                                                @foreach ($notesRelated as $notesRelated)
                                                                <option value="{{ $notesRelated->notesrelated }}">
                                                                    {{ $notesRelated->notesrelated }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                            @if ($errors->has('notesrelated'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('notesrelated') }}</strong>
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-3 pm-btn" style=" display: flex;">
                                                            <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                                                            <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                                                        </div>
                                                    </div>
                                                </div>


                                                <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>
                                                <div class="form-group" id="noteinsurancecompanyid" style="pointer-events:none;">
                                                    <div class="row">
                                                        <label class="control-label col-md-4"><strong>Insurance Company:</strong></label>
                                                        <div class="col-md-8">
                                                            <select class="form-control" name="noteinsurancecompanyid" id="editnoteinsurancecompanyid" required>
                                                                <option value="">Select</option>
                                                                @foreach ($insuranceCompany as $Company)
                                                                <option value="{{ $Company->id }}">{{ $Company->company_name }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                            <input type="hidden" id="editnoteinsurancecompanyid" name="editnoteinsurancecompanyid" value>
                                                        </div>

                                                    </div>
                                                </div>
                                                <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>
                                                <input type="hidden" id="editnoteagentbrokerid" name="editnoteagentbrokerid" value>

                                                <div class="form-group">
                                                    <div class="row">
                                                        <label class="control-label col-md-4"><strong>Types of Note:</strong></label>
                                                        <div class="col-md-8">
                                                            <select class="form-control" name="notesrelatedcat" id="editnotesrelatedcat" required>
                                                                <option>Permenant Note</option>
                                                                <option>Temporary Note</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <div class="row">
                                                        <label class="control-label col-md-4"><strong>Note:</strong></label>
                                                        <div class="col-md-8">
                                                            <textarea rows="3" cols="12" class="form-control" id="types_of_notes_edit" name="notes"> </textarea>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-tab-button">
                                                    <div class="btn-box" style="justify-content: center;">
                                                        <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                                                        <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>

                        <div class="modal fade" id="exampleModalProductUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document" style="width:655px;">
                                <div class="modal-content" style="width:655px;">
                                    <div class="modal-header icon-header">
                                        <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Product</h4>
                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                    </div>
                                    <div class="modal-body" style="width:600px;margin-left:4%;">
                                        <form action="{{ route('agent.productsave') }}" method="post" role="form" id="productInsuranceAdd" enctype="multipart/form-data">
                                            {{ csrf_field() }}
                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                                <!--<div class="panel panel-default btn-set-panel product_industry_modal">
                                                    <div class="industry_title" style="width:100%;"> Industry List </div>
                                                </div>-->
                                                <input type="hidden" name="insurance_id" id="insurance_id" value="{{ $insurance->id }}">
                                                <input type="hidden" name="product_type" id="product_type" value="Commercial">
                                                <div class="form-group">
                                                    <label for="category">Type of Category</label>
                                                    <select class="form-control" name="category" id="category">
                                                        <option value="">Select</option>
                                                        @foreach ($industries_list as $pro)
                                                            @if($pro->name != 'Bond')
                                                                <option value="{{ $pro->id }}">{{ ucwords($pro->name) }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-12  col-xs-12">

                                                    <div class="table-responsive shodwtableproduct" style="display:none;">

                                                        <!-- <table class="table table-bordered" id="ContactDataTableproduct">

                                                            <thead>
                                                                <tr>
                                                                    <th>Type of Category</th>
                                                                </tr>

                                                            </thead>

                                                            <tbody> -->
                                                                @foreach ($industries_list as $pro)
                                                          
                                                                @if($pro->name != 'Bond')
                                                                <tr>
                                                                    <td>
                                                                        <div class="panel panel-default">
                                                                            <div class="panel-heading panel-default" role="tab" id="headingcommm-{{ $pro->id }}">
                                                                                <h4 class="panel-title">
                                                                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-product-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">
                                                                                        {{ ucwords($pro->name) }}</a>
                                                                                </h4>
                                                                            
                                                                            <div id="collapse-product-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">
                                                                                <div class="panel-body">

                                                                                    <!--<ul id="ul" style="list-style-type: none;">-->
                                                                                    <div class="col-md-12" style="padding:0px;">

                                                                                        <table class="table table-bordered dataTable no-footer">
                                                                                            <thead>
                                                                                                <tr role="row">
                                                                                                    <th>No</th>
                                                                                                    <th>Product Name</th>
                                                                                                    <th style="width:15%;">Capacity</th>
                                                                                                    <th style="width:15%;">Country</th>
                                                                                                    <th style="width:15%;">Add State</th>
                                                                                                    <th style="width:8%;">State</th>
                                                                                                    <th style="width:13%;">Select</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                <?php $i = 1; ?>
                                                                                                @foreach ($product1 as $key => $cate)
                                                                                                @if ($cate->industry_id == $pro->id)
                                                                                                <?php
                                                                                                $product_state_list = DB::table('insurance_state_product')
                                                                                                    ->where('product_id', $cate->id)
                                                                                                    ->get();

                                                                                                $state_list = DB::table('product_state_master')
                                                                                                    ->where('product_id', $cate->id)
                                                                                                    ->get();
                                                                                                
                                                                                                $insurance_product = DB::table('insurance_product')
                                                                                                    ->where('insurance_id', $insurance->id)
                                                                                                    ->where('industry_id', $cate->industry_id)
                                                                                                    ->where('product_id', $cate->id)
                                                                                                    ->get(); ?>
                                                                                                

                                                                                                <tr class="odd">
                                                                                                    <td style="text-align: center">{{ $i }}</td>
                                                                                                    <td>{{ ucwords($cate->productname) }}</td>
                                                                                                    <td>{{ ucwords($cate->product_capacity) }}</td>
                                                                                                    <td style="text-align:center;">
                                                                                                        {{ ucwords($cate->country) }}
                                                                                                    </td>
                                                                                                    <td style="text-align:center;">
                                                                                                        <a href="#" class="btn-action" data-toggle="modal" data-target="#saveProductSave{{ $cate->id }}"><i class="fa fa-plus"></i></a>
                                                                                                    </td>
                                                                                                    <td style="text-align:center;">
                                                                                                        <a class="btn-action" data-toggle="popover" title="State" id="show_state{{ $cate->id }}" data-placement="top" data-content="-"><i class="fa fa-eye"></i></a>
                                                                                                    </td>
                                                                                                    <td style="width:13%;padding: 5px;text-align: center;">
                                                                                                        <!-- {{ $cate->id }} -->
                                                                                                        <input type="checkbox" name="insuproduct[]" id="insurance_product_id{{ $cate->id }}" value="{{$cate->id}}" onchange="checkState({{$cate->id}});">
                                                                                                        <input type="hidden" name="insustates[]" id="product_states{{ $cate->id }}" value="">
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <?php $i++; ?>
                                                                                              
                                                                                                <div class="modal fade save_product_modal" id="saveProductSave{{ $cate->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                                                    <div class="modal-dialog" role="document">
                                                                                                        <div class="modal-content">
                                                                                                            <!-- Modal Header -->
                                                                                                            <div class="modal-header">
                                                                                                                <h5 class="modal-title" id="exampleModalLabel"><strong>Add State Product</strong>
                                                                                                                </h5>
                                                                                                            </div>
                                                                                                            <!-- Modal body -->
                                                                                                            <div class="modal-body" style="width: 100%;">
                                                                                                                <input type="hidden" name="product_id" id="product_id" value="">
                                                                                                                <input type="hidden" name="industryid" id="industryid" value="">
                                                                                                                <input type="hidden" name="productIndustryName" id="productIndustryName" value="">
                                                                                                                <div class="form-group">
                                                                                                                    <div class="col-sm-4">
                                                                                                                        <label for="productname">Select
                                                                                                                            State :</label>
                                                                                                                    </div>
                                                                                                                    <div class="col-sm-8 checkallboxEdit" style="margin-top:5px; display:none;" id="checkallboxEdit">
                                                                                                                        <label for="productname"></label>
                                                                                                                        <input type="checkbox" value="" name="checkAll" id="checkAll" class="checkAll">  <lable>check all</lable>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <form action="" method="post" id="SaveProductForm{{ $cate->id }}">
                                                                                                                    {{csrf_field()}}
                                                                                                                    <div class="form-group">
                                                                                                                        <div class="col-sm-12 country_namelist_edit_state">
                                                                                                                            
                                                                                                                            @foreach ($state_list as $key => $slist)
                                                                                                                            <label for="State{{ $key }}" class="checkbox-inline" style="font-weight: 700;">
                                                                                                                               
                                                                                                                                <input type="checkbox" id="State{{ $key }}" name="states[{{ $cate->id }}][]" value="{{ $slist->state_code }}" class="product_type tab-check">{{ $slist->state_code }}
                                                                                                                               
                                                                                                                            </label>
                                                                                                                            @endforeach
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                    <div class="form-group" style="margin:72px 0 0 0;">
                                                                                                                        <div class="row">
                                                                                                                            <div class="col-sm-2" style="width:26%;">
                                                                                                                                <input type="button" class="btn btn_new_save AddStates" id="AddStates" value="Add" onclick="saveProductState({{ $cate->id }},'{{ $cate->country }}',{{ $insurance->id }},'Commercial',{{ $cate->industry_id }})">
                                                                                                                            </div>
                                                                                                                            <div class="col-md-2" style="padding-left:0px;width:24%">
                                                                                                                                <a class="btn btn-danger btn_new_cancel closeModal">Cancel</a>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </form>

                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <script>
                                                                                                    $(document).ready(function() {
                                                                                                        $('.closeModal').click(function() {
                                                                                                            $('#saveProductSave{{ $cate->id }}').modal('hide');
                                                                                                        });

                                                                                                        $('#SaveProductForm{{ $cate->id }}').validate({
                                                                                                            rules: {
                                                                                                                'states[]': {
                                                                                                                    required: true
                                                                                                                }
                                                                                                            },
                                                                                                            messages: {
                                                                                                                'states[]': {
                                                                                                                    required: "Please select atleast 1 state."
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
                                                                                                            }
                                                                                                        })

                                                                                                    });
                                                                                                </script>
                                                                                                @endif
                                                                                                @endforeach
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            </div>
                                                                        </div><!-- panel-group -->
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                                @endforeach
                                                            <!-- </tbody>
                                                        </table> -->
                                                    </div>
                                                </div>
                                                <div class="form-group" style="margin:13px 0;">
                                                    <div class="col-md-12 col-md-offset-3" style="margin-left:26%">
                                                        <div class="row">
                                                            <div class="col-md-2" style="padding-left:0px;width:24%">
                                                                <input type="submit" class="btn_new_save" id="addProductInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                                                            </div>

                                                            <div class="col-md-2" style="padding-left:0px;width:24%">
                                                                <a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a>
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

                        <!-- Personal table start-->

                        <div class="modal fade" id="exampleModalProductUpdates" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document" style="width:655px;">
                                <div class="modal-content" style="width:655px;">
                                    <div class="modal-header icon-header">
                                        <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Product</h4>
                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                    </div>
                                    <div class="modal-body" style="width:600px;margin-left:4%;">
                                        <form action="{{ route('agent.productsave') }}" method="post" role="form" id="productInsuranceAdd" enctype="multipart/form-data">
                                            {{ csrf_field() }}
                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                                <!--<div class="panel panel-default btn-set-panel product_industry_modal">
                                                    <div class="industry_title" style="width:100%;"> Industry List </div>
                                                </div>-->
                                                <input type="hidden" name="insurance_id" id="insurance_id" value="{{ $insurance->id }}">
                                                <input type="hidden" name="product_type" id="product_type" value="Commercial">
                                                
                                                <div class="form-group">
                                                    <label for="categorypersonal">Type of Category Personal</label>
                                                    <select class="form-control" name="categorypersonal" id="categorypersonal">
                                                        <option value="">Select</option>
                                                       
                                                        @foreach ($personal_list as $pro)
                                                            @if($pro->productname != 'Bond')
                                                                <option value="{{ $pro->id }}">{{ ucwords($pro->productname) }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-12  col-xs-12 showtableperson" style="display:none;">

                                                    <div class="table-responsive">

                                                        <!-- <table class="table table-bordered" id="ContactDataTableproduct">

                                                            <thead>
                                                                <tr>
                                                                    <th>Type of Category</th>
                                                                </tr>

                                                            </thead>

                                                            <tbody> -->
                                                                @foreach ($personal_list as $pro)
                                                          
                                                                @if($pro->productname!='Bond')
                                                                <tr>
                                                                    <td>
                                                                        <div class="panel panel-default">
                                                                            <div class="panel-heading panel-default" role="tab" id="headingperson-{{ $pro->id }}">
                                                                                <h4 class="panel-title">
                                                                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-product-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">
                                                                                        {{ ucwords($pro->productname) }}</a>
                                                                                </h4>
                                                                            
                                                                             <div id="collapse-product-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">
                                                                                <div class="panel-body">

                                                                                    <!--<ul id="ul" style="list-style-type: none;">-->
                                                                                    <div class="col-md-12" style="padding:0px;">

                                                                                        <table class="table table-bordered dataTable no-footer">
                                                                                            <thead>
                                                                                                <tr role="row">
                                                                                                    <th>No</th>
                                                                                                    <th>Product Name</th>
                                                                                                    <th style="width:15%;">Capacity</th>
                                                                                                    <th style="width:15%;">Country</th>
                                                                                                    <th style="width:15%;">Add State</th>
                                                                                                    <th style="width:8%;">State</th>
                                                                                                    <th style="width:13%;">Select</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                <?php $i = 1; ?>
                                                                                                @foreach ($category as $cates)
                                                                                                @if ($cates->product_id == $pro->id)
                                                                                                <tr class="odd">
                                                                                                <?php
                                                                                                $product_state_list = DB::table('insurance_state_product')
                                                                                                    ->where('product_id', $cates->id)
                                                                                                    ->get();

                                                                                                $state_list = DB::table('product_state_master')
                                                                                                    ->where('product_id', $cates->id)
                                                                                                    ->get();
                                                                                                
                                                                                                $insurance_product = DB::table('insurance_product')
                                                                                                    ->where('insurance_id', $insurance->id)
                                                                                                    ->where('industry_id', $cates->industry_id)
                                                                                                    ->where('product_id', $cates->id)
                                                                                                    ->get(); ?>

                                                                                                    <td style="text-align: center">{{ $i }}</td>
                                                                                                    <td style="text-align: left">{{ ucwords($cates->categoryname) }}</td>
                                                                                                    <td>{{ ucwords($cates->product_capacity) }}</td>
                                                                                                    <td style="text-align:center;">
                                                                                                        {{ ucwords($cates->country) }}
                                                                                                    </td>
                                                                                                    <td style="text-align:center;">
                                                                                                        <a href="#" class="btn-action" data-toggle="modal" data-target="#saveProductSave{{ $cates->id }}"><i class="fa fa-plus"></i></a>
                                                                                                    </td>
                                                                                                    <td style="text-align:center;">
                                                                                                        <a class="btn-action" data-toggle="popover" title="State" id="show_state{{ $cates->id }}" data-placement="top" data-content="-"><i class="fa fa-eye"></i></a>
                                                                                                    </td>
                                                                                                    <td style="width:13%;padding: 5px;text-align: center;">
                                                                                                        <!-- {{ $cates->id }} -->
                                                                                                        <input type="checkbox" name="insuproduct[]" id="insurance_product_id{{ $cates->id }}" value="{{$cates->id}}" onchange="checkState({{$cates->id}});">
                                                                                                        <input type="hidden" name="insustates[]" id="product_states{{ $cates->id }}" value="">
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <?php $i++; ?>
                                                                                                
                                                                                                <div class="modal fade save_product_modal" id="saveProductSave{{ $cates->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                                                    <div class="modal-dialog" role="document">
                                                                                                        <div class="modal-content">
                                                                                                            <!-- Modal Header -->
                                                                                                            <div class="modal-header">
                                                                                                                <h5 class="modal-title" id="exampleModalLabel"><strong>Add State Product</strong>
                                                                                                                </h5>
                                                                                                            </div>
                                                                                                            <!-- Modal body -->
                                                                                                            <div class="modal-body" style="width: 100%;">
                                                                                                                <input type="hidden" name="product_id" id="product_id" value="">
                                                                                                                <input type="hidden" name="industryid" id="industryid" value="">
                                                                                                                <input type="hidden" name="productIndustryName" id="productIndustryName" value="">
                                                                                                                <div class="form-group">
                                                                                                                    <div class="col-sm-4">
                                                                                                                        <label for="productname">Select
                                                                                                                            State :</label>
                                                                                                                    </div>
                                                                                                                    <div class="col-sm-8 checkallboxEdit" style="margin-top:5px; display:none;" id="checkallboxEdit">
                                                                                                                        <label for="productname"></label>
                                                                                                                        <input type="checkbox" value="" name="checkAll" id="checkAll" class="checkAll">  <lable>check all</lable>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <form action="" method="post" id="SaveProductForm{{ $cates->id }}">
                                                                                                                    {{csrf_field()}}
                                                                                                                    <div class="form-group">
                                                                                                                        <div class="col-sm-12 country_namelist_edit_state">
                                                                                                                            
                                                                                                                            @foreach ($state_list as $key => $slist)
                                                                                                                            <label for="State{{ $key }}" class="checkbox-inline" style="font-weight: 700;">
                                                                                                                               
                                                                                                                                <input type="checkbox" id="State{{ $key }}" name="states[{{ $cates->id }}][]" value="{{ $slist->state_code }}" class="product_type tab-check">{{ $slist->state_code }}
                                                                                                                               
                                                                                                                            </label>
                                                                                                                            @endforeach
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                    <div class="form-group" style="margin:72px 0 0 0;">
                                                                                                                        <div class="row">
                                                                                                                            <div class="col-sm-2" style="width:26%;">
                                                                                                                                <input type="button" class="btn btn_new_save AddStates" id="AddStates" value="Add" onclick="saveProductState({{ $cates->id }},'{{ $cates->country }}',{{ $insurance->id }},'Commercial',{{ $cates->industry_id }})">
                                                                                                                            </div>
                                                                                                                            <div class="col-md-2" style="padding-left:0px;width:24%">
                                                                                                                                <a class="btn btn-danger btn_new_cancel closeModal">Cancel</a>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </form>

                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <script>
                                                                                                    $(document).ready(function() {
                                                                                                        $('.closeModal').click(function() {
                                                                                                            $('#saveProductSave{{ $cate->id }}').modal('hide');
                                                                                                        });

                                                                                                        $('#SaveProductForm{{ $cate->id }}').validate({
                                                                                                            rules: {
                                                                                                                'states[]': {
                                                                                                                    required: true
                                                                                                                }
                                                                                                            },
                                                                                                            messages: {
                                                                                                                'states[]': {
                                                                                                                    required: "Please select atleast 1 state."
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
                                                                                                            }
                                                                                                        })

                                                                                                    });
                                                                                                </script>
                                                                                                @endif
                                                                                                @endforeach
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            </div>
                                                                        </div><!-- panel-group -->
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                                @endforeach
                                                            <!-- </tbody>
                                                        </table> -->
                                                    </div>
                                                </div>
                                                <div class="form-group" style="margin:13px 0;">
                                                    <div class="col-md-12 col-md-offset-3" style="margin-left:26%">
                                                        <div class="row">
                                                            <div class="col-md-2" style="padding-left:0px;width:24%">
                                                                <input type="submit" class="btn_new_save" id="addProductInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                                                            </div>

                                                            <div class="col-md-2" style="padding-left:0px;width:24%">
                                                                <a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a>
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

                        <!-- Personal table end -->
                        
                        <div class="modal fade" id="exampleModalhelthProductUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog " role="document" style="max-width:855px">
                                <div class="modal-content " style="max-width:855px">
                                    <div class="modal-header icon-header">
                                        <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Health</h4>
                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                        <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                    </div>
                                    <form action="{{ route('insurance.helth.save') }}" method="post" role="form" id="productInsuranceAdd" enctype="multipart/form-data">
                                        {{ csrf_field() }}
                                        <div class="modal-body " style="width: 100%;">
                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true" style="margin-bottom: 10px;">
                                           
                                                <div class="panel panel-default btn-set-panel ">
                                                    <?php
                                                    $commercialBonds = 0;
                                                    $personalBonds = 0;
                                                    ?>
                                                    @foreach ($insuranceProductBond as $key => $com_bond)
                                                    @if (in_array($com_bond->state,$produclistdatastatus) && $com_bond->bond_category == 'Health' && !in_array($com_bond->id,$usedCommercialBonds))
                                                    <?php
                                                    $commercialBonds++;
                                                    ?>
                                                    @endif
                                                    @if (in_array($com_bond->state,$produclistdatastatus) && $com_bond->bond_category == 'personal' && !in_array($com_bond->id,$usedPersonalBonds))
                                                    <?php
                                                    $personalBonds++;
                                                    ?>
                                                    @endif
                                                    @endforeach
                                                    <?php
                                                    $countInsuranceProduct = $commercialBonds + $personalBonds;
                                                    ?>@if($countInsuranceProduct) @else
                                                    <div class="industry_title product_industry_modal" style="width:100%;"> There is no Individuals & Families added! </div>@endif
                                                    
                                                </div>
                                                <input type="hidden" name="insurance_id" id="insurance_id" value="{{ $insurance->id }}">

                                                <div class="panel panel-default">
                                                    <div class="panel-heading" role="tab" id="heading-commercial">
                                                        <h4 class="panel-title">
                                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-product-commercialhelth" aria-expanded="true" aria-controls="collapse-commercial">
                                                                Health Product </a>
                                                        </h4>
                                                    </div>
                                                    <div id="collapse-product-commercialhelth" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-commercial" style="position: relative;">
                                                        
                                                        <div class="col-xs-12" style="margin-top: 10px;">
                                                            <label class="col-md-5 col-xs-5 font_change" >New Rate Change to: </label>
                                                            <div class="col-md-7 col-xs-7">
                                                                <span>
                                                                    <div class="row">
                                                                        <div class="col-md-8 col-sm-8 col-xs-8">
                                                                            <input type="text" name="newratechange" id="newratechangehelth" class="form-control rwodigitvalkunew" maxlength="5" >
                                                                        </div>
                                                                        <div class="col-md-4 col-sm-4 col-xs-4 ">
                                                                            <input type="button" name="newrate" id="newratechangeokhelth" value="Ok" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-xs-12 " style="margin-top: 10px;">
                                                            <label class="col-md-5 col-xs-5 font_change" style="padding: 0;">Renew Rate change to: </label>
                                                            <div class="col-md-7 col-xs-7">
                                                                <span>
                                                                    <div class="row">
                                                                        <div class="col-md-8 col-sm-8 col-xs-8">
                                                                            <input type="text" name="renewratechange" id="renewratechangehelth" class="form-control rwodigitvalkunew1" maxlength="5" style="z-index:1000; padding:0 !important;">
                                                                        </div>
                                                                        <div class="col-md-4 col-sm-4 col-xs-4 ">
                                                                            <input type="button" name="newrate" id="renewratechangeokhelth" value="Ok" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                                        </div>
                                                                    </div>                                                                    
                                                                </span>
                                                            </div>
                                                        </div>

                                                        
                                                        <div class="panel-body">
                                                            <!--<ul id="ul" style="list-style-type: none;">-->

                                                            <div class="col-xs-12 table-responsive" style="padding:0px;margin-top: 10px;">

                                                                <table class="table table-bordered dataTable no-footer" id="BondDataTable1012testinghelth">
                                                                    <thead>
                                                                        <tr role="row">
                                                                            <th>No</th>
                                                                            <th>State</th>
                                                                            <th>Type of Health Category</th>
                                                                            <th>Type of Health</th>
                                                                            <th>Commission New Rate %</th>
                                                                            <th>Commission Renew Rate %</th>
                                                                            <th>Check All <input type="checkbox" name="checkallvaluehelth" id="checkallvaluehelth" value="123"></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php $i = 1;
                                                                        $product_bond_id = [];
                                                                        $insuranceProducthelth = DB::table('products')->where('producttype', 'Health')->get();

                                                                        ?>
                                                                     
                                                                        @foreach ($insuranceProducthelth as $key => $com_bond1)
                                                                            <?php 
                                                                            //print_r($com_bond1);
                                                                            ?>                            
                                                                        <tr class="odd">
                                                                            <td style="text-align: center">{{ $i }}</td>
                                                                            <td>
                                                                                @if(isset($com_bond1))
                                                                                <?php
                                                                                if(isset($com_bond1->id))
                                                                                {
                                                                                    $statename = DB::table('product_state_master')->where('product_id', $com_bond1->id)->first();
                                                                                }else{
                                                                                    $statename ='';
                                                                                }
                                                                             if(isset($statename))
                                                                             {
                                                                               echo $statename->state_code;
                                                                             }
                                                                                            
                                                                                ?>
                                                                               
                                                                                @endif
                                                                            </td>
                                                                            <td style="white-space: nowrap;"><?php
                                                                                                                if (!empty($com_bond1)) {

                                                                                                                    $helthcategory = DB::table('helthcategory')->where('id', $com_bond1->product_subtype)->first();
                                                                                                                   if(!empty($helthcategory))
                                                                                                                   {
                                                                                                                    echo  $helthcategory->name;
                                                                                                                   }
                                                                                                                    
                                                                                                                }
                                                                                                                ?> </td>
                                                                            <td style="white-space: nowrap;">@if(isset($com_bond1)){{ ucwords($com_bond1->productname) }}@endif</td>
                                                                            <td>
                                                                                <input type="hidden" name="bond_category" value="personal">
                                                                                <input name="helth_commission[]" id="inpt" type="text" value="" class="form-control inpt newrateaddvluehelth" style="width:90%" maxlength="5">
                                                                            </td>
                                                                            <td>
                                                                                <input type="hidden" name="bond_category" value="personal">
                                                                                <input name="helth_commissionRenew[]" id="inpt" type="text" value="" class="form-control inpt newRenewvaluehelth" style="width:90%" maxlength="5">
                                                                            </td>
                                                                            <td style="width:13%;padding: 5px;text-align: center;">
                                                                             <input type="checkbox" name="insurance_helth_id[]" id="insurance_bond_id <?php if(isset($com_bond1)){ ?> {{ $com_bond1->id }} <?php } ?>" class="checkallvaluehelth" value="@if(isset($com_bond1)) {{ $com_bond1->id }} @endif">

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
                                                </div><!-- panel-group -->

                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <div class="col-xs-12">
                                                <div class="btn-box">
                                                    <ul>
                                                        <li><input type="submit" class="btn_new_save" id="addhelthInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                        <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">Cancel</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                      
                        <div class="modal fade" id="exampleModalBondProductUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog width_c" role="document" style="max-width:855px">
                                <div class="modal-content width_c" >
                                    <div class="modal-header icon-header">
                                        <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Bond</h4>
                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                        <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                    </div>
                                    <div class="modal-body width_c" style="width: 100%;">
                                        <form action="{{ route('agent.bondsave') }}" method="post" role="form" id="productInsuranceAdd" enctype="multipart/form-data">
                                            {{ csrf_field() }}
                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                                <div class="panel panel-default btn-set-panel ">
                                                    <?php
                                                    $commercialBonds = 0;
                                                    $personalBonds = 0;
                                                    ?>
                                                    @foreach ($insuranceProductBond as $key => $com_bond)
                                                    @if (in_array($com_bond->state,$produclistdatastatus) && $com_bond->bond_category == 'commercial' && !in_array($com_bond->id,$usedCommercialBonds))
                                                    <?php
                                                    $commercialBonds++;
                                                    ?>
                                                    @endif
                                                    @if (in_array($com_bond->state,$produclistdatastatus) && $com_bond->bond_category == 'personal' && !in_array($com_bond->id,$usedPersonalBonds))
                                                    <?php
                                                    $personalBonds++;
                                                    ?>
                                                    @endif
                                                    @endforeach
                                                    <?php
                                                    $countInsuranceProduct = $commercialBonds + $personalBonds;
                                                    ?>@if($countInsuranceProduct) @else
                                                    <div class="industry_title product_industry_modal" style="width:100%;"> There is no bonds added! </div>@endif
                                                </div>
                                                <input type="hidden" name="insurance_id" id="insurance_id" value="{{ $insurance->id }}">
                                                @if($commercialBonds)
                                                <div class="panel panel-default">
                                                    <div class="panel-heading" role="tab" id="heading-commercial">
                                                        <h4 class="panel-title">
                                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-product-commercial" aria-expanded="true" aria-controls="collapse-commercial">
                                                                Commercial Bond</a>

                                                        </h4>
                                                    </div>
                                                    <div id="collapse-product-commercial" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-commercial" style="position: relative;">
                                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                                            <div class="col-xs-12"  style="margin-top: 10px;">
                                                                <label class="col-md-5 col-xs-5 font_change" >New Rate Change to: </label>
                                                                <div class="col-md-7 col-xs-7" >
                                                                    <span>
                                                                        <div class="row">
                                                                            <div class="col-md-8 col-sm-8 col-xs-8">
                                                                                <input type="text" name="newratechange" id="newratechange" class=" rwodigitvalkunew form-control" maxlength="5" >
                                                                            </div>
                                                                            <div class="col-md-4 col-sm-4 col-xs-4 ">
                                                                                <input type="button" name="newrate" id="newratechangeok" value="Ok" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                                            </div>
                                                                        </div>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-12 re_rate" style="margin-top: 10px;">
                                                                <label class="col-md-5 col-xs-5 font_change">Renew Rate change to: </label>
                                                                <div class="col-md-7 col-xs-7" >
                                                                    <span>
                                                                        <div class="row">
                                                                            <div class="col-md-8 col-sm-8 col-xs-8">
                                                                                <input type="text" name="renewratechange" id="renewratechange" class="rwodigitvalkunew1 form-control" maxlength="5" >
                                                                            </div>
                                                                            <div class="col-md-4 col-sm-4 col-xs-4 ">
                                                                                <input type="button" name="newrate" id="renewratechangeok" value="Ok" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                                            </div>
                                                                        </div>
                                                                    </span>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="panel-body">
                                                            <!--<ul id="ul" style="list-style-type: none;">-->

                                                            <div class="col-md-12 table-responsive" style="padding:0px;margin-top: 10px;">

                                                                <table class="table table-bordered dataTable no-footer" id="BondDataTable1012testing">
                                                                    <thead>
                                                                        <tr role="row">
                                                                            <th>No</th>
                                                                            <th>State</th>
                                                                            <th>Type of Bond Category</th>
                                                                            <th>Type of Bond</th>
                                                                            <th>Commission New Rate %</th>
                                                                            <th>Commission Renew Rate %</th>
                                                                            <th>Check All <input type="checkbox" name="checkallvalue" id="checkallvalue" value="123"></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php $i = 1;
                                                                        $product_bond_id = [];
                                                                        $insurance_bond = DB::table('insurance_bond')->get();

                                                                        foreach ($insurance_bond as $key => $value) {
                                                                            $product_bond_id[] = $value->product_bond_id;
                                                                        }
                                                                        ?>
                                                                        @foreach ($insuranceProductBond as $key => $com_bond)
                                                                        <?php if (in_array($com_bond->id, $product_bond_id)) {
                                                                        } else { ?>
                                                                            @if (in_array($com_bond->state,$licence_states) && $com_bond->bond_category == 'commercial')
                                                                            <tr class="odd">
                                                                                <td style="text-align: center">{{ $i }}</td>
                                                                                <td>{{ ucwords($com_bond->state) }}</td>
                                                                                <td style="white-space: nowrap;">{{ ucwords($com_bond->type_of_bond) }}</td>
                                                                                <td style="white-space: nowrap;">{{ ucwords($com_bond->obilgee_name) }}</td>
                                                                                <td>
                                                                                    <input type="hidden" name="bond_category" value="personal">
                                                                                    <input name="bond_commission[]" id="inpt" type="text" value="{{$com_bond->commission_rate}}" class="form-control inpt newrateaddvlue" style="width:90%" maxlength="5">
                                                                                </td>
                                                                                <td>
                                                                                    <input type="hidden" name="bond_category" value="personal">
                                                                                    <input name="bond_commissionRenew[]" id="inpt" type="text" value="{{$com_bond->commission_rate}}" class="form-control inpt newRenewvalue" style="width:90%" maxlength="5">
                                                                                </td>
                                                                                <td style="width:13%;padding: 5px;text-align: center;">
                                                                                    <!-- {{ $com_bond->id }} -->
                                                                                    <input type="checkbox" name="insurance_bond_id[]" id="insurance_bond_id{{ $com_bond->id }}" class="selectallvalue" value="{{ $com_bond->id }}">

                                                                                </td>
                                                                            </tr>
                                                                            <?php
                                                                            $i++;
                                                                            ?>
                                                                            @endif
                                                                        <?php } ?>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div><!-- panel-group -->
                                                @endif

                                               
                                                @if($personalBonds)
                                                <br/>
                                                <div class="panel panel-default">
                                                    <div class="panel-heading" role="tab" id="heading-personal">
                                                        <h4 class="panel-title">
                                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-product-personal" aria-expanded="true" aria-controls="collapse-personal">
                                                                Personal Bond</a>
                                                        </h4>
                                                    </div>
                                                    <div id="collapse-product-personal" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-personal" style="position:relative;">
                                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                                            <div class="col-xs-12"  style="margin-top: 10px;">
                                                                <label class="col-md-5 col-xs-5 font_change">New Rate Change to: </label>
                                                                <div class="col-md-7 col-xs-7">
                                                                    <span>
                                                                        <div class="row">
                                                                            <div class="col-md-8 col-sm-8 col-xs-8">
                                                                                <input type="text" name="newratechange" id="newratechange1" class="form-control rwodigitvalkunew2" maxlength="5" >
                                                                            </div>
                                                                            <div class="col-md-4 col-sm-4 col-xs-4 ">
                                                                                <input type="button" name="newrate" id="newratechangeok1" value="Ok" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                                            </div>
                                                                        </div>
                                                                       
                                                                        
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="col-xs-12 re_rate" style="margin-top: 10px;">
                                                                <label class="col-md-5 col-xs-5 font_change" >Renew Rate change to: </label>

                                                                <div class="col-md-7 col-xs-7">
                                                                    <span>
                                                                        <div class="row">
                                                                            <div class="col-md-8 col-sm-8 col-xs-8">
                                                                                <input type="text" name="renewratechange1" id="renewratechange1" class=" form-control rwodigitvalkunew3" maxlength="5">
                                                                            </div>
                                                                            <div class="col-md-4 col-sm-4 col-xs-4 ">
                                                                            <input type="button" name="newrate" id="renewratechangeok1" value="Ok" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">
                                                                            </div>
                                                                        </div>
                                                                        
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="panel-body">

                                                            <!--<ul id="ul" style="list-style-type: none;">-->
                                                            <div class="col-md-12 table-responsive" style="padding:0px;margin-top: 10px;">

                                                                <table class="table table-bordered dataTable no-footer" id="BondDataTable11newdata">
                                                                    <thead>
                                                                        <tr role="row">
                                                                            <th>No</th>
                                                                            <th>State</th>
                                                                            <th style="white-space: nowrap;">Type of Bond Category</th>
                                                                            <th style="white-space: nowrap;">Type of Bond</th>
                                                                            <th>Commission Rate New %</th>
                                                                            <th>Commission Renew Rate %</th>
                                                                            <th>Check All <input type="checkbox" name="checkallvalue1" id="checkallvalue1" value="123" </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($insuranceProductBond as $key => $com_bond)
                                                                        @if (in_array($com_bond->state,$licence_states) && $com_bond->bond_category == 'personal')
                                                                        <tr class="odd">
                                                                            <td style="text-align: center">{{ $i }}</td>
                                                                            <td>{{ ucwords($com_bond->state) }}</td>
                                                                            <td style="white-space: nowrap;">{{ ucwords($com_bond->type_of_bond) }}</td>
                                                                            <td style="white-space: nowrap;">{{ ucwords($com_bond->obilgee_name) }}</td>
                                                                            <td style="text-align:center;">
                                                                                <input type="hidden" name="bond_category" value="personal">
                                                                                <input type="text" name="bond_commission[]" id="inpt1" value="{{$com_bond->commission_rate}}" class="form-control inpt newrateaddvlue1" style="width:90%;" min="0" max="99999">
                                                                            </td>
                                                                            <td style="text-align:center;">
                                                                                <input type="hidden" name="bond_category" value="personal">
                                                                                <input type="text" name="bond_commissionRenew[]" id="inpt1" value="{{$com_bond->commission_rate}}" class="form-control inpt newRenewvalue1" style="width:90%;" min="0" max="99999">
                                                                            </td>

                                                                            <td style="width:13%;padding: 5px;text-align: center;">
                                                                                <!-- {{ $com_bond->id }} -->
                                                                                <input type="checkbox" name="insurance_bond_id[]" id="insurance_bond_id{{ $com_bond->id }}" class="selectallvalue1" value="{{ $com_bond->id }}">
                                                                            </td>
                                                                        </tr>
                                                                        @endif
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div><!-- panel-group -->
                                                @endif
                                                @if($personalBonds != 0 || $commercialBonds != 0)
                                                <div class="form-group" style="margin:13px 0;">
                                                    <div class="btn-box">
                                                        <ul>
                                                            <li><input type="submit" class="btn_new_save" id="addBondInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                            <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">Cancel</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                @else
                                                <div class="form-group" style="margin:13px 0;">
                                                    <div class="btn-box">
                                                        <ul>
                                                            <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;border-radius: 7px !important;">Cancel</a></li>
                                                        </ul>
                                                    </div>

                                                </div>
                                                @endif
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                       
                        <div class="modal fade" id="exampleModalProductUpdate1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document" style="width:655px;">
                                <div class="modal-content" style="width:655px;">
                                    <div class="modal-header icon-header">
                                        <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                        <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Product</h4>
                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                    </div>
                                    <div class="modal-body" style="width: 600px;margin-left:4%;">
                                        <form action="{{ route('agent.updateStateInsuranceProductss') }}" name="productEdit" method="post" id="productEdit" enctype="multipart/form-data">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="insurance_state_product_id" id="insurance_state_product_id" value="">
                                            <input type="hidden" name="product_id" id="product_id" value="">
                                            <input type="hidden" name="industryid" id="industryid" value="">
                                            <input type="hidden" name="insuranceId" id="insuranceId" value="{{ $insurance->id }}">
                                            <input type="hidden" name="country" id="countryEditInsurance" value="">
                                            <input type="hidden" name="productIndustryName" id="productIndustryName" value="">
                                            <div class="form-group" style="margin-top:5px;">
                                                <div class="col-sm-4">
                                                    <label for="producttype">Product Type</label>
                                                </div>
                                                <div class="col-sm-8" style="margin-top:5px;">
                                                    <select class="form-control" id="producttype_edit" name="producttype_edit" disabled>
                                                        <option value="">Select Type</option>
                                                        <option value="Personal">Personal</option>
                                                        <option value="Commercial">Commercial (Business)</option>
                                                        <option value="Life">Life</option>
                                                        <option value="Health">Health</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group" style="margin-top:5px; display:none;" id="industry_div">
                                                <div class="col-sm-4">
                                                    <label for="industry_name">Industry Name</label>
                                                </div>
                                                <div class="col-sm-8" style="margin-top:5px;">
                                                    <select class="form-control" id="industryname_edit" name="industryname_edit" disabled>
                                                        <option value="">Select Industry</option>
                                                        @foreach ($industries_list as $prod1)
                                                        <option value="{{ $prod1->id }}">{{ ucwords($prod1->name) }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                    <label for="productname_edit">Product Name</label>
                                                </div>
                                                <div class="col-sm-8" style="margin-top:5px;">
                                                    <input type="text" class="form-control" id="productname_edit" name="productname_edit" placeholder="Enter Product Name" disabled>
                                                </div>
                                            </div>
                                            @if($insurance->type == 'Insurance Company Broker' || $insurance->type == 'Insurance Company Wholesaler')
                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                    <label for="product_insurance_company">Insurance Company</label>
                                                </div>
                                                <div class="col-sm-8" style="margin-top:5px;">
                                                    <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="product_insurance_company" id="product_insurance_company">
                                                        <option value="">--Select--</option>
                                                        @foreach($InsuranceCompaniesWithProducts as $ins_cmp)
                                                        <option value="{{$ins_cmp->company_name}}" data-products="{{$ins_cmp->product_ids}}">{{$ins_cmp->company_name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                    <label for="product_insurance_company_billing">Billing <span class="star-required">*</span></label>
                                                </div>
                                                <div class="col-sm-8" style="margin-top:5px;">
                                                    <select class="form-control valid" aria-required="true" name="product_insurance_company_billing" id="product_insurance_company_billing" required>
                                                        <option value="">--Select--</option>
                                                        <option value="Direct Billing">Direct Billing</option>
                                                        <option value="Agency Billing">Agency Billing</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                    <label for="product_insurance_company_commission">Commission Rate</label>
                                                </div>
                                                <div class="col-sm-4" style="margin-top:5px;">
                                                    <span class="input-symbol-percent">
                                                        <input type="text" class="form-control numeric3" onkeypress="return isNumberKey(event)" id="product_insurance_company_commission" name="product_insurance_company_commission" placeholder="Commission Rate">
                                                    </span>

                                                    <div class="numericError" style="display:none;color:red;"></div>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            @endif
                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                    <label for="product_capacity_edit">Product Capacity</label>
                                                </div>
                                                <div class="col-sm-8" style="margin-top:5px;">
                                                    <input type="text" class="form-control" id="product_capacity_edit" name="product_capacity_edit" placeholder="Enter Product Capacity" disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                    <label for="country">Country</label>
                                                </div>
                                                <div class="col-sm-8" style="margin-top:5px;">
                                                <input type="text" class="form-control" id="country_edit" name="country_edit" placeholder="Enter Product Country" disabled>
                                                    <!-- <select name="country_edit" id="country_edit" data-country="" class="form-control" placeholder="Country" disabled>
                                                        <option value="">Country</option>
                                                        @foreach (App\admin\Country::get() as $con)
                                                        <option value="{{ $con->code }}">{{ ucwords($con->code) }}</option>
                                                      
                                                        @endforeach
                                                    </select> -->
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-sm-4">
                                                    <label for="state">State :</label>
                                                </div>
                                                <div class="col-sm-8 checkallboxEdit" style="margin-top:5px;" id="checkallboxEdit">
                                                    <label for="checkAll"></label>
                                                    <input type="checkbox" checkedvalue="" checked name="checkAll" id="checkAll" class="checkAll">
                                                    <lable>check all</lable>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <!--<div class="col-sm-12">-->
                                                <div class="country_namelist_edit"></div>
                                                <!--</div>-->
                                            </div>
                                            <div class="form-group" style="margin:13px 0;">
                                                <div class="col-md-12 col-md-offset-3" style="margin-left:27%;">
                                                    <div class="row">
                                                        <div class="col-md-2" style="padding-left:0px;width:24%">
                                                            <input type="submit" class="btn_new_save updateProduct" id="updateProduct" value="Update"/>
                                                        </div>

                                                        <div class="col-md-2" style="padding-left:0px;width:24%">
                                                            <a data-dismiss="modal" class="btn btn-danger btn_new_cancel">Cancel</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--Modal -->
                        <div class="modal fade" id="Addtypeofdepartment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                            <div class="modal-dialog" role="document">

                                <div class="modal-content" style="max-width: 600px;">

                                    <div class="modal-header">

                                        <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                                        <h4 class="modal-title col-md-4" style="text-align:center;">Type of Department</h4>

                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                                        <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                        </button>

                                    </div>

                                    <div class="clearfix"></div>

                                    <div class="modal-body" style="width: 100%;">

                                        <form action="#" id="departmentForm" method="post" enctype="multipart/form-data">

                                            {{ csrf_field() }}

                                            <div class="form-group" style="display: flex;align-items: center;flex-wrap: wrap;">
                                                <div class="col-xs-11">
                                                    <input type="text" id="department_name" name="department_name" class="form-control" placeholder="Enter Type of Department" required/>
                                                </div>
                                                <div class="col-xs-1 purchase_estimate_date-asteriskdepartment_name error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                            </div>
                                           
                                            <div class="form-tab-button">
                                                <div class="btn-box">
                                                    <ul>
                                                        <li><input type="button" id="adddepartment" class="btn_new_save" name="submit" value="Save" style="padding:0px !important; width: 78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                        <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" onclick="reset_typeofcommercialbond_ajax()" style="padding:0px !important; width:78px !important; height: 26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                    </ul>
                                                </div>                                              
                                            </div>

                                        </form>

                                    </div>



                                </div>

                            </div>

                        </div>

                        <!--Modal -->
                        <div class="modal fade" id="typeofdepartment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" active>

                            <div class="modal-dialog" role="document">

                                <div class="modal-content">

                                    <div class="modal-header icon-header" style="">

                                        <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                                        <h4 class="modal-title col-md-4" style="text-align:center;">Type of Department</h4>

                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                                        <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                        </button>

                                    </div>

                                    <div class="modal-body" style="width:100%">

                                        <div class="curency curency_ref" id="div">

                                            <div class="col-md-12  col-xs-12">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered" id="sampleTable3categroy">

                                                        <thead>

                                                            <tr>
                                                                <th>Type of Department</th>
                                                            </tr>

                                                        </thead>

                                                        <tbody>
                                                            <?php

                                                            $typesofdepartmentdemo = DB::table('department')->get();

                                                            ?>
                                                            @foreach ($typesofdepartmentdemo as $curdemo)

                                                            <tr>
                                                                <td>
                                                                    <div id="cur_{{ $curdemo->id }}" class="col-md-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                                                        <div class="col-md-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">
                                                                           
                                                                            {{ $curdemo->department_name }}

                                                                            <a class="deletetypeofbondproduct" style="color:#000;" id="{{ $curdemo->id }}" data-name="{{ $curdemo->department_name }}"><span class="pull-right">

                                                                                    <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
                                                                            <span class="pull-right">
                                                                                <i class="fa fa-pencil btn btn-primary removeButton" data-id="{{$curdemo->id}}" style="padding: 6px!important; cursor: pointer;"></i>
                                                                            </span>

                                                                            <form action="" method="get" id="editInput_{{$curdemo->id}}" style="display: none;margin-top: 5px;">
                                                                                {{ csrf_field() }}
                                                                                <div class="input-container">
                                                                                    <input type="hidden" id="departmentid" name="id" value="{{ $curdemo->id }}" placeholder="Edit something...">

                                                                                    <input type="text" class="form-control" id="department_name_{{$curdemo->id}}" name="department_name" value="{{ $curdemo->department_name }}" placeholder="Edit something...">
                                                                                    <input type="submit" name="submit" class="btn_new_save updatedepartment" id="updatedepartment" data-id="{{ $curdemo->id }}" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;display: inline-block;margin-left: 15px;vertical-align: middle;">
                                                                                </div>
                                                                            </form>
                                                                        </div>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>


                                        </div>

                                        
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-xs-12">
                                            <div class="btn-box">
                                                <ul>
                                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" onclick="reset_typeofcommercialbond_ajax()" style="padding:0px !important; width:78px !important; height: 26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                </ul>
                                            </div>                                           
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                        <!--Modal position + -->
                        <div class="modal fade" id="Addposition" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding-right: 0 !important;">

                            <div class="modal-dialog" role="document">

                                <div class="modal-content" style="max-width: 600px;">

                                    <div class="modal-header">

                                        <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                                        <h4 class="modal-title col-md-4" style="text-align:center;">Type of Position</h4>

                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                                        <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                        </button>

                                    </div>

                                    <div class="clearfix"></div>

                                    <div class="modal-body" style="width: 100%;">

                                        <form action="#" method="post" name="typeofcommercialbond_ajax" id="typeofcommercialbond_ajax">

                                            {{ csrf_field() }}

                                            <div class="form-group" style="display: flex;align-items: center;flex-wrap: wrap;">
                                                <div class="col-xs-11">
                                                    <input type="text" id="position_name" name="position_name" class="form-control" placeholder="Enter Type of Position" />
                                                </div>
                                                <div class="col-xs-1 purchase_estimate_date-asteriskposition_name error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                            </div>


         
                                            <div class="form-tab-button">
                                                <div class="btn-box">
                                                    <ul>
                                                        <li><input type="button" class="btn_new_save" id="addposition" name="submit" value="Save" style="padding:0px !important; width: 78px !important; height:26px !important;border-radius: 7px !important;"></li>
                                                        <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" onclick="reset_typeofcommercialbond_ajax()" style="padding:0px !important; width:78px !important; height: 26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                    </ul>
                                                </div>                                               

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>
                        <!--Modal position - -->
                        <div class="modal fade" id="typeofposition" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" active style="padding-right: 0 !important;">

                            <div class="modal-dialog" role="document">

                                <div class="modal-content">

                                    <div class="modal-header icon-header" style="">

                                        <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                                        <h4 class="modal-title col-md-4" style="text-align:center;">Type of Position</h4>

                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                                        <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                        </button>

                                    </div>

                                    <div class="modal-body" style="width:100%">

                                        <div class="curency curency_ref" id="div">

                                            <div class="col-md-12  col-xs-12">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered" id="sampleTable3categroyposition">

                                                        <thead>

                                                            <tr>
                                                                <th>Type of Position</th>
                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            @foreach ($position as $cur)

                                                            <tr>
                                                                <td>
                                                                    <div id="cur_{{ $cur->id }}" class="col-md-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                                                        <div class="col-md-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">
                                                                            
                                                                            {{ $cur->position_name }}

                                                                            <a class="deletetypeofbond11" style="color:#000;" id="{{ $cur->id }}" data-name="{{ $cur->position_name }}"><span class="pull-right">

                                                                                    <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
                                                                            <span class="pull-right">

                                                                                <!-- <i class="fa fa-pencil btn btn-primary" onclick="openForm()" style="padding:6px!important;"></i> -->
                                                                                <i class="fa fa-pencil btn btn-primary removeButton" data-id="{{$cur->id}}" style="padding: 6px!important; cursor: pointer;"></i>
                                                                            </span>

                                                                            <form action="" method="post" name="typeofcommercialbond_ajax" id="editInput_{{$cur->id}}" style="display: none;margin-top: 5px;">
                                                                                {{ csrf_field() }}
                                                                                <div class="input-container">
                                                                                    <input type="hidden" id="positionid" name="id" value="{{ $cur->id }}" placeholder="Edit something...">

                                                                                    <input type="text" class="form-control" id="position_name_{{$cur->id}}" name="position_name" value="{{ $cur->position_name }}" placeholder="Edit something...">
                                                                                    <input type="submit" name="Save" class="btn_new_save updateposition" data-id="{{ $cur->id }}" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;display: inline-block;margin-left: 15px;vertical-align: middle;">
                                                                                </div>
                                                                            </form>

                                                                        </div>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>




                                        </div>

                                        
                                    </div>
                                    <div class="modal-footer">
                                        <div class="col-xs-12">
                                            <div class="btn-box">
                                                <ul>
                                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" onclick="reset_typeofcommercialbond_ajax()" style="padding:0px !important; width:78px !important; height: 26px !important;border-radius: 7px !important;"> Cancel</a></li>
                                                    
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>
                        <!--Modal statushistory - -->
                        <div class="modal fade" id="statushistory" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" active>

                            <div class="modal-dialog" role="document">

                                <div class="modal-content">

                                    <div class="modal-header icon-header" style="">

                                        <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                                        <h4 class="modal-title col-md-4" style="text-align:center;">History</h4>

                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                                        <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                        </button>

                                    </div>

                                    <div class="modal-body" style="width:100%">

                                        <div class="curency curency_ref" id="div">

                                            <div class="col-md-12  col-xs-12">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered" id="sampleTable3categroyposition">

                                                        <thead>

                                                            <tr>
                                                                <th>History</th>
                                                                <th>Date</th>
                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            @foreach ($statushistory as $cur)

                                                            <tr>
                                                                <td>
                                                                    <div id="cur_{{ $cur->id }}" class="col-md-12" style="border:1px solid;background:#ffff99;">

                                                                        <div class="col-md-6" style="margin-bottom:5px;margin-top:5px">

                                                                            {{ $cur->status }}

                                                                            <a class="deletetypeofbond11" style="color:#000;" id="{{ $cur->id }}" data-name="{{ $cur->status }}"><span class="pull-right">

                                                                            </a>

                                                                            <span class="pull-right">

                                                                                <!-- <i class="fa fa-pencil btn btn-primary" onclick="openForm()" style="padding:6px!important;"></i> -->

                                                                            </span>

                                                                        </div>


                                                                </td>
                                                                <td>
                                                                    <div id="cur_{{ $cur->id }}" class="col-md-12" style="border:1px solid;background:#ffff99;">

                                                                        <div class="col-md-6" style="margin-bottom:5px;margin-top:5px">

                                                                            {{ $cur->date }}

                                                                            <a class="deletetypeofbond11" style="color:#000;" id="{{ $cur->id }}" data-name="{{ $cur->date }}"><span class="pull-right">

                                                                            </a>

                                                                            <span class="pull-right">

                                                                                <!-- <i class="fa fa-pencil btn btn-primary" onclick="openForm()" style="padding:6px!important;"></i> -->

                                                                            </span>

                                                                        </div>


                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>




                                        </div>

                                        <div class="form-tab-button">
                                            <div class="btn-box">
                                                <ul>
                                                    <li>
                                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel</a>
                                                    </li>
                                                </ul>
                                            </div>

                                            

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                        <!--Modal position - -->
                        <div class="modal fade" id="history" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" active>

                            <div class="modal-dialog" role="document">

                                <div class="modal-content">

                                    <div class="modal-header icon-header" style="">

                                        <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                                        <h4 class="modal-title col-md-4" style="text-align:center;">Type of Position</h4>

                                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                                        </button>

                                    </div>

                                    <div class="modal-body" style="width:100%">

                                        <div class="curency curency_ref" id="div">

                                            <div class="col-md-12  col-xs-12">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered" id="sampleTable3categroyposition">

                                                        <thead>

                                                            <tr>
                                                                <th>Type of Position</th>
                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            @foreach ($position as $cur)

                                                            <tr>
                                                                <td>
                                                                    <div id="cur_{{ $cur->id }}" class="col-md-12" style="border:1px solid;background:#ffff99;">

                                                                        <div class="col-md-12" style="margin-bottom:5px;margin-top:5px">
                                                                            <form action="" method="post" name="typeofcommercialbond_ajax" id="editInput_{{$cur->id}}" style="display: none;">
                                                                                {{ csrf_field() }}
                                                                                <div class="input-container">



                                                                                    <input type="hidden" id="positionid" name="id" value="{{ $cur->id }}" placeholder="Edit something...">

                                                                                    <input type="text" id="position_name_{{$cur->id}}" name="position_name" value="{{ $cur->position_name }}" placeholder="Edit something...">
                                                                                    <input type="submit" name="Save" class="updateposition" data-id="{{ $cur->id }}" value="Save">
                                                                                </div>
                                                                            </form>
                                                                            {{ $cur->position_name }}

                                                                            <a class="deletetypeofbond11" style="color:#000;" id="{{ $cur->id }}" data-name="{{ $cur->position_name }}"><span class="pull-right">

                                                                                    <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
                                                                            <span class="pull-right">

                                                                                <!-- <i class="fa fa-pencil btn btn-primary" onclick="openForm()" style="padding:6px!important;"></i> -->
                                                                                <i class="fa fa-pencil btn btn-primary removeButton" data-id="{{$cur->id}}" style="padding: 6px!important; cursor: pointer;"></i>
                                                                            </span>

                                                                        </div>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>




                                        </div>

                                        <div class="form-tab-button">

                                            <div class="row">

                                                <div class="col-md-10 col-md-offset-4">

                                                    <div class="col-md-2" style="width:32%">

                                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel

                                                        </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>
                            <?php
                            $incompanyselectoption = explode(',', $insurance->type_of_insurance_company);
                            $incompanyselectoptionsub = explode(',', $insurance->sub_type_of_insurance_company);

                            ?>
                        </div>
                        <!--Modal Notes End-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
        $(document).ready(function() {
            $('#departmentForm').submit(function(event) {
                event.preventDefault();
                var isValid = true;
                
                if ($('#department_name').val().trim() === '') {
                    $('#typeofcategory_error').show();
                    isValid = false;
                } else {
                    $('#typeofcategory_error').hide();
                }

                if (isValid) {
                    // If form is valid, submit the form or perform desired actions
                    alert('Form submitted successfully!');
                    // You can replace the alert with form submission logic or AJAX call
                    // this.submit(); // Uncomment this line to submit the form
                }
            });

            $('#department_name').on('input', function() {
                if ($(this).val().trim() !== '') {
                    $('#typeofcategory_error').hide();
                }
            });
        });
    </script>
<script src="{{URL::asset('public/admincss/js/')}}/jquery.prefix-input.js"></script>
<script>
    $(document).ready(function() {
        var s5 = $("#editstateoldRepresent").select2({
            placeholder: "Slect state",
            tags: true
        });
    });
    $(document).on("change", ".numeric3", function() {

        console.log($.isNumeric($(this).val()));

        if ($(this).val() == 'NaN') {
            // alert();
            $(this).val(parseFloat($(this).val('0')).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "%");
            $(this).val('0');
        }

        if ($(this).val() != 'NaN' && $.isNumeric($(this).val())) {
            console.log($(this).val());

            var num = parseFloat($(this).val()).toFixed(2);
            if (num > 100) {
                $('.numericError').text('Commission Rate can not exceed 100%.').show();
                $('#updateProduct').prop('disabled', true);
            } else {
                $('.numericError').hide();
                $('#updateProduct').prop('disabled', false);
            }
            $(this).val(num.replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "%");
            $(this).val(num);
            $(".numeric3").val(num);
            if ($(this).val() == 'NaN') {
                // alert();
                $(this).val(parseFloat($(this).val('0')).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "%");
                $(this).val('0');
            }
        }

    });
    $(document).ready(function() {
        $('#ChangeTab li a').on('click', function() {
            var redirect_tab = $(this).attr('href');
            var avoid = '#';
            redirect_tab = redirect_tab.replace(avoid, '');
            $('#redirect_tab').val(redirect_tab);
        });
        $('#insuranceCompanyNote').on('click', function() {
            $('.NoteTitleLeft').html('{{$insurance->insuranceid}}');
            $('.NoteTitleRight').html('{{$insurance->company_name}}');
            $('#notetype_user').val('Insurance Company');
            $('#notetype_user').attr('style', 'pointer-events:none');
            $('#notetype_user').attr('readonly', 'readonly');
            $('#noteinsurancecompanyid').show();
            $('#noteinsurancecompany').val("{{$insurance->id}}");
            $('#noteinsurancecompany').attr('style', 'pointer-events:none');
            $('#noteinsurancecompany').attr('readonly', 'readonly');
            $('#moduletoredirect_note').val('insurance');
        });
        $("select#itype").change(function() {

            var selectedCountry = $(this).children("option:selected").val();

            var color = $("option:selected", this).attr("class");
            $("#itype").attr("class", "form-control " + color);
            var val = $(this).val();
            if (val == 'Denied') {
                $('.reason_denied').show();
            } else {
                $('.reason_denied').hide();
            }
        });
        $("select#application_status").change(function () {
    var selectedCountry = $(this).children("option:selected").val(); // Get selected option value

    var color = $("option:selected", this).attr("class"); // Get selected option's class
    $(this).attr("class", "form-control " + color); // Update class of the select element

    $('#itype').val(selectedCountry); // Set the value of the #itype input field
});

    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#addRatingForm').validate({
            rules: {
                ins_rating_company: {
                    required: true
                },
                ins_as_of_rating: {
                    required: true
                }
            },
            messages: {
                ins_rating_company: {
                    required: "This field is required."
                },
                ins_as_of_rating: {
                    required: "This field is required."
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
            }
        });
        $('#productEdit').validate({
            rules: {
                product_insurance_company_billing: {
                    required: true
                }
            },
            messages: {
                product_insurance_company_billing: {
                    required: "This field is required."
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
            }
        });
        $('#AddConversation').validate({
            rules: {
                conrelatedname: {
                    required: true
                },
               
            },
            messages: {
                conrelatedname: {
                    required: "This field is required."
                },
               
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
            }
        });
        $('#editRatingForm').validate({
            rules: {
                edit_rating_company: {
                    required: true
                },
                edit_as_of_rating: {
                    required: true
                }
            },
            messages: {
                edit_rating_company: {
                    required: "This field is required."
                },
                edit_as_of_rating: {
                    required: "This field is required."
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
            }
        });
        $('#addQuestionForm').validate({
            rules: {
                ins_question: {
                    required: true
                }
            },
            messages: {
                ins_question: {
                    required: "This field is required."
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
            }
        });
        $('#editQuestionForm').validate({
            rules: {
                edit_question: {
                    required: true
                }
            },
            messages: {
                edit_question: {
                    required: "This field is required."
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
            }
        });
        $('#addCommissionForm').validate({
            rules: {
                commission_insurance_company: {
                    required: true
                },
                commission_type_of_billing: {
                    required: true
                },
                ins_commission_rate: {
                    required: true
                }
            },
            messages: {
                commission_insurance_company: {
                    required: "This field is required."
                },
                commission_type_of_billing: {
                    required: "This field is required."
                },
                ins_commission_rate: {
                    required: "This field is required."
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
            }
        });
        $('#editCommissionForm').validate({
            rules: {
                edit_commission_insurance_company: {
                    required: true
                },
                edit_commission_type_of_billing: {
                    required: true
                },
                edit_ins_commission_rate: {
                    required: true
                }
            },
            messages: {
                edit_commission_insurance_company: {
                    required: "This field is required."
                },
                edit_commission_type_of_billing: {
                    required: "This field is required."
                },
                edit_ins_commission_rate: {
                    required: "This field is required."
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
            }
        });
        $('#editBondForm').validate({
            rules: {
                commission_rate: {
                    required: true
                }
            },
            messages: {
                commission_rate: {
                    required: "This field is required."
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
            }
        });
        $("#rating_company_website").keyup(function(e) {
            var oldvalue = $(this).val();
            var field = this;
            if (field.value.indexOf('http://') === -1 &&
                field.value.indexOf('https://') === -1) {
                $(field).val('http://');
            }
        });
        $("#website").keyup(function(e) {
            var oldvalue = $(this).val();
            var field = this;
            if (field.value.indexOf('http://') === -1 &&
                field.value.indexOf('https://') === -1) {
                $(field).val('http://');
            }
        });
        $('#ajax3').validate({
            rules: {
                rating_company_name: {
                    required: true
                },
                rating_company_website: {
                    required: true,
                    url: true
                }
            },
            messages: {
                rating_company_name: {
                    required: "This field is required."
                },
                rating_company_website: {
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
            }
        });
        $('#ajax4').validate({
            rules: {
                requirement: {
                    required: true
                }
            },
            messages: {
                requirement: {
                    required: "This field is required."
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
            }
        });
        $('#AddLicenseForm').validate({
            rules: {
                license_country: {
                    required: true
                },
                license_state: {
                    required: true
                },
            },
            messages: {
                license_country: {
                    required: "This field is required."
                },
                license_state: {
                    required: "This field is required."
                },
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
            }
        });
        $('#EditLicenseForm').validate({
            rules: {
                edit_state: {
                    required: true
                },
                edit_license_no: {
                    // required: true
                }
            },
            messages: {
                edit_state: {
                    required: "This field is required."
                },
                edit_license_no: {
                    required: "This field is required."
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
            }
        });
        $('#editInsurance').validate({ // initialize the plugin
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
                        var id = $('#adminformId').val();
                        if (email != '') {
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                }
                            });
                            $.ajax({
                                type: "POST",
                                url: "{{ route('insurance.emailValidation') }}",
                                data: {
                                    email: email,
                                    id: id,
                                },
                                dataType: "json",
                                success: function(result, status, xhr) {
                                    if (result['email'] === email) {
                                        $('.emailError').text(
                                                'The email has already been taken.')
                                            .show();
                                        $(':button[type="submit"]').prop('disabled',
                                            true);
                                    } else {
                                        $('.emailError').text('').hide();
                                        $(':button[type="submit"]').prop('disabled',
                                            false);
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
                application_through_link: {
                    url: true,
                }
            },
            messages: {
                itype: {
                    required: "This field is required"
                },
                company_name: {
                    required: "This field is required.",
                },
                type_of_insurance_company: {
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
                },
                application_through_link: {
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
        $('input').on('change', function() {
            var input = $(this).val();
            var name = $(this).attr('name');
            if (input) {
                if (name == 'city' || name == 'zip') {
                    var city = $('#city').val();
                    var state = $('#state').val();
                    var zip = $('#zip').val();
                    if (city !== '' && state !== '' && zip !== '') {
                        $(this).parent().parent().parent().parent().find('.Req_S').hide();
                    } else {
                        $(this).parent().parent().parent().parent().find('.Req_S').show();
                    }
                } else if (name == 'telephone1' || name == 'ext1') {
                    var telephone1 = $('#telephone1').val();
                    var telephone_type1 = $('#telephone_type1').val();
                    var ext1 = $('#ext1').val();
                    if (telephone_type1 == 'Office') {
                        if (telephone1 !== '' && telephone_type1 !== '') {
                            $(this).parent().parent().parent().parent().find('.Req_S').hide();
                        } else {
                            $(this).parent().parent().parent().parent().find('.Req_S').show();
                        }
                    } else {
                        if (telephone1 !== '' && telephone_type1 !== '') {
                            $(this).parent().parent().parent().parent().find('.Req_S').hide();
                        } else {
                            $(this).parent().parent().parent().parent().find('.Req_S').show();
                        }
                    }
                } else {
                    $(this).parent().parent().find('.Req_S').hide();
                }
            } else {
                if (name == 'city' || name == 'zip' || name == 'telephone1') {
                    $(this).parent().parent().parent().parent().find('.Req_S').show();
                } else {
                    $(this).parent().parent().find('.Req_S').show();
                }
            }
        });
        $('textarea').on('change', function() {
            var input = $(this).val();
            if (input) {
                $(this).parent().parent().find('.Req_S').hide();
            } else {
                $(this).parent().parent().find('.Req_S').show();
            }
        });
        $('select').on('change', function() {
            var input = $(this).val();
            var name = $(this).attr('name');
            if (input) {
                if (name == 'state') {
                    var city = $('#city').val();
                    var state = $('#state').val();
                    var zip = $('#zip').val();
                    if (city !== '' && state !== '' && zip !== '') {
                        $(this).parent().parent().parent().parent().find('.Req_S').hide();
                    }
                } else if (name == 'telephone_type1') {
                    var telephone1 = $('#telephone1').val();
                    var telephone_type1 = $('#telephone_type1').val();
                    if (telephone_type1 == 'Office') {
                        if (telephone1 !== '' && telephone_type1 !== '') {
                            $(this).parent().parent().parent().parent().find('.Req_S').hide();
                        } else {
                            $(this).parent().parent().parent().parent().find('.Req_S').show();
                        }
                    } else {
                        if (telephone1 !== '' && telephone_type1 !== '') {
                            $(this).parent().parent().parent().parent().find('.Req_S').hide();
                        } else {
                            $(this).parent().parent().parent().parent().find('.Req_S').show();
                        }
                    }
                } else {
                    $(this).parent().parent().find('.Req_S').hide();
                }
            } else {
                if (name == 'state' || name == 'telephone_type1') {
                    $(this).parent().parent().parent().parent().find('.Req_S').show();
                } else {
                    $(this).parent().parent().find('.Req_S').show();
                }
            }
        });
    });
</script>
<script>
    window.pressedfed_file = function() {
        var b = document.getElementById('application_document');
        if (b.value == "") {
            tax_fed_file12.innerHTML = "Choose file";
            $("#photo_file1").html('Choose file');
        } else {
            var theSplit = b.value.split('\\');
            $("#photo_file1").html(theSplit[theSplit.length - 1]);
        }
    };
    $(document).ready(function() {
        $('.select2').select2();
        $('.datepicker').datepicker();

        $('#application_status').on('change', function() {
            var val = $(this).val();
            if (val == 'Hold By DMI' || val == 'Denied' || val == 'Hold by Ins Co') {
                $('.reason_hold_reject').show();
            } else {
                $('.reason_hold_reject').hide();
            }
        });
        $('#application_through').on('change', function() {
            var val = $(this).val();
            if (val) {
                if (val == 'Email Submission') {
                    $('.paper_submission').hide();
                    $('#application_through_link').show();
                    $('#application_through_link').attr('placeholder', 'Enter Email');
                    $('.other_submission').hide();
                } else if (val == 'Online Submission') {
                    $('.paper_submission').hide();
                    $('#application_through_link').show();
                    $('#application_through_link').attr('placeholder', 'Enter URL');
                    $('.other_submission').hide();
                } else if (val == 'Other') {
                    $('.other_submission').show();
                    $('.paper_submission').show();
                    $('#application_through_link').hide();
                } else {
                    $('#application_through_link').hide();
                    $('.paper_submission').show();
                    $('.other_submission').hide();
                }
            }
        });
    });
    $(document).on("click", ".exampleModalProduct1", function() {
        var productId = $(this).data('id');
        var productName = $(this).data('productname');
        var productCapacity = $(this).data('productcapacity');
        var productCountry = $(this).data('countryname');
        var productIndustryId = $(this).data('industryid');
        var insuranceId = $("#iid").val();
        var productIndustryName = $(this).data('industryname');
        var productType = $(this).data('producttype');
        var productInsuranceCompany = $(this).data('productinsurancecompany');
        var productBilling = $(this).data('billing');
        var productCommission = $(this).data('commissionrate');
        // console.log(productInsuranceCompany);
        $(".modal-body #producttype_edit").val(productType);
        $(".modal-body #productname_edit").val(productName);
        $(".modal-body #country_edit").val(productCountry);
        /* alert(productCountry); */
        // $(".modal-body #product_insurance_company").select2('val',productInsuranceCompany);

        $.each($("#product_insurance_company option"), function() {
            var insurance_name = $(this).val();
            if (insurance_name) {
                var product_ids = $(this).attr('data-products');

                var product_id_array = $.map(product_ids.split(','), Number);

                if (Array.isArray(product_id_array) && jQuery.inArray(productId, product_id_array) !== -1) {
                    console.log('show');
                    $(this).prop('disabled', false);
                    // productId is in the product_ids array, so don't hide the option
                } else {
                    console.log('hide');
                    // productId is not in the product_ids array, so hide the option
                    $(this).prop('disabled', true);
                }
            }
            $('.modal-body #product_insurance_company').select2();

        });
        $(".modal-body #product_insurance_company").val(productInsuranceCompany).trigger('change');
        $(".modal-body #product_insurance_company_billing").val(productBilling);
        $(".modal-body #product_insurance_company_commission").val(productCommission);
        $(".modal-body #product_capacity_edit").val(productCapacity);
        $(".modal-body #country_edit").val(productCountry);
        $(".modal-body #product_id").val(productId);
        $(".modal-body #industryid").val(productIndustryId);
        $(".modal-body #countryEditInsurance").val(productCountry);
        $(".modal-body #productIndustryName").val(productIndustryName);

    });

    $(document).on('click', '.exampleModalProduct1', function() {
        var country_name = $(this).data('countryname');
        var productId = $(this).data('id');
        // var insuranceId = $("#iid").val();
        var insuranceId = '{{ $insurance->id }}';
        $.ajax({
            url: "{{ route('stateNameEditInsurance') }}",
            mehtod: "get",
            data: {
                country_name: country_name,
                productId: productId,
                insuranceId: insuranceId,
            },
            success: function(data) {
                $('.country_namelist_edit').empty();
                $('#checkallboxEdit').show();
                $('.country_namelist_edit').append(data.statecount);
                
            }
        })
    });
    $("#addProductInfo").click(function(e) {
        var group = $('input[name="insustates[]"]');
        var form_submit = false;
        group.each(function(element, index) {
            console.log(index);
            console.log(index.value);
            if (index.value != "") {
                form_submit = true;
            }
        }); 
        if (form_submit == false) {
            alert('Please check atleast one Bond.');
            e.preventDefault(e);
        }
    });
    $("#addBondInfo").click(function(e) {
        var group = $('input[name="insurance_bond_id[]"]:checked');
        var form_submit = false;
        group.each(function(element, index) {
            console.log(index);
            console.log(index.value);
            if (index.value != "") {
                form_submit = true;
            }
        });
        if (form_submit == false) {
            alert('Please check atleast one bond of commission.');
            e.preventDefault(e);
        }
    });
    $("#addhelthInfo").click(function(e) {
        var group = $('input[name="insurance_helth_id[]"]:checked');
        var form_submit = false;
        group.each(function(element, index) {
            console.log(index);
            console.log(index.value);
            if (index.value != "") {
                form_submit = true;
            }
        });
        if (form_submit == false) {
            alert('Please check atleast one bond of commission.');
            e.preventDefault(e);
        }
    });

    function checkState(productId) {
        var states = $('#show_state' + productId).attr('data-content');
        if (states == '-') {
            alert('Please select state first');
            $(this).attr('checked', false);
            event.target.checked = false
        }
    }

    function saveProductState(productId, countryName, insuranceId, productType, industryId) {

        var checked = [];
        $("input[name='states[" + productId + "][]']:checked").each(function() {
            checked.push($(this).val());
        });

        if (checked.length === 0) {
            alert("Please check atleast one state");
            return false;
        } else {
            var states = checked.join(', ').toString();
            $('#product_states' + productId).val(states);
            $('#show_state' + productId).attr('data-content', states);
            $('#insurance_product_id' + productId).removeAttr('disabled');
            $('#insurance_product_id' + productId).prop("checked", true);
            if (states != null) {
                $('#insurance_product_id' + productId).removeAttr('disabled');
            }
            $("#saveProductSave" + productId).modal('hide');
        }
    }
    $('.checkAll').change(function() {
        console.log('fdg');
        if (this.checked) {
            $(".country_namelist_edit input[type=checkbox]").prop('checked', $(this).prop('checked'));
        }
        if (!this.checked) {
            $(".country_namelist_edit input[type=checkbox]").prop("checked", false);
        }
        $('.checkAll').val(this.checked);
    });
    $(document).ready(function() {
        // Obtain hash value from the url
        var hash = window.location.hash;
        //  console.log(hash);
        // Try to find a nav-tabs with the hash
        var hashNavLink = $('.nav-tabs[href="' + hash + '"]');
        if (hash.split('#')[1] == '3') {
            $('#1').removeClass('active');
            $('#3').addClass('active');
        }
        if (hash.split('#')[1] == '10') {
            $('#1').removeClass('active');
            $('#10').addClass('active');
        }
        // If there is no link with the hash, take default link
        if (hashNavLink.length === 0) {
            hashNavLink = $('.nav-tabs[href="#1"]');
        }

        hashNavLink.addClass('active');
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
<script>
    $(document).ready(function() {
        $('[data-toggle="popover"]').popover();
    });
</script>
<script>
    $("#navClick li").click(function() {
        $('.navActive').removeClass('active in');
        var activeClass = $(this).attr('data-id');
        //    console.log(activeClass);
        $('#' + activeClass + '1').addClass('active in');
    });
    $("#tabbed").tabs();
    $("input.tab-check").change(function() {
        $("a[href='#" + this.value + "1']").parent().toggle();
        $("a[href='#" + this.value + "1']").parent().removeClass('active');
        $('#' + this.value + '1').removeClass('active in');
        //    $("a[href='#" + this.value + "1']").removeClass('active');
        //    $("#" + this.value).toggle();
    });

    //$("#telephone1").mask("(999) 999-9999");
    //$("#telephone2").mask("(999) 999-9999");
    //$("#ext1").mask("99999");
    //$("#ext2").mask("99999");
    //$("#zip").mask("99999");
    $("#cont_telephone_number1").mask("(999) 999-9999");
    $("#cont_telephone_number2").mask("(999) 999-9999");

    // $("#cont_telephone_ext1").mask("99999");
    // $("#cont_telephone_ext2").mask("99999");
</script>

<script>
    $(document).ready(function() {
        var id = $(".countryId").val();
        if (id == 'USA') {
            $(".phone").mask("(999)-999-9999");
            $("#telephone1").mask("(999)-999-9999");
            $("#telephone2").mask("(999)-999-9999");
            $("#fax").mask("(999)-999-9999");
            $("#zip").mask("99999");
            $("#paper_submission_zip").mask("99999");
        } else if (id == 'IND') {
            $("#telephone1").mask("99999 99999");
            $("#telephone2").mask("99999 99999");
            $("#fax").mask("99999 99999");
            $("#zip").mask("999999");
            $("#paper_submission_zip").mask("999999");
        }


        var id3 = $('#telephone_type2').val();
        if (id3 == 'Office') {
            document.getElementById('ext2').removeAttribute('readonly');
            $('#ext2').val();
        } else {
            document.getElementById('ext2').readOnly = true;
            $('#ext2').val('');
        }



        var id2 = $('#telephone_type1').val();
        if (id2 == 'Office') {
            document.getElementById('ext1').removeAttribute('readonly');
            $('#ext1').val();
        } else {
            document.getElementById('ext1').readOnly = true;
            $('#ext1').val('');
        }

        $('#edit_direct_call_type').change(function() {
            var val = $(this).val();
            if (val == 'Office') {
                $('#edit_ext').removeAttr('readonly');
            } else {
                $('#edit_ext').val('');
                $('#edit_ext').attr('readonly', 'readonly');
            }
        });

        $('#edit_direct_call_type1').change(function() {
            var val = $(this).val();
            if (val == 'Office') {
                $('#edit_ext1').removeAttr('readonly');
            } else {
                $('#edit_ext1').val('');
                $('#edit_ext1').attr('readonly', 'readonly');
            }
        });

        $('#ins_direct_call_type').change(function() {
            var val = $(this).val();
            if (val == 'Office') {
                $('#ins_ext').removeAttr('readonly');
            } else {
                $('#ins_ext').val('');
                $('#ins_ext').attr('readonly', 'readonly');
            }
        });

        $('#ins_direct_call_type1').change(function() {
            var val = $(this).val();
            if (val == 'Office') {
                $('#ins_ext1').removeAttr('readonly');
            } else {
                $('#ins_ext1').val('');
                $('#ins_ext1').attr('readonly', 'readonly');
            }
        });




        $(document).on('change', '.countryId', function() {
            var id = $(this).val();
            if (id == 'USA') {
                $(".phone").mask("(999)-999-9999");
                $("#telephone1").mask("(999)-999-9999");
                $("#telephone2").mask("(999)-999-9999");
                $("#fax").mask("(999)-999-9999");
                $("#zip").mask("99999");
            } else if (id == 'IND') {
                $("#telephone1").mask("99999 99999");
                $("#telephone2").mask("99999 99999");
                $("#fax").mask("999 999 9999");
                $("#zip").mask("999999");
            }
        });
    });
    var dat2 = $('#ext1').val();
    $('#telephone_type1').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('ext1').removeAttribute('readonly');
            $('#ext1').val();
        } else {
            document.getElementById('ext1').readOnly = true;
            $('#ext1').val('');
        }
    })
</script>
<script>
    var dat2 = $('#ext2').val();
    $('#telephone_type2').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('ext2').removeAttribute('readonly');
            $('#ext2').val();
        } else {
            document.getElementById('ext2').readOnly = true;
            $('#ext2').val('');
        }
    })
</script>

<script>
    var dat2 = $('#cont_telephone_ext1').val();
    $('#cont_telephone_type1').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('cont_telephone_ext1').removeAttribute('readonly');
            $('#cont_telephone_ext1').val();
        } else {
            document.getElementById('cont_telephone_ext1').readOnly = true;
            $('#cont_telephone_ext1').val('');
        }
    })
</script>
<script>
    var dat2 = $('#cont_telephone_ext2').val();
    $('#cont_telephone_type2').on('change', function() {
        if (this.value == 'Office') {
            document.getElementById('cont_telephone_ext2').removeAttribute('readonly');
            $('#cont_telephone_ext2').val();
        } else {
            document.getElementById('cont_telephone_ext2').readOnly = true;
            $('#cont_telephone_ext2').val('');
        }
    })
</script>

<script type="text/javascript">
    $(document).ready(function() {
        var maxField = 5;
        //Input fields increment limitation
        var addButton = $('#add_row1');
        //Add button selector
        var wrapper = $('.comm_tabs_main');
        //Input field wrapper
        var fieldHTML =
            "<div class='comm_tabs'><div class='comm_tab comm_state_main'><select name='' id='' class='form-control' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='comm_tab comm_type'><input type='text' class='form-control-insu' placeholder='Type of Bond'></div><div class='comm_tab comm_obilgee_name'><input type='text' class='form-control-insu' placeholder='Obilgee Name'></div><div class='comm_tab comm_commission'><input type='text' class='form-control-insu' placeholder='Commission Rate'></div><div class='comm_remove'><button type='button' id='delete_row1' class='comm_removebtn btn-danger'>Remove</button></div>";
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
        });
        $(wrapper).on('click', '#delete_row1', function(e) {
            //Once remove button is clicked
            e.preventDefault();
            $(this).parent().parent('div').remove();
            //Remove field html
            // $(this).parent().parent('div').remove();
            x--;
            //Decrement field counter
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        var $star_rating = $('.star-rating .fa');

        var SetRatingStar = function() {
            return $star_rating.each(function() {
                if (parseInt($star_rating.siblings('input.rating-value').val()) >= parseInt($(this).data('rating'))) {
                    return $(this).removeClass('fa-star-o').addClass('fa-star');
                } else {
                    return $(this).removeClass('fa-star').addClass('fa-star-o');
                }
            });
        }
        var $star_rating2 = $('.star-rating2 .fa');

        var SetRatingStar2 = function() {
            return $star_rating2.each(function() {
                if (parseInt($star_rating2.siblings('input.rating-value2').val()) >= parseInt($(this).data('rating'))) {
                    return $(this).removeClass('fa-star-o').addClass('fa-star');
                } else {
                    return $(this).removeClass('fa-star').addClass('fa-star-o');
                }
            });
        }

        $star_rating.on('click', function() {
            $star_rating.siblings('input.rating-value').val($(this).data('rating'));
            return SetRatingStar();
        });

        $star_rating2.on('click', function() {
            $star_rating2.siblings('input.rating-value2').val($(this).data('rating'));
            return SetRatingStar2();
        });

        SetRatingStar();
        SetRatingStar2();
        $(document).ready(function() {

        });
        var maxField = 15;
        //Input fields increment limitation
        var addButton = $('#add_row2');
        //Add button selector
        var wrapper = $('.continfo_tabs_main');
        //Input field wrapper
        var fieldHTML =
            "<div class='continfo_tabs'><div class='continfo_tab continfo_name'><label>Name</label><input type='text' class='form-control-insu' placeholder='Name'></div><div class='continfo_tab continfo_department'><label>Department</label><input type='text' class='form-control-insu' placeholder='Department'></div><div class='continfo_tab continfo_position'><label>Position</label><input type='text' class='form-control-insu' placeholder='Position'></div><div class='continfo_tab continfo_telephone'><label>Telephone</label><input type='text' class='form-control-insu' placeholder='Telephone'></div><div class='continfo_tab continfo_direct_call'><label>Direct Call</label><input type='text' class='form-control-insu' placeholder='Direct Call'></div><div class='continfo_tab continfo_cellphone'><label>Cell Phone</label><input type='text' class='form-control-insu' placeholder='Cell Phone'></div><div class='continfo_view'><a class='btn_continfo_view btn-view-edit' href='#'><i class='fa fa-edit'></i></a></div><div class='continfo_edit'><a class='btn_continfo_edit btn-delete' href='#'><i class='fa fa-trash'></i></a></div><div class='continfo_remove'><button type='button' id='delete_row2' class='continfo_removebtn btn-danger'><i class='fa fa-minus' aria-hidden='true'></i></button></div><div class='continfo_tab continfo_email'><label>Email</label><input type='text' class='form-control-insu' placeholder='Email'></div><div class='continfo_tab continfo_notes'><label>Notes</label><input type='text' class='form-control-insu' placeholder='Notes'></div></div>";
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
        });
        $(wrapper).on('click', '#delete_row2', function(e) {
            //Once remove button is clicked
            e.preventDefault();
            $(this).parent().parent('div').remove();
            //Remove field html
            // $(this).parent().parent('div').remove();
            x--;
            //Decrement field counter
        });
    });
</script>
<script>
    function getConvrsationsheet(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $.ajax({
            type: "post",
            url: "{{ route('editcoversationsheet') }}",
            data: {
                id: id
            },
            success: function(data) {
                
                var conversationData = data[0];
                $('#con_day').val(conversationData['day']);
                $('#con_time').val(conversationData['time']);
                $("#type_user_edit_conversation option[value='" + conversationData['type_user'] + "']").prop("selected", true);
                $("#conrelatedname_edit_conversation option[value='" + conversationData['conrelatedname'] + "']").prop("selected", true);
                $('#condescription_edit').val(conversationData['condescription']);
                $('#connotes_edit').val(conversationData['connotes']);
                $('#connotes_id').val(conversationData['id']);
                $('#editemployeeuserid').val(conversationData['employeeuserid']);
                $('#editinsurancecompanyid').val(conversationData['insurancecompanyid']);
                $('#editcustomerid').val(conversationData['customerid']);
                $('#editagentbrokerid').val(conversationData['agentbrokerid']);
                $('#employeeuserid').val(conversationData['employeeuserid']);
                $('#edittype_user_edit_conversation').val(conversationData['type_user']);
                $("#type_user_edit_conversation").trigger('change');
                setTimeout(function() {

                    $("#employeeuserid option[value='" + conversationData['employeeuserid'] + "']").prop("selected", true);
                }, 1000);

                $('#myModalcustomershseetedit').modal('show');
                
            }
        });
    }

    function getConvrsationsheetData(id) {
        if (confirm('Are you sure, You want to delete this record')) {
            event.preventDefault();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            let url = "{{ route('deletecoversationsheet_ico1', ['id' => ':id']) }}";
            url = url.replace(":id", id);
            $.ajax({
                type: "post",
                url: url,
                data: {
                    id: id
                },
                success: function(data) {
                    location.reload();
                }
            });
        } else {
            event.preventDefault();
        }
    }

    $('.close-btn').click(function(e) {

        $('.close-modal').hide();
        e.preventDefault();
    });

    function getNotesheet(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editnotesheet') }}",
            data: {
                id: id
            },
            success: function(data) {
                //                console.log(data);return;
                var date = data['creattiondate'].split('-');
                var note_date = date[1] + '/' + date[2] + '/' + date[0];
                $('#note_date').val(note_date);
                $('#note_day').val(data['noteday']);
                $('#note_time').val(data['notetime']);
                $("#note_type_user_edit option[value='" + data['notetype_user'] + "']").prop("selected",
                    true);
                $("#note_relatedname_edit option[value='" + data['noterelated'] + "']").prop("selected",
                    true);
                $('#types_of_notes_edit').val(data['notes']);
                $('#editnotesrelatedcat').val(data['notesrelatedcat']);
                $('#edit_notes_id').val(data['id']);
                $('#editnoteemployeeuserid').val(data['noteemployeeuserid']);
                $('#editnoteinsurancecompanyid').val(data['noteinsurancecompanyid']);
                $('#editnotecustomerid').val(data['notecustomerid']);
                $('#editnoteagentbrokerid').val(data['noteagentbrokerid']);
                $('#editnote_type_user_edit').val(data['notetype_user']);
                $("#note_type_user_edit").trigger('change');
                //                    setTimeout( function(){ 
                //                        
                //                        $("#clientidseditsubjectnote option[value='"+data['clientids']+"']").prop("selected", true);
                //                    }  , 1000 );
                $('#myModalnotesedit').modal('show');
            }
        });
    }
    $('.close-btn').click(function(e) {

        $('.close-modal').hide();
        e.preventDefault();
    });
</script>

<script>
    $(document).on('click', '.deleteratingcompany', function() {
        var id = $(this).attr('id');
        var name = $(this).attr('data-name');
        if (confirm("Are you sure you want to Delete this data?")) {
            $.ajax({
                url: "{{route('removeratingcompany')}}",
                mehtod: "get",
                data: {
                    id: id
                },
                success: function(data) {
                    alert(data);
                    $('#deleteRatingCompanyModal').modal('hide');
                    $("#ins_rating_company option[value='" + name + "']").detach();
                }
            })
        } else {
            return false;
        }
    });

    $("#addLicenseInfo").on('click', function() {
        var valid = $('#AddLicenseForm').valid();
        if (valid) {
            var ins_id = $('#adminformId').val();
            var country = $('#license_country').val();
            var state = $('#license_state').val();
            var license_no = $('#license_no').val();

            if (country == null || state == null || license_no == '') {
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('insurance.agentaddInsLicenseInfos') }}",
                    type: "post",
                    data: {
                        country: country,
                        state: state,
                        license_no: license_no,
                        id: ins_id,
                    },
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "License added successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=5&active=licence';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });
                    }
                });
            }
        }
    });
    
    $("#addLicenseInfoagreem").on('click', function() {

        var ins_id = $('#adminformId').val();
        var youneedagreement = $('#youneedagreement').val();

        var producerid = $('#producerid').val();
         
        
        var effective_da = $('#effective_dateagree').val();

         if (youneedagreement == null || producerid == null) {
            alert('This field is required');
            return false;
        } else { 
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('agent.addInsLicenseInfo2') }}",
                type: "post",
                data: {
                    youneedagreement: youneedagreement,
                    producerid: producerid,
                    effective_da: effective_da,
                    ins_id: ins_id,
                },
                success: function(response) {
                    window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=5&active=Agreement';
                }
            });
        }

    });

    $('#ins_direct_call').mask('(999) 999-9999');
    $('#ins_direct_call1').mask('(999) 999-9999');
    $('#addContactInfo').click(function() {
        var ins_id = $('#adminformId').val();
        var typename = $('#ins_typename').val();
        var fname = $('#ins_fname').val();
        var mname = $('#ins_mname').val();
        var lname = $('#ins_lname').val();
        var name = typename + ' ' + $('#ins_fname').val() + ' ' + $('#ins_mname').val() + ' ' + $('#ins_lname').val();
        var department = $('#ins_department').val();
        var email = $('#ins_email').val();
        var position = $('#ins_position').val();
        var notes = $('#ins_notes').val();
        var direct_call = $('#ins_direct_call').val();
        var direct_call_type = $('#ins_direct_call_type').val();
        var facebook = $('#ins_facebook_id').val();
        var linkedin = $('#ins_linkedin_id').val();
        var twitter = $('#ins_twitter_id').val();
        var ext = $('#ins_ext').val();
        var direct_call1 = $('#ins_direct_call1').val();
        var direct_call_type1 = $('#ins_direct_call_type1').val();
        var ext1 = $('#ins_ext1').val();
        if (typename == null || fname == null || fname == "" || mname == null || lname == null || lname == "") {
            alert("Please Fill Name Required Field");
            return false;
        } 
        if (direct_call == null || direct_call == "" || direct_call_type == null || direct_call_type == "") {
            alert("Please Fill Telephone Required Field");
            return false;
        }
        if ( email == null || email == "") {
            alert("Please Fill Email Required Field");
            return false;
        }
         else {
            if (direct_call_type == 'Office') {
                if (ext == null || ext == "") {
                    alert("Please Fill Telephone Required Field");
                    return false;
                }
            }
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('agent.addInsContactInfo2') }}",
                type: "post",
                data: {
                    typename: typename,
                    fname: fname,
                    mname: mname,
                    lname: lname,
                    name: name,
                    department: department,
                    email: email,
                    position: position,
                    notes: notes,
                    direct_call: direct_call,
                    direct_call_type: direct_call_type,
                    facebook: facebook,
                    linkedin: linkedin,
                    twitter: twitter,
                    ext: ext,
                    direct_call1: direct_call1,
                    direct_call_type1: direct_call_type1,
                    ext1: ext1,
                    id: ins_id,
                },
                // dataType: "json",
                success: function(response) {
                    $('#addContact').modal('hide');
                    // location.reload();
                    //                    console.log(response);return;
                    if (response['data'] === true) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Contact added successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=2';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });

                    }

                }
            });
        }
    });


    $('#addQuestionInfo').click(function() {
        var valid = $('#addQuestionForm').valid();
        if (valid) {
            var ins_id = $('#adminformId').val();
            var question = $('#ins_question').val();
            var answer = $('#answer').val();
            if (question == null || question == '') {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('agent.addInsQuestionInfo2') }}",
                    type: "post",
                    data: {
                        question: question,
                        id: ins_id,
                        answer: answer,
                    },
                    // dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Question added successfully"
                            },
                            success: function(response) {

                                $('#questionclass').addClass('active');
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=9&question=1';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });

                    }
                });
            }
        }
    });
    $('#addtasktodoInfo').click(function() {
        var valid = $('#addtasktodoForm').valid();
        if (valid) {
            var ins_id = $('#adminformId').val();
            var ins_tasktodo = $('#ins_tasktodo').val();
            var ins_note = $('#ins_note').val();
            var ins_status = $('#ins_status').val();
            var ins_Norequire = $('#ins_Norequire').val();
            if (ins_tasktodo == null || ins_tasktodo == '') {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('agent.addInsTasktodoInfo2') }}",
                    type: "post",
                    data: {
                        ins_tasktodo: ins_tasktodo,
                        id: ins_id,
                        ins_note: ins_note,
                        ins_status: ins_status,
                        ins_Norequire: ins_Norequire,
                    },
                    // dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Taks to Do added successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=9&question=4';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });

                    }
                });
            }
        }
    });
    $('#addQuestionInfoup').click(function() {
        var valid = $('#addQuestionFormup').valid();
        if (valid) {
            var ins_id = $('#adminformId').val();
            var date = $('#date').val();
            var time = $('#time').val();
            var whom = $('#whom').val();
            var subject = $('#subject').val();
            var result = $('#result').val();
            var particulars = $('#particulars').val();

            if (whom == null || whom == '') {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('agent.addInsQuestionInfoup2') }}",
                    type: "post",
                    data: {
                        date: date,
                        id: ins_id,
                        time: time,
                        whom: whom,
                        subject: subject,
                        result: result,
                        particulars: particulars,
                    },
                    // dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Follow up added successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=9&question=2';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });

                    }
                });
            }
        }
    });

    $('#addCommissionInfo').click(function() {
        var valid = $('#addCommissionForm').valid();
        if (valid) {
            var ins_id = $('#adminformId').val();
            var commission_insurance_company = $('#commission_insurance_company').val();
            var commission_type_of_billing = $('#commission_type_of_billing').val();
            var ins_commission_rate = $('#ins_commission_rate').val();
            var commission_note = $('#commission_note').val();
            var commission_state = $('#stateoldRepresent').val();
            if (commission_insurance_company == null || commission_insurance_company == '') {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('insurance.addInsCommissionInfo') }}",
                    type: "post",
                    data: {
                        commission_insurance_company: commission_insurance_company,
                        commission_type_of_billing: commission_type_of_billing,
                        ins_commission_rate: ins_commission_rate,
                        commission_note: commission_note,
                        commission_state: commission_state,
                        id: ins_id,
                    },
                    // dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Commission added successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=11';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });

                    }
                });
            }
        }
    });
    $('.modalRatingCompany').click(function() {

        $.ajax({
            url: "{{ route('minus-ratingcompany') }}",
            type: 'get',
            dataType: "html",
            success: function(response) {

                //                    console.log(response);
                // Add response in Modal body
                $('#minus-ratingcompany-model-body').html(response);

                // Display Modal
                $('#deleteRatingCompanyModal').modal('show');
            }
        });
    });
    $('#addRatingInfo').click(function() {
        var valid_check = $('#addRatingForm').valid();
        if (valid_check) {
            var ins_id = $('#adminformId').val();
            var rating_company = $('#ins_rating_company').val();
            var rating = $('#ins_rating').val();
            var as_of_rating = $('#ins_as_of_rating').val();
            if (rating_company == null || rating_company == '' || as_of_rating == null || as_of_rating == '') {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('agent.addInsRatingInfo2') }}",
                    type: "post",
                    data: {
                        rating_company: rating_company,
                        rating: rating,
                        as_of_rating: as_of_rating,
                        id: ins_id,
                    },
                    // dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Rating added successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=10';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });


                    }
                });
            }
        }

    });
    $('#addRatingCompany').click(function() { //alert();
        var valid_check = $('#ajax3').valid();
        if (valid_check) {
            var rating_company_name = $('#rating_company_name').val();
            var rating_company_website = $('#rating_company_website').val();
            var rating_company_note = $('#rating_company_note').val();

            if (rating_company_website == '' || rating_company_name == '') {
                alert('Please enter required fields!');
                return;
            }

            //check if the option value is already in the select box
            $('#ins_rating_company option').each(function(index) {
                if ($(this).val() == rating_company_name) {
                    alert('Duplicate company, Please enter new!');
                }
            })
            $.ajax({
                type: "post",
                url: "{{route('addRatingCompany')}}",
                dataType: "json",
                data: $('#ajax3').serialize(),
                success: function(data) {
                    alert('Successfully Added');
                    $('#ins_rating_company').append(`<option value="${rating_company_name}">
                                        ${rating_company_name}
                                    </option>`);
                    $("#div").load(" #div > *");
                    $("#rating_company_name").val('');
                    $("#rating_company_website").val('');
                    $("#rating_company_note").val('');
                    $('#addRatingCompanyModal').modal('hide');
                },
                error: function(data) {
                    alert("Already Exists!");
                }
            });



        }
    });

    function AddRequirement() {
        var requirement = $('#application_requirement').val();

        if (requirement.trim() != '') {
            var ins_id = "{{$insurance->id}}";
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{route('addInsApplicationRequirement')}}",
                dataType: "json",
                data: {
                    requirement: requirement,
                    ins_id: ins_id,
                },
                success: function(data) {
                    $.ajax({
                        url: "{{ route('ajax-action') }}",
                        method: "POST",
                        data: {
                            message: "Requirement added successfully"
                        },
                        success: function(response) {
                            // Reload the page after the Ajax request is successful
                            window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=9';
                        },
                        error: function(xhr, status, error) {
                            // Handle error if needed
                            console.error(xhr.responseText);
                        }
                    });

                },
                error: function(data) {
                    alert("Already Exists!");
                }
            });
        } else {
            alert('Please select requirement first!')
        }

    }
    $('#addRequirementInfo').click(function() {
        var valid_check = $('#ajax4').valid();
        if (valid_check) {
            var requirement = $('#requirement').val();
            if (requirement == null || requirement == '') {
                alert('Please enter required fields!');
                return;
            }


            $.ajax({
                type: "post",
                url: "{{route('addRequirements')}}",
                dataType: "json",
                data: $('#ajax4').serialize(),
                success: function(data) {
                    alert('Successfully Added');
                    $('#application_requirement').append(`<option value="${requirement}">
                                        ${requirement}
                                    </option>`);
                    $("#requirement").val('');
                    $('#AddRequirement').modal('hide');
                },
                error: function(data) {
                    alert("Already Exists!");
                }
            });



        }
    });
    $('#editContactInfo').click(function() {
        var editcontactid = $('#editcontactid').val();
        var edit_ins_id = $('#edit_ins_id').val();
        var typename = $('#edit_ins_typename').val();
        var fname = $('#edit_fname').val();
        var mname = $('#edit_mname').val();
        var lname = $('#edit_lname').val();
        var edit_name = typename + ' ' + fname + ' ' + mname + ' ' + lname;
        var edit_department = $('#edit_department').val();
        var edit_email = $('#edit_email').val();
        var edit_position = $('#edit_position').val();
        var edit_notes = $('#edit_ins_notes').val();
        var edit_direct_call = $('#edit_direct_call').val();
        var edit_direct_call_type = $('#edit_direct_call_type').val();
        var edit_ins_facebook_id = $('#edit_ins_facebook_id').val();
        var edit_ins_linkedin_id = $('#edit_ins_linkedin_id').val();
        var edit_ins_twitter_id = $('#edit_ins_twitter_id').val();
        var edit_ext = $('#edit_ext').val();
        var edit_direct_call1 = $('#edit_direct_call1').val();
        var edit_direct_call_type1 = $('#edit_direct_call_type1').val();
        var edit_ext1 = $('#edit_ext1').val();
        if (typename == null || fname == null || mname == null || lname == null || edit_name == null || edit_name == "" || edit_email == null || edit_email == "") {
            alert("Please Fill All Required Field");
            return false;
        } else {
            if (edit_direct_call_type == 'Office') {
                if (edit_ext == null) {
                    alert("Please Fill All Required Field");
                    return false;
                }
            }
            $.ajax({
                url: "{{ route('updateInsContactInfo2') }}",
                type: "post",
                data: {
                    edit_name: edit_name,
                    edit_department: edit_department,
                    edit_email: edit_email,
                    edit_position: edit_position,
                    edit_notes: edit_notes,
                    edit_direct_call: edit_direct_call,
                    edit_direct_call_type: edit_direct_call_type,
                    edit_ext: edit_ext,
                    edit_direct_call1: edit_direct_call1,
                    edit_direct_call_type1: edit_direct_call_type1,
                    edit_ext1: edit_ext1,
                    edit_ins_id: edit_ins_id,
                    editcontactid: editcontactid,
                    edit_ins_facebook_id: edit_ins_facebook_id,
                    edit_ins_linkedin_id: edit_ins_linkedin_id,
                    edit_ins_twitter_id: edit_ins_twitter_id,
                },
                dataType: "json",
                /* success: function(response) {
                    
                    $('#editContact').modal('hide');
                     location.reload();
                    //                            console.log(response);return;
                    if (response['data'] == '1') {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Contact updated successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=2';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                                
                            }
                            
                        });

                    }

                } */

                success: function(response) {
    $('#editContact').modal('hide'); // Hide the modal

    if (response.success) {
        // Optional: Make an additional AJAX request
        $.ajax({
            url: "{{ route('ajax-action') }}",
            method: "POST",
            data: {
                message: response.message
            },
            success: function() {
                // Redirect to the server-provided URL
                window.location.href = response.redirect_url;
            },
            error: function(xhr) {
                console.error('Error during additional AJAX request:', xhr.responseText);
            }
        });
    } else {
        console.error('Update failed:', response.message);
    }
},

            });
        }
    });
    $('#editLicenseInfo').click(function() {
        var valid = $('#EditLicenseForm').valid();
        if (valid) {
            var editlicenseid = $('#editlicenseid').val();
            var edit_ins_id = $('#edit_ins_id').val();
            var edit_country = $('#edit_country').val();
            var edit_state = $('#edit_state').val();
            var edit_typeoflicense = $('#edit_typeoflicense').val();
            var edit_license_no = $('#edit_license_no').val();
            if (edit_country == null || edit_state == null || edit_license_no == null) {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajax({
                    url: "{{ route('updateInsLicenseInfo') }}",
                    type: "post",
                    data: {
                        edit_country: edit_country,
                        edit_state: edit_state,
                        edit_license_no: edit_license_no,
                        edit_ins_id: edit_ins_id,
                        editlicenseid: editlicenseid,
                        edit_typeoflicense: edit_typeoflicense,
                    },
                    dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "License updated successfully"
                            },
                            success: function(response) {
                                alert('dsdssdds');
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=5&active=licence';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });
                    }
                });
            }
        }
    });
    $('#editQuestionInfo').click(function() {
        var valid = $('#editQuestionForm').valid();
        if (valid) {
            var editquestionid = $('#editquestionid').val();
            var edit_ins_id = $('#edit_ins_id').val();
            var question = $('#edit_question').val();
            var answer = $('#edit_answer').val();
            if (question == null) {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajax({
                    url: "{{ route('updateInsQuestionInfo2') }}",
                    type: "post",
                    data: {
                        question: question,
                        edit_ins_id: edit_ins_id,
                        editquestionid: editquestionid,
                        answer: answer,
                    },
                    dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Question updated successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=9&question=1';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });


                    }
                });
            }
        }
    });
    $('#editTasktodoInfo').click(function() {
        var valid = $('#edittasktodoForm').valid();
        if (valid) {
            var edittasktodoid = $('#edittasktodoid').val();
            var edit_ins_id = $('#edit_ins_id').val();
            var edit_tasktodo = $('#edit_tasktodo').val();
            var edit_note = $('#edit_note').val();
            var edit_status = $('#edit_status').val();
            var edit_Norequire = $('#edit_Norequire').val();
            if (edit_tasktodo == null) {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajax({
                    url: "{{ route('updateInstasktodoInfo2') }}",
                    type: "post",
                    data: {
                        edittasktodoid: edittasktodoid,
                        edit_ins_id: edit_ins_id,
                        edit_tasktodo: edit_tasktodo,
                        edit_note: edit_note,
                        edit_status: edit_status,
                        edit_Norequire: edit_Norequire,
                    },
                    dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Task to Do updated successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=9&question=4';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });


                    }
                });
            }
        }
    });

    $('#editQuestionInfoup').click(function() {
        var valid = $('#editQuestionForm').valid();
        if (valid) {
            var editquestionidup = $('#edit_idup').val();
            var edit_ins_id = $('#edit_ins_idup').val();
            var date = $('#edit_date').val();
            var time = $('#edit_time').val();
            var whom = $('#edit_whom').val();
            var subject = $('#edit_subject').val();
            var result = $('#edit_result').val();
            var particulars = $('#edit_particulars').val();

            if (whom == null) {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajax({
                    url: "{{ route('updateInsQuestionInfoup2') }}",
                    type: "post",
                    data: {
                        date: date,
                        edit_ins_id: edit_ins_id,
                        editquestionidup: editquestionidup,
                        time: time,
                        whom: whom,
                        subject: subject,
                        result: result,
                        particulars: particulars,
                    },
                    dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Follow up updated successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=9&question=2';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });


                    }
                });
            }
        }
    });

    $('#editCommissionInfo').click(function() {
        var valid = $('#editCommissionForm').valid();
        if (valid) {
            var editcommissionid = $('#editcommissionid').val();
            var edit_ins_id = $('#edit_ins_id').val();
            var commission_insurance_company = $('#edit_commission_insurance_company').val();
            var commission_type_of_billing = $('#edit_commission_type_of_billing').val();
            var ins_commission_rate = $('#edit_ins_commission_rate').val();
            var commission_note = $('#edit_commission_note').val();
            var commission_state = $('#editstateoldRepresent').val();
            if (commission_insurance_company == '' || commission_type_of_billing == '' || ins_commission_rate == '') {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajax({
                    url: "{{ route('updateInsCommissionInfo') }}",
                    type: "post",
                    data: {
                        commission_insurance_company: commission_insurance_company,
                        commission_type_of_billing: commission_type_of_billing,
                        ins_commission_rate: ins_commission_rate,
                        commission_note: commission_note,
                        edit_ins_id: edit_ins_id,
                        editcommissionid: editcommissionid,
                        commission_state: commission_state,
                    },
                    dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Commission updated successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=11';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });


                    }
                });
            }
        }
    });
    $('#editBondInfo').click(function() {
        var valid = $('#editBondForm').valid();
        if (valid) {
            var editbondid = $('#editbondid').val();
            var edit_ins_id = $('#edit_bond_ins_id').val();
            var commission_rate = $('#commission_rate').val();
            var commission_rate_renew = $('#commission_rate_renew').val();
            if (commission_rate == null) {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajax({
                    url: "{{ route('updateInsBondInfo') }}",
                    type: "post",
                    data: {
                        commission_rate: commission_rate,
                        edit_ins_id: edit_ins_id,
                        editbondid: editbondid,
                        commission_rate_renew: commission_rate_renew,
                    },
                    dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Bond updated successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=3&active=bond';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });


                    }
                });
            }
        }
    });
    $('#edithealthInfo').click(function() {

        var editbondid = $('#edithealthid').val();
        var edit_ins_id = $('#edit_health_ins_id').val();
        var commission_rate = $('#health_commission_rate').val();
        var commission_rate_renew = $('#health_commission_rate_renew').val();
        if (commission_rate == null) {
            alert("Please Fill All Required Field");
            return false;
        } else {
            $.ajax({
                url: "{{ route('updateInshelthInfo') }}",
                type: "post",
                data: {
                    commission_rate: commission_rate,
                    edit_ins_id: edit_ins_id,
                    editbondid: editbondid,
                    commission_rate_renew: commission_rate_renew,
                },
                dataType: "json",
                success: function(response) {
                    $.ajax({
                        url: "{{ route('ajax-action') }}",
                        method: "POST",
                        data: {
                            message: "Bond updated successfully"
                        },
                        success: function(response) {
                            // Reload the page after the Ajax request is successful
                            window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=3&active=bond';
                        },
                        error: function(xhr, status, error) {
                            // Handle error if needed
                            console.error(xhr.responseText);
                        }
                    });


                }
            });
        }

    });


    $('#editRatingInfo').click(function() {
        var valid = $('#editRatingForm').valid();
        if (valid) {
            var editratingid = $('#editratingid').val();
            var edit_ins_id = $('#edit_rating_ins_id').val();
            var rating_company = $('#edit_rating_company').val();
            var rating = $('#edit_rating').val();
            var as_of_rating = $('#edit_as_of_rating').val();
            if (rating_company == null || rating_company == '' || as_of_rating == '' || as_of_rating == null) {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajax({
                    url: "{{ route('updateInsRatingInfo2') }}",
                    type: "post",
                    data: {
                        rating_company: rating_company,
                        rating: rating,
                        as_of_rating: as_of_rating,
                        edit_ins_id: edit_ins_id,
                        editratingid: editratingid,
                    },
                    dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Rating updated successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=10';
                            },
                            error: function(xhr, status, error) {
                                // Handle error if needed
                                console.error(xhr.responseText);
                            }
                        });

                    }
                });
            }
        }
    });

    function getContact(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInsContactInfo') }}",
            data: {
                id: id
            },
            success: function(data) {
                var name = data['ins_name'].split(' ');
                $('#edit_ins_typename').val(name[0]);
                $('#edit_fname').val(name[1]);
                if (name.length > 3) {
                    $('#edit_mname').val(name[2]);
                    $('#edit_lname').val(name[3]);
                } else {
                    $('#edit_lname').val(name[2]);
                }

                $('#edit_department').val(data['ins_department']);
                $('#edit_position').val(data['ins_position']);
                $('#edit_direct_call').val(data['ins_direct_call']);
                $('#edit_direct_call_type').val(data['ins_direct_call_type']);

                $('#edit_direct_call1').val(data['ins_direct_call1']);
                $('#edit_direct_call_type1').val(data['ins_direct_call_type1']);

                $('#edit_ins_facebook_id').val(data['ins_facebook_id']);

                $('#edit_ins_facebook_id').val(data['ins_facebook_id']);

                var link = $('#edit_ins_facebook_id1');
                link.attr('href', link.attr('href') + data['ins_facebook_id']);

                var link1 = $('#edit_ins_linkedin_id1');
                link1.attr('href', link1.attr('href') + data['ins_linkedin_id']);

                var link2 = $('#edit_ins_twitter_id1');
                link2.attr('href', link2.attr('href') + data['ins_twitter_id']);

                $('#edit_ins_linkedin_id').val(data['ins_linkedin_id']);
                $('#edit_ins_twitter_id').val(data['ins_twitter_id']);
                if (data['ins_direct_call_type'] == 'Office') {
                    $('#edit_ext').removeAttr('readonly');
                    $('#edit_ext').val(data['ins_ext']);
                }
                if (data['ins_direct_call_type1'] == 'Office') {
                    $('#edit_ext1').removeAttr('readonly');
                    $('#edit_ext1').val(data['ins_ext1']);
                }
                $('#edit_email').val(data['ins_email']);
                $('#edit_ins_notes').val(data['ins_notes']);
                $('#edit_ins_id').val(data['ins_id']);
                $('#editcontactid').val(data['id']);
                $('#editContact').modal('show');
            }
        });
    }

    function getRating(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInsRatingInfo2') }}",
            data: {
                id: id
            },
            success: function(data) {
                $("#edit_rating_company").val(data['rating_company']).trigger('change');
                $('#edit_rating').val(data['rating']);
                var $star_rating3 = $('.star-rating .fa');
                var SetRatingStar3 = function() {
                    return $star_rating3.each(function() {
                        if (parseInt($star_rating3.siblings('input.rating-value').val()) >= parseInt($(this).data('rating'))) {
                            return $(this).removeClass('fa-star-o').addClass('fa-star');
                        } else {
                            return $(this).removeClass('fa-star').addClass('fa-star-o');
                        }
                    });
                }
                SetRatingStar3();
                $('#edit_as_of_rating').val(data['as_of_rating']);
                $('#edit_rating_ins_id').val(data['ins_id']);
                $('#editratingid').val(data['id']);
                $('#editRating').modal('show');
            }
        });
    }

    function getLicense(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInsLicenseInfo') }}",
            data: {
                id: id
            },
            success: function(data) {
                //alert(data['ins_id'])             
                $('#edit_country').val(data['country']);
                $('#edit_country').attr('data-country', data['country']);
                $('#edit_state').val(data['state']);
                $('#edit_typeoflicense').val(data['typeofInsurance']);

                $('#edit_ins_id_new').val(data['ins_id']);
                $('#editlicenseid').val(data['id']);
                $('#uploadtypelic').val(data['uploadtype']);
                if (data['uploadtype'] == 2) {
                    $('#uploadeditnumber').hide();
                    $('#uploadeditnumber1').show();
                    // $('#edit_license_no1').val(data['license_no']);
                } else {
                    $('#uploadeditnumber').show();
                    $('#uploadeditnumber1').hide();
                    $('#edit_license_no').val(data['license_no']);
                }

                $('#editLicense').modal('show');
            }
        });
    }

    function getQuestion(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInsQuestionInfo') }}",
            data: {
                id: id
            },
            success: function(data) {
                $('#edit_question').val(data['question']);
                $('#edit_answer').val(data['answer']);
                $('#edit_ins_id').val(data['ins_id']);
                $('#editquestionid').val(data['id']);
                $('#editQuestion').modal('show');
            }
        });
    }

    function getTasktodo(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInsTasktodoInfo') }}",
            data: {
                id: id
            },
            success: function(data) {
                $('#edit_tasktodo').val(data['tasktodo']);
                $('#edit_note').val(data['note']);
                $('#edit_ins_id').val(data['insurance_id']);
                $('#edittasktodoid').val(data['id']);
                $('#edit_status').val(data['status']);
                $('#edit_Norequire').val(data['Norequire']);
                if (data['status'] == 'Done') {
                    $('#edit_status').addClass('Green');
                }
                if (data['status'] == 'In Progress') {
                    $('#edit_status').addClass('Yellow');
                }
                if (data['status'] == 'Waiting') {
                    $('#edit_status').addClass('White');
                }
                $('#editTasktodo').modal('show');
            }
        });
    }

    function getQuestionup(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInsQuestionInfoup') }}",
            data: {
                id: id
            },
            success: function(data) {
                var datetime = data['Date'];
                $('#edit_date').val(datetime);
                $('#edit_time').val(data['time']);
                $('#edit_whom').val(data['whom']);
                $('#edit_subject').val(data['subject']);
                $('#edit_result').val(data['result']);
                $('#edit_particulars').val(data['particulars']);
                $('#edit_ins_idup').val(data['ins_id']);
                $('#edit_idup').val(data['id']);
                $('#editQuestionup').modal('show');
            }
        });
    }

    function getgreement(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInsagreement') }}",
            data: {
                id: id
            },
            success: function(data) {
                $('#edit_dateagree').val(data['date']);
                $('#edit_idagree').val(data['id']);
                $('#edit_ins_idagree').val(data['ins_id']);
                $('#edittypeofagreement').val(data['typeofagreement']);

                if (data['returnValue']['typeofagreement']) {
                const licensePath = '{{ s3_public_url("storage/Licensepdf") }}/' + data['returnValue']['typeofagreement'];
                $('#preview-imag').attr('src', licensePath).show();
            } else {
                $('#preview-imag').hide();
            }
                $('#editagreements').modal('show');
            }
            
        });
    }

    function getCommission(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInsCommissionInfo') }}",
            data: {
                id: id
            },
            success: function(data) {

                $('#edit_commission_insurance_company').val(data['commission_insurance_company']);
                $('#edit_commission_type_of_billing').val(data['commission_type_of_billing']);
                $('#edit_ins_commission_rate').val(data['ins_commission_rate']);
                $('#edit_commission_note').val(data['commission_note']);
                $('#edit_ins_id').val(data['ins_id']);
                $('#editcommissionid').val(data['id']);
                var databaseValueWithSpaces = data['statename'];
                var dataArrayWithTrim = databaseValueWithSpaces.split(',').map(function(item) {
                    return item.trim();
                });
                var selectedValues = dataArrayWithTrim;
                $('#editstateoldRepresent').val(selectedValues).trigger('change');
                $('#editCommission').modal('show');
            }
        });
    }

    function getBond(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInsBondInfo') }}",
            data: {
                id: id
            },
            success: function(data) {

                $('#edit_bond_state').val(data['bond_state']);
                $('#type_of_bond').val(data['type_of_bond']);
                var str = data['bond_category'];
                const str2 = str.charAt(0).toUpperCase() + str.slice(1);
                $('#bond_category').val(str2);
                $('#obilgee_name').val(data['obilgee_name']);
                $('#commission_rate').val(data['commission_rate']);
                $('#commission_rate_renew').val(data['commission_rate_renew']);
                $('#edit_bond_ins_id').val(data['insurance_id']);

                $('#editbondid').val(data['id']);
                $('#editBond').modal('show');
            }
        });
    }

    function gethealth(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editInshealthInfo') }}",
            data: {
                id: id
            },
            success: function(data) {

                $('#edit_health_state').val(data['helth_state']);
                $('#type_of_health').val(data['type_of_bond']);
                var str = data['helth_category'];
                const str2 = str.charAt(0).toUpperCase() + str.slice(1);
                $('#health_category').val(str2);
                $('#health_obilgee_name').val(data['obilgee_name']);
                $('#health_commission_rate').val(data['commission_rate']);
                $('#health_commission_rate_renew').val(data['commission_rate_renew']);
                $('#edit_health_ins_id').val(data['insurance_id']);

                $('#edithealthid').val(data['id']);
                $('#edithealth').modal('show');
            }
        });
    }




    $("#adddepartment ").on('click', function(event) {
        var newopt = $('#department_name').val();
        if (newopt == '') {
            alert('Please enter something!');
            return;
        }
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var name = $('#department_name').val();
        $.ajax({
            type: "post",
            url: "{{ route('adddepartment') }}",
            data: {
                name: name
            },
            success: function(data) {
                location.reload();
                $('#Addtypeofdepartment').modal('hide');
                $('#ins_department').append('<option value=' + name + '>' + name + '</option>');
                $('#edit_department').append('<option value=' + name + '>' + name + '</option>');
            }
        });
    });



    function isNumberKey(evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }

    $('.ins_email').keyup(function() {
        $('span.error-keyup-7').remove();
        var inputVal = $(this).val();
        var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
        if (!emailReg.test(inputVal)) {
            $(this).after('<span class="error error-keyup-7">Invalid Email Format.</span>');
        }
    });
    $("input[name='ins_direct_call']").keyup(function() {
        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $("input[name='edit_direct_call']").keyup(function() {
        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $(document).on('click', '.toggle-password', function() {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $("#password ");
        input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type', 'password')
    });
    $("input[name='fax']").keyup(function() {
        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $("input[name='telephone1']").keyup(function() {
        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $("input[name='telephone2']").keyup(function() {
        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
</script>

<script>
    $(document).ready(function() {
        // Wait for the document to be fully loaded before attaching the click event.
        $(".updatedepartment").click(function(e) {
            e.preventDefault(); // Prevent the default click behavior if the element is a link.

            // Display an alert to check if the event is triggered.

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var id = $(this).attr("data-id");
            var name = $('#department_name_' + id).val();
            // Make sure that the route URL is correctly defined.
            $.ajax({
                type: "get",
                url: "{{ route('updatedepartment') }}",
                data: {
                    name: name,
                    id: id
                },
                success: function(data) {
                    $('#typeofdepartment').modal('hide');
                    location.reload();
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Wait for the document to be fully loaded before attaching the click event.
        $(".updateposition").click(function(e) {
            e.preventDefault(); // Prevent the default click behavior if the element is a link.

            // Display an alert to check if the event is triggered.

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var id = $(this).attr("data-id");
            var name = $('#position_name_' + id).val();

            // Make sure that the route URL is correctly defined.
            $.ajax({
                type: "get",
                url: "{{ route('updateposition') }}",
                data: {
                    name: name,
                    id: id
                },
                success: function(data) {
                    $('#typeofposition').modal('hide');
                    location.reload();
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function() {
        $("#addposition").click(function() {
     
            var newopt = $('#position_name').val();
            if (newopt == '') {
                alert('Please enter something!');
                return;
                } 
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var name = $('#position_name').val();

            $.ajax({
                type: "post",
                url: "{{ route('addposition') }}",
                data: {
                    name: name
                },
                success: function(data) {
                    location.reload();
                    $('#Addposition').modal('hide');

                    $('#ins_position').append("<option value='" + name + "'>" + name + "</option>");
                    $('#edit_position').append("<option value='" + name + "'>" + name + "</option>");
                }
            });
        });
    });
</script>

<script>
    // function ShowHideDiv3(Test) {
    $('#personal').click(function() {
        if ($(this).prop("checked") == true) {
            var product_type = $(this).val();

            $.ajax({
                url: "{{ route('insurance.product_list') }}",
                mehtod: "get",
                data: {
                    product_type: product_type
                },
                success: function(data) {
                    //   $('.country_namelist').empty();
                    //  $('.country_namelist').append(data.statecount);

                }
            });
        }
        CheckCheckboxProduct();

    });
    $('#Commercial').click(function() {
        if ($(this).prop("checked") == true) {
            var product_type = $(this).val();
        }
        CheckCheckboxProduct();
    });
    $('#Life').click(function() {

        if ($(this).prop("checked") == true) {
            var product_type = $(this).val();
        }
        CheckCheckboxProduct();
    });
    $('#Health').click(function() {
        if ($(this).prop("checked") == true) {
            var product_type = $(this).val();
        }
        CheckCheckboxProduct();
    });
    $('#Annuity').click(function() {
        if ($(this).prop("checked") == true) {
            var product_type = $(this).val();
        }
        CheckCheckboxProduct();
    });
    $('#Bond').click(function() {
        if ($(this).prop("checked") == true) {
            var product_type = $(this).val();
        }
        CheckCheckboxProduct();
    });

    function CheckCheckboxProduct() {
        var checked_items = 0;
        $("input[name='product_type[]']").each(function(index, obj) {
            if ($(this).prop("checked") == true) {
                checked_items = checked_items + 1;
            }
        });
        if (checked_items) {
            $('#navClick').show();
        } else {
            $('#navClick').hide();
        }
    }

    $(document).ready(function() {
        $('#type_user_edit_conversation').on('change', function() {
            //otherid,insurancecompanyid,employeeuserid,vendorid
            //Client,EE-User,Vendor,Other
            var thisss = $('#type_user_edit_conversation').val();
            if (thisss == 'Insurance Company') {
                $('#insurancecompanyid_ins').show();
                $('#employeeuserid_ins').hide();
                $('#agentbrokerid_ins').hide();
                $('#customerid_ins').hide();
            } else if (thisss == 'EE-User') {
                $('#insurancecompanyid_ins').hide();
                $('#employeeuserid_ins').show();
                $('#agentbrokerid_ins').hide();
                $('#customerid_ins').hide();
            } else if (thisss == 'Agent/Broker') {
                $('#insurancecompanyid_ins').hide();
                $('#employeeuserid_ins').hide();
                $('#agentbrokerid_ins').show();
                $('#customerid_ins').hide();
            } else if (thisss == 'Customer') {
                $('#insurancecompanyid_ins').hide();
                $('#employeeuserid_ins').hide();
                $('#agentbrokerid_ins').hide();
                $('#customerid_ins').show();
            }
        });

        $('#type_user_add').on('change', function() {
            //otherid,insurancecompanyid,employeeuserid,vendorid
            //Client,EE-User,Vendor,Other
            var thisss = $('#type_user_add').val();
            if (thisss == 'Insurance Company') {
                $('#insurancecompanyid_add').show();
                $('#employeeuserid_add').hide();
                $('#agentbrokerid_add').hide();
                $('#customerid_add').hide();
            } else if (thisss == 'EE-User') {
                $('#insurancecompanyid_add').hide();
                $('#employeeuserid_add').show();
                $('#agentbrokerid_add').hide();
                $('#customerid_add').hide();
            } else if (thisss == 'Agent/Broker') {
                $('#insurancecompanyid_add').hide();
                $('#employeeuserid_add').hide();
                $('#agentbrokerid_add').show();
                $('#customerid_add').hide();
            } else if (thisss == 'Customer') {
                $('#insurancecompanyid_add').hide();
                $('#employeeuserid_add').hide();
                $('#agentbrokerid_add').hide();
                $('#customerid_add').show();
            }
        });
    });

    $(document).ready(function() {
        $("#exampleModalProductUpdate").modal({
            show: false,
            backdrop: 'static'
        });
    });
    $(document).ready(function() {
        $("#exampleModalProductUpdates").modal({
            show: false,
            backdrop: 'static'
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('#itype').on('change', function() {
            var type = $(this).val();
            if (type == 'register') {
                $(this).addClass('Green');
                $(this).removeClass('White');
            } else {
                $(this).addClass('White');
                $(this).removeClass('Green');
            }
        });
        $("select#status").change(function() {

            var selectedCountry = $(this).children("option:selected").val();
            if ($(this).val() == '1') {
                $('#itype').val('register');
            }
            var color = $("option:selected", this).attr("class");
            $("#status").attr("class", "form-control " + color);

        });

    });
</script>
<script>
    $(document).ready(function() {
        var table = $('#DataTable_USA').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 3]
                }
            ],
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

        var table = $('#CommissionDataTablebusibess').DataTable({
                dom: 'Bfrtlip',
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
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

        var table1 = $('#DataTable_IND').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 3]
                }
            ],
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

        var table2 = $('#ContactDataTable').DataTable({
           
                dom: 'Bfrtlip', // Removed 'B' from 'Bfrtlip'
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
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
        var table3 = $('#ProductCommercialDataTable').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 4, 5]
                }
            ],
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
        var table4 = $('#BondDataTable').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 2, 3, 4, 5]
                }
            ],
            "autoWidth": false,
            "columns": [{
                    "width": '5%'
                },
                {
                    "width": '7%'
                },
                {
                    "width": '25%'
                },
                {
                    "width": '25%'
                },
                {
                    "width": '10%'
                },
                {
                    "width": '10%'
                },
                {
                    "width": '7%'
                }
            ],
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
        var table5 = $('#RequirementDatatable').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 2, 3]
                }
            ],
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
        var table6 = $('#RatingDataTable').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 3]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 2, 4]
                }
            ],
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
        var table9 = $('#QuestionDataTable').DataTable({
            dom: 'Bfrtlip',
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                },
                
            ],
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
        var table2 = $('#QuestionDataTable1').DataTable({
           
           dom: 'Bfrtlip', // Removed 'B' from 'Bfrtlip'
           "columnDefs": [{
               "searchable": true,
               "orderable": true,
               "targets": 0
           }],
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
        
        var table9 = $('#QuestionDataTable2').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1]
                },
                {
                    "searchable": true,
                    "orderable": false,
                    "targets": [0, 2, 3]
                }
            ],
            "order": [
                [1, 'desc']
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

        var table9 = $('#TasktodoDataTable').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 2, 3]
                }
            ],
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
        var table9 = $('#QuestionDataTableup').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 2, 3, 4]
                }
            ],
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
        var table9 = $('#QuestionDataTableagreement').DataTable({
            dom: 'Bfrtlip',
            // "pagingType": "input",
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 2, 3, 4]
                }
            ],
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

        var ConversationDataTable1 = $('#ConversationDataTable1').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 4]
                }
            ],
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
        var table8 = $('#NotesDataTable').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 4]
                }
            ],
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




        var table12 = $('#ContactDataTableproduct').DataTable({
            dom: 'frtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "autoWidth": false,
            "columnDefs": [{
                    "searchable": true
                },
                {
                    "searchable": false
                }
            ],
            "columns": [{
                    "width": '1%'
                },

            ],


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

        table1.on('order.dt search.dt', function() {
            table1.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        table2.on('order.dt search.dt', function() {
            table2.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        table3.on('order.dt search.dt', function() {
            table3.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        table4.on('order.dt search.dt', function() {
            table4.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        table5.on('order.dt search.dt', function() {
            table5.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        table6.on('order.dt search.dt', function() {
            table6.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        ConversationDataTable1.on('order.dt search.dt', function() {
            ConversationDataTable1.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        table8.on('order.dt search.dt', function() {
            table8.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        table9.on('order.dt search.dt', function() {
            table9.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
        table10.on('order.dt search.dt', function() {
            table10.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();


        CommissionDataTable.on('order.dt search.dt', function() {
            CommissionDataTable.column(0, {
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

    $(document).ready(function() {

        $(".inpt").on('blur', function() {
            var currentObj = $(this);
            var currentVal = currentObj.val();
            if (!isNaN(currentVal)) {
                var updatedVal = parseFloat(currentVal).toFixed(2);
                currentObj.val(updatedVal);
            } else {
                currentObj.val("");
            }
        })

        $(".rwodigitvalkunew").on('blur', function() {
            var currentObj = $(this);
            var currentVal = currentObj.val();
            if (!isNaN(currentVal)) {
                var updatedVal = parseFloat(currentVal).toFixed(2);
                currentObj.val(updatedVal);
            } else {
                currentObj.val("");
            }
        })

        $(".rwodigitvalkunew1").on('blur', function() {
            var currentObj = $(this);
            var currentVal = currentObj.val();
            if (!isNaN(currentVal)) {
                var updatedVal = parseFloat(currentVal).toFixed(2);
                currentObj.val(updatedVal);
            } else {
                currentObj.val("");
            }
        })

        $(".commission_rate_renew").on('blur', function() {
            var currentObj = $(this);
            var currentVal = currentObj.val();
            if (!isNaN(currentVal)) {
                var updatedVal = parseFloat(currentVal).toFixed(2);
                currentObj.val(updatedVal);
            } else {
                currentObj.val("");
            }
        })

        $(".commission_rate").on('blur', function() {
            var currentObj = $(this);
            var currentVal = currentObj.val();
            if (!isNaN(currentVal)) {
                var updatedVal = parseFloat(currentVal).toFixed(2);
                currentObj.val(updatedVal);
            } else {
                currentObj.val("");
            }
        })

        $(".rwodigitvalkunew2").on('blur', function() {
            var currentObj = $(this);
            var currentVal = currentObj.val();
            if (!isNaN(currentVal)) {
                var updatedVal = parseFloat(currentVal).toFixed(2);
                currentObj.val(updatedVal);
            } else {
                currentObj.val("");
            }
        })
        $(".rwodigitvalkunew3").on('blur', function() {
            var currentObj = $(this);
            var currentVal = currentObj.val();
            if (!isNaN(currentVal)) {
                var updatedVal = parseFloat(currentVal).toFixed(2);
                currentObj.val(updatedVal);
            } else {
                currentObj.val("");
            }
        })

        $(".inpt1").on('blur', function() {
            var currentObj = $(this);
            var currentVal = currentObj.val();
            if (!isNaN(currentVal)) {
                var updatedVal = parseFloat(currentVal).toFixed(2);
                currentObj.val(updatedVal);
            } else {
                currentObj.val("");
            }
        })

        $(".commission_rate").on('blur', function() {
            var currentObj = $(this);
            var currentVal = currentObj.val();
            if (!isNaN(currentVal)) {
                var updatedVal = parseFloat(currentVal).toFixed(2);
                currentObj.val(updatedVal);
            } else {
                currentObj.val("");
            }
        })



    })
    $('#question1tab').click(function() {
        $('#questiontab').show();
        $('#followup').hide();
        $('#applicationstatus').hide();
        $('#tasktodotab').hide();

    });
    $('#tasktodo1tab').click(function() {
        $('#tasktodotab').show();
        $('#followup').hide();
        $('#applicationstatus').hide();
        $('#questiontab').hide();

    });

    $('#question2tab').click(function() {
        $('#questiontab').hide();
        $('#followup').show();
        $('#applicationstatus').hide();
        $('#tasktodotab').hide();

    });
    $('#question3tab').click(function() {
        $('#questiontab').hide();
        $('#followup').hide();
        $('#applicationstatus').show();
        $('#tasktodotab').hide();

    });
    $("#uploadlicetype").change(function() {
        if ($('#uploadlicetype option:selected').val() == 2) {
            $('#showlicensenmber').hide();
            $('#uploadfileshow').show();

        } else {
            $('#showlicensenmber').show();
            $('#uploadfileshow').hide();
        }

    });
    var s2 = $("#type_of_insurance_company").select2({

        placeholder: "Type of Insurance Company",
        tags: true,

    });

    $('#type_of_insurance_company').on('select2:unselecting', function(e) {
        var datatype = "<?php echo $incompanyselectoption[0]; ?>";
        if (e.params.args.data.id == datatype) {
            e.preventDefault();
            $('.select2-selection__choice__remove').first().hide();
        }
    });

    var s3 = $("#sub_type_of_insurance_company_healthlife").select2({
        placeholder: "Type of Insurance Company",
        tags: true
    });

    var s4 = $("#stateoldRepresent").select2({
        placeholder: "Slect state",
        tags: true
    });
</script>

<style type="text/css">
    /* Hide remove icon for the first option */
    .select2-container--default .select2-selection__choice[data-select2-id="0"] .select2-selection__choice__remove {
        display: none;
    }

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
    $(document).on('click', '.removeButton', function(e) {
        var inputContainer = document.querySelector(".input-container");
        var target = e.target;
        var data = $(target).attr('data-id');

        var editInput = document.getElementById("editInput_" + data);

        $('#editInput_' + data).show();


    });
    var table10category = $('#sampleTable3categroy').DataTable({
        dom: 'Bfrtlip',
        "oLanguage": {
            "sSearch": "Search"
        },
        "autoWidth": false,
        buttons: [],
        "columnDefs": [{
                "searchable": true,
            },
            {
                "searchable": false,
            }
        ],
        "columns": [{
                "width": '1%'
            },

        ],



    });

    var table10category = $('#sampleTable3categroyposition').DataTable({
        dom: 'Bfrtlip',
        "oLanguage": {
            "sSearch": "Search"
        },
        "autoWidth": false,
        buttons: [],
        "columnDefs": [{
                "searchable": true,
            },
            {
                "searchable": false,
            }
        ],
        "columns": [{
                "width": '1%'
            },

        ],



    });


    $(document).on('click', '.deletetypeofbondproduct', function() {

        var id = $(this).attr('id');

        var name = $(this).attr('data-name');

        if (confirm("Are you sure you want to Delete this data?")) {

            $.ajax({

                url: "{{ route('deletedepartment') }}",

                mehtod: "get",

                data: {

                    id: id

                },

                success: function(data) {

                    // alert(data);

                    if (data)

                    {

                        $('#cur_' + id).remove();

                        $("#ins_department option[value='" + name + "']").detach();

                    } else

                    {

                        alert('Type of Category is already used! Can not delete!');

                    }



                }

            })

        } else {

            return false;

        }

    });
    $(document).on('click', '.deletetypeofbond11', function() {

        var id = $(this).attr('id');

        var name = $(this).attr('data-name');

        if (confirm("Are you sure you want to Delete this data?")) {

            $.ajax({

                url: "{{ route('deleteposition') }}",

                mehtod: "get",

                data: {

                    id: id

                },

                success: function(data) {

                    // alert(data);

                    if (data)

                    {

                        $('#cur_' + id).remove();

                        $("#ins_position option[value='" + name + "']").detach();

                    } else

                    {

                        alert('Type of Category is already used! Can not delete!');

                    }



                }

            })

        } else {

            return false;

        }

    });
    /* $(".effective_date1").datepicker({

        autoclose: true,

        orientation: "top"

    }); */
    $("#effectiondate").datepicker({

        autoclose: true,

        orientation: "top"

    });
    $(".edit_dateagreedate").datepicker({

        autoclose: true,

        orientation: "top"

    });

    $(document).on('click', '#newratechangeok', function() {
        var newrate = $('#newratechange').val();
        if (newrate != null) {
            $('.newrateaddvlue').val(newrate);
        }

    });
    $(document).on('click', '#newratechangeokhelth', function() {
        var newrate = $('#newratechangehelth').val();
        if (newrate != null) {
            $('.newrateaddvluehelth').val(newrate);
        }

    });

    $('#checkallvalue').click(function() {

        var newrate = $('#checkallvalue').val();

        if (newrate != null) {
            $('.selectallvalue').filter(':checkbox').prop('checked', this.checked);
        }

    });


    $(document).on('click', ".pagination a", function() {

        var firstcolodedata = $('#newratechange').val();

        var firstcolodedata1 = $('#newratechange1').val();



        var secoundcolodedata = $('#renewratechange').val();

        var secoundcolodedata1 = $('#renewratechange1').val();



        var secoundcolodedatahelth = $('#newratechangehelth').val();

        var secoundcolodedata1helth = $('#renewratechangehelth').val();


        $('.newrateaddvlue').val(firstcolodedata);

        $('.newrateaddvlue1').val(firstcolodedata1);

        $('.newRenewvalue').val(secoundcolodedata);

        $('.newRenewvalue1').val(secoundcolodedata1);


        $('.newrateaddvluehelth').val(secoundcolodedatahelth);


        $('.newRenewvaluehelth').val(secoundcolodedata1helth);


        if ($('#checkallvalue').prop('checked') == true) {
            $('.selectallvalue').prop('checked', true);
        }
        if ($('#checkallvalue').prop('checked') == false) {
            $('.selectallvalue').prop('checked', false);
        }



        if ($('#checkallvalue1').prop('checked') == true) {
            $('.selectallvalue1').prop('checked', true);
        }
        if ($('#checkallvalue1').prop('checked') == false) {
            $('.selectallvalue1').prop('checked', false);
        }


        if ($('#checkallvaluehelth').prop('checked') == true) {
            $('.checkallvaluehelth').prop('checked', true);
        }
        if ($('#checkallvaluehelth').prop('checked') == false) {
            $('.checkallvaluehelth').prop('checked', false);
        }



    });


    $('#checkallvalue1').click(function() {

        var newrate = $('#checkallvalue1').val();

        if (newrate != null) {
            $('.selectallvalue1').filter(':checkbox').prop('checked', this.checked);
        }

    });

    $('#checkallvaluehelth').click(function() {

        var newrate = $('#checkallvaluehelth').val();

        if (newrate != null) {
            $('.checkallvaluehelth').filter(':checkbox').prop('checked', this.checked);
        }

    });


    $(document).on('click', '#renewratechangeok', function() {
        var renewrate = $('#renewratechange').val();
        if (renewrate != null) {
            $('.newRenewvalue').val(renewrate);
        }

    });
    $(document).on('click', '#renewratechangeokhelth', function() {
        var renewrate = $('#renewratechangehelth').val();
        if (renewrate != null) {
            $('.newRenewvaluehelth').val(renewrate);
        }

    });


    $(document).on('click', '#newratechangeok1', function() {
        var newrate = $('#newratechange1').val();
        if (newrate != null) {
            $('.newrateaddvlue1').val(newrate);
        }

    });
    $(document).on('click', '#renewratechangeok1', function() {
        var renewrate = $('#renewratechange1').val();
        if (renewrate != null) {
            $('.newRenewvalue1').val(renewrate);
        }

    });

    $(document).ready(function() {
        var BondDataTable1012testing = $('#BondDataTable1012testing').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3, 4, 5]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 6]
                }
            ],
            "order": [
                [1, 'asc']
            ],
            buttons: [{
                    /*extend:    'copyHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                    titleAttr: 'Copy',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /*extend:    'excelHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /*extend:    'csvHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /* extend:    'pdfHtml5',
                     text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                     titleAttr: 'PDF',
                     exportOptions: {
                         columns: "thead th:not(.noExport)"
                     }*/
                },
                {
                    /*extend:    'print',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                }
            ]

        });




        var BondDataTable1012testing = $('#BondDataTable1012testinghelth').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3, 4, 5]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 6]
                }
            ],
            "order": [
                [1, 'asc']
            ],
            buttons: [{
                    /*extend:    'copyHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                    titleAttr: 'Copy',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /*extend:    'excelHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /*extend:    'csvHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /* extend:    'pdfHtml5',
                     text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                     titleAttr: 'PDF',
                     exportOptions: {
                         columns: "thead th:not(.noExport)"
                     }*/
                },
                {
                    /*extend:    'print',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                }
            ]

        });

        var BondDataTable11newdata = $('#BondDataTable11newdata').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "autoWidth": false,
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3, 4, 5]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 6]
                }
            ],
            "columns": [{
                    "width": '5%'
                },
                {
                    "width": '10%'
                },
                {
                    "width": '35%'
                },
                {
                    "width": '35%'
                },
                {
                    "width": '5%'
                },
                {
                    "width": '5%'
                },
                {
                    "width": '3%'
                }
            ],
            "order": [
                [1, 'asc']
            ],
            buttons: [{
                    /*extend:    'copyHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                    titleAttr: 'Copy',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /*extend:    'excelHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /*extend:    'csvHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /*extend:    'pdfHtml5',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                    titleAttr: 'PDF',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                },
                {
                    /*extend:    'print',
                    text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }*/
                }
            ]

        });
    });

    BondDataTable1012testing.on('order.dt search.dt', function() {
        BondDataTable1012testing.column(0, {
            search: 'applied',
            order: 'applied'
        }).nodes().each(function(cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();


    BondDataTable11newdata.on('order.dt search.dt', function() {
        BondDataTable11newdata.column(0, {
            search: 'applied',
            order: 'applied'
        }).nodes().each(function(cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();
</script> 
<script type="text/javascript">

        function checkasterisk(value) {
            if (value == "ins_direct_call" || value == "ins_direct_call_type") {
                var ins_direct_call = $('#ins_direct_call').val();
                var ins_direct_call_type = $('#ins_direct_call_type').val();
                if (ins_direct_call.length > 0 && ins_direct_call_type.length > 0) {
                    $('.business_no-asterisk').hide();
                } else {
                    $('.business_no-asterisk').show();
                }
            }
            else if (value == "ins_direct_call1" || value == "ins_direct_call_type1") {
                var ins_direct_call1 = $('#ins_direct_call1').val();
                var ins_direct_call_type1 = $('#ins_direct_call_type1').val();
                if (ins_direct_call1.length > 0 && ins_direct_call_type1.length > 0) {
                    $('.businessasterisk').hide();
                } else {
                    $('.businessasterisk').show();
                }
            }else if (value == "ins_typename" || value == "ins_fname" || value == "ins_lname") {
                var ins_typename = $('#ins_typename').val();
                var ins_fname = $('#ins_fname').val();
                var ins_lname = $('#ins_lname').val();
                if (ins_typename.length > 0 && ins_fname.length > 0 && ins_lname.length > 0) {
                    $('.businesasterisk').hide();
                } else {
                    $('.businesasterisk').show();
                }
            }
        }

        $(document).ready(function() {
            $('#ins_direct_call').on('input', function() {
                checkasterisk('ins_direct_call');
            });

            $('#ins_direct_call_type').on('change', function() {
                checkasterisk('ins_direct_call_type');
            });
             $('#ins_direct_call1').on('input', function() {
                checkasterisk('ins_direct_call1');
            });

            $('#ins_direct_call_type1').on('change', function() {
                checkasterisk('ins_direct_call_type1');
            });
            $('#ins_typename').on('change', function() {
                checkasterisk('ins_typename');
            });
             $('#ins_fname').on('input', function() {
                checkasterisk('ins_fname');
            });

            $('#ins_lname').on('input', function() {
                checkasterisk('ins_lname');
            });
        });

$('.insquestion').keyup(function(e) {
        $('.purchase_estimate_date-asteriskinsquestion').hide();
    });
    $('.anwer').keyup(function(e) {
        $('.purchase_estimate_date-asteriskanwer').hide();
    });
    $('#whom').keyup(function(e) {
        $('.purchase_estimate_date-asteriskwhom').hide();
    });

    $('#ins_note').keyup(function(e) {
        $('.purchase_estimate_date-asteriskins_note').hide();
    });
    $('#ins_tasktodo').keyup(function(e) {
        $('.purchase_estimate_date-asteriskins_tasktodo').hide();
    });
    $('#ins_status').change(function(e) {
        $('.purchase_estimate_date-asteriskins_status').hide();
    });
    $('#effectiondate').change(function(e) {
        $('.purchase_estimate_date-asteriskeffectiondate').hide();
    });
    $('.image').change(function(e) {
        $('.purchase_estimate_date-asteriskimage').hide();
    });
    $('#typeofagreement').keyup(function(e) {
        $('.purchase_estimate_date-asterisktypeofagreement').hide();
    });
     $('#license_no').keyup(function(e) {
        $('.purchase_estimate_date-asterisklicense_no').hide();
    });
     $('#ins_as_of_rating').keyup(function(e) {
        $('.purchase_estimate_date-asteriskins_as_of_rating').hide();
    });
     $('#ins_rating_company').change(function(e) {
        $('.purchase_estimate_date-asteriskins_rating_company').hide();
    });

$('#conrelatednames').change(function(e) {
        $('.purchase_estimate_date-asteriskconrelatednames').hide();
    });

$('#ins_email').keyup(function(e) {
  $('.purchase_estimate_date-asteriskins_email').hide();
    });

    $('#department_name').keyup(function(e) {
  $('.purchase_estimate_date-asteriskdepartment_name').hide();
    });

    $('#position_name').keyup(function(e) {
  $('.purchase_estimate_date-asteriskposition_name').hide();
    });

    $('#rating_company_name').keyup(function(e) {
  $('.purchase_estimate_date-asteriskrating_company_name').hide();
    });

    $('#rating_company_website').keyup(function(e) {
  $('.purchase_estimate_date-asteriskrating_company_website').hide();
    });  

    $('#youneedagreement').change(function(e) {
  $('.purchase_estimate_date-asteriskyouneedagreement').hide();
    });

    $('.producerid').keyup(function(e) {
  $('.purchase_estimate_date-asteriskproducerid').hide();
    });

    $('#commission_insurance_company').keyup(function(e) {
  $('.purchase_estimate_date-asteriskcommission_insurance_company').hide();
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

//Add 
    document.getElementById('date2').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });
        document.getElementById('effective_dateagree').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

        document.getElementById('effectiondate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); 
            var formattedDate = '';
            
            if (input.length > 8) {
                input = input.slice(0, 8); 
            }
            
            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });
</script> 

<script>
    $(document).ready(function() {
        $("#effective_dateagree").datepicker({
            dateFormat: 'mm/dd/yy',
        });
    });
</script>
<style type="text/css">
    a.tab_click.new_color1 {
        border-color: #075387;
        color: #075387;
        background-color: #0cd1f1 !important;
    }

    .nav-tabs>li.active>a {
        background-color: #075387 !important;
    }
    #QuestionDataTable1_length {
	display: none;
}

    /* div.dataTables_wrapper div.dataTables_filter input {
        width: 116px !important;
    } */

    @media (max-width:900px) {
        .width_c {
            width: 700px !important;
            margin: 50px auto;
        }

        .re_rate {
            margin-left: 230px !important;
        }

        .font_change {
            font-size: 12px;
        }
    }
</style>
<script>
$(document).ready(function() {
    // Initialize Select2 for both dropdowns
    $('#type_of_insurance_company').select2();
    $('#sub_type_of_insurance_company_healthlife').select2();

    // Handle change event on the main type dropdown
    $('#type_of_insurance_company').on('change', function() {
        var selectedValues = $(this).val();
        var $subTypeSelect = $('#sub_type_of_insurance_company_healthlife');

        // Clear current options in the sub-type dropdown
        $subTypeSelect.empty();

        // Add options based on each selected main type
        if (selectedValues.includes('Life-Health')) {
            $subTypeSelect.append(new Option('Health Only (H)', 'Health Only'));
            $subTypeSelect.append(new Option('Life Only (L)', 'Life Only'));
            $subTypeSelect.append(new Option('Life & Health (L / H)', 'Life & Health'));
        }
        if (selectedValues.includes('Property-Casualty')) {
            $subTypeSelect.append(new Option('Commercial Line (CL)', 'Commercial Line'));
            $subTypeSelect.append(new Option('Personal Line (PL)', 'Personal Line'));
            $subTypeSelect.append(new Option('Commercial & Personal (CL / PL)', 'Commercial & Personal'));
        }
        if (selectedValues.includes('Bond')) {
            $subTypeSelect.append(new Option('Bond Commercial Line (BCL)', 'Bond Commercial Line'));
            $subTypeSelect.append(new Option('Bond Personal Line (BPL)', 'Bond Personal Line'));
            $subTypeSelect.append(new Option('Bond Commercial & Personal (BCL / BPL)', 'Bond Commercial & Personal'));
        }
        if (selectedValues.includes('Annuity')) {
            $subTypeSelect.append(new Option('An', 'An'));
        }

        // If no valid main type is selected, clear sub-type options
        if (selectedValues.length === 0) {
            $subTypeSelect.empty();
        }

        // Refresh the Select2 dropdown with the new options
        $subTypeSelect.trigger('change.select2');
    });
});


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
        var $select = $('.sub_type_of_insurance_company_healthlife');
        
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
    $('#sub_type_of_insurance_company_healthlife').on('change', function() {
        var selectedValues = $(this).val();
        var $select = $('.sub_type_of_insurance_company_property');
        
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

    $('#sub_type_of_insurance_company_healthlife').on('change', function() {
        var selectedValues = $(this).val();
        var $select = $('.sub_type_of_insurance_company_Bond');
        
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
var subTypeAds = <?php echo json_encode($sub_type_ads); ?>;

$(document).ready(function() {
    // Initialize Select2 for both dropdowns
    $('#type_of_insurance_company').select2();
    $('#sub_type_of_insurance_company_healthlife').select2();

    // Handle change event on the main type dropdown
    var selectedValues = $('#type_of_insurance_company').val();
    var $subTypeSelect = $('#sub_type_of_insurance_company_healthlife');

    // Clear current options in the sub-type dropdown
    $subTypeSelect.empty();

    // Add options based on each selected main type
    if (selectedValues.includes('Life-Health')) {
        $subTypeSelect.append(new Option('Health Only (H)', 'Health Only'));
        $subTypeSelect.append(new Option('Life Only (L)', 'Life Only'));
        $subTypeSelect.append(new Option('Life & Health (L / H)', 'Life & Health'));
    }
    if (selectedValues.includes('Property-Casualty')) {
        $subTypeSelect.append(new Option('Commercial Line (CL)', 'Commercial Line'));
        $subTypeSelect.append(new Option('Personal Line (PL)', 'Personal Line'));
        $subTypeSelect.append(new Option('Commercial & Personal (CL / PL)', 'Commercial & Personal'));
    }
    if (selectedValues.includes('Bond')) {
        $subTypeSelect.append(new Option('Bond Commercial Line (BCL)', 'Bond Commercial Line'));
        $subTypeSelect.append(new Option('Bond Personal Line (BPL)', 'Bond Personal Line'));
        $subTypeSelect.append(new Option('Bond Commercial & Personal (BCL / BPL)', 'Bond Commercial & Personal'));
    }
    if (selectedValues.includes('Annuity')) {
        $subTypeSelect.append(new Option('An', 'An'));
    }

    // If no valid main type is selected, clear sub-type options
    if (selectedValues.length === 0) {
        $subTypeSelect.empty();
    }

    // Loop through previously selected values (from PHP) and select them in the dropdown
    var subTypeAds = <?php echo json_encode($sub_type_ads); ?>;
    subTypeAds.forEach(function(val) {
        // Find the corresponding option and select it
        $subTypeSelect.find('option[value="' + val + '"]').prop('selected', true);
    });

    // Refresh the Select2 dropdown with the new options and selected values
    $subTypeSelect.trigger('change.select2');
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
    if ($("input[name='thru']:checked").val() !== 'thru') {
        $('#wholesaler').hide();
        $('#wholesaler select').val(''); // Clear the selected value
    }

    $('input:radio[name=thru]').change(function () {
        if ($(this).val() === 'thru') {
            $('#wholesaler').show();
        } else {
            $('#wholesaler').hide();
            $('#wholesaler select').val(''); // Clear the selected value
        }
    });
});
    </script>
 <script>
   // Initially hide all headings
   /* var category = $('#category').val();
   $('[id^="heading-"]').hide();
   $('#heading-' + category).hide(); */
  

$('#category').on('change', function() {
    var category = $('#category').val();

    $('.shodwtableproduct').show();
    
    // Hide all headings
    $('[id^="headingcommm-"]').hide();

    // Show only the selected heading
    $('#headingcommm-' + category).show();
});
    </script>


     <script>
   // Initially hide all headings
   /* var categorypersonal = $('#categorypersonal').val();
    
    // Hide all headings
    $('[id^="heading-"]').hide();

    // Show only the selected heading
    $('#heading-' + categorypersonal).show();
   $('#heading-112, #heading-108').hide(); */

$('#categorypersonal').on('change', function() {
    var categorypersonal = $('#categorypersonal').val();
    
    // Hide all headings
    $('[id^="headingperson-"]').hide();
    $('.showtableperson').show();

    // Show only the selected heading
   $('#headingperson-' + categorypersonal).show();
});
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            var table = $('#CommissionDataTable').DataTable({
                dom: 'Bfrtlip',
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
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
        });


        $('#addCommissionInfowholeseler').click(function() {
    

    var ins_id = $('#adminformId').val();
    var commission_insurance_company = $('#commission_insurance_companywhole').val();
    var commission_type_of_billing = $('#commission_type_of_billingwhole').val();
    var ins_commission_rate = $('#ins_commission_ratewhole').val();
    var commission_note = $('#commission_notewhole').val();
    var commission_state = $('#stateoldRepresentwhole').val();
    if (commission_insurance_company == null || commission_insurance_company == '') {
        alert("Please Fill All Required Field");
        return false;
    } else {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            url: "{{ route('insurance.addagentInsCommissionInfowolseler') }}",
            type: "post",
            data: {
                commission_insurance_company: commission_insurance_company,
                commission_type_of_billing: commission_type_of_billing,
                ins_commission_rate: ins_commission_rate,
                commission_note: commission_note,
                commission_state: commission_state,
                id: ins_id,
            },
            // dataType: "json",
            success: function(response) {
                $.ajax({
                    url: "{{ route('ajax-action') }}",
                    method: "POST",
                    data: {
                        message: "Business thru added Successfully"
                    },
                    success: function(response) {
                        // Reload the page after the Ajax request is successful
                        window.location.href = '{{url("broker-agent/agentcompany/")."/".$insurance->id}}/edit?tab=13&active=2';
                    },
                    error: function(xhr, status, error) {
                        // Handle error if needed
                        console.error(xhr.responseText);
                    }
                });

            }
        });
    }

});


function getCommissionedit(id) {

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$.ajax({
    type: "POST",
    url: "{{ route('editagentInsCommissionInfo') }}",
    data: { id: id },
    success: function (data) {

        $('#edit_commission_note').val(data['commission_note']);

         $('#edit_commission_insurance_company123').val(data['ins_id']);

         $('#bisineidget').val(data['id']);
         

        // Handle multi-select state dropdown
        var databaseValueWithSpaces = data['statename'];
        var dataArrayWithTrim = databaseValueWithSpaces.split(',').map(function (item) {
            return item.trim();
        });

        $('#editstateoldRepresent').val(dataArrayWithTrim).trigger('change');

        // Show the modal
        $('#editCommission22121').modal('show');
    },
    error: function (xhr, status, error) {
        console.error('Error fetching data:', error);
        alert('Failed to fetch commission data.');
    }
});
}



            $('#commission_insurance_company').change(function(e) {
           var company_id=$('#commission_insurance_company').val();
            $.ajax({
                type: "post",
                url: "{{ route('agent.agentgetcompanyselectsate') }}",
                dataType: "json",
                data: {
                    company_id: company_id,
                     _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    //$('#alertss12').modal('show');
                    //location.reload();
                    $('#stateoldRepresent').html(data);
                }
            });
    });


    $('#application_status').on('change', function() {
   var application_status = $('#application_status').val();

   if(application_status == "Accepted"){
    $('.Appointed').show();
    } else{
    $('.Appointed').hide();
    }
   });

   $('#itype').on('change', function() {
   var application_status = $('#application_status').val();

   if(application_status == "Accepted"){
    $('.Appointed').show();
    } else{
    $('.Appointed').hide();
    }
   });

</script>
@endsection()