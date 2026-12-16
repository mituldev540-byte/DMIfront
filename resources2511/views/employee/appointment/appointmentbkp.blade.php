@extends('employee.employeelayouts.app')

@section('main-content')

<script>
    document.querySelectorAll('[data-toggle="tab"]').forEach(function (tabLink) {
    tabLink.addEventListener('click', function () {
        const activeTabId = this.getAttribute('href').substring(1); // Get tab ID
        document.getElementById('activeTab').value = activeTabId; // Update hidden field
    });
});

// Set the active tab on page load
window.addEventListener('DOMContentLoaded', function () {
    const activeTabId = new URLSearchParams(window.location.search).get('activeTab'); // Get active tab from URL
    if (activeTabId) {
        const tabLink = document.querySelector(`[href="#${activeTabId}"]`);
        const tabPane = document.getElementById(activeTabId);

        if (tabLink && tabPane) {
            document.querySelectorAll('.tab-pane').forEach(function (pane) {
                pane.classList.remove('active', 'in'); // Remove active class from all panes
            });

            document.querySelectorAll('li.active').forEach(function (li) {
                li.classList.remove('active'); // Remove active class from tabs
            });

            tabPane.classList.add('active', 'in'); // Activate the corresponding tab pane
            tabLink.parentElement.classList.add('active'); // Activate the tab link
        }
    }
});

</script>


<style>
    .nav.navbar-nav.navbar-right.time-box {
    width: 190px !important;
}
    .form-control:not(select):active, .form-control:not(select):focus, .form-control:not(select):focus:active {
    background-color: rgb(255,250,205) !important;
}
    .select2-container--default .select2-search--dropdown .select2-search__field {
    border: 1px solid #aaa;
    outline: none;
}
    .form-group >.control-label {
    margin-top: 5px;
}
.container-fluid {
    /* padding: 0px !important; */
    padding-right: 15px !important;
    padding-left: 15px !important;
}
  /* ====== */
  .panel .panel-body {
    padding: 5px !important;
    padding-top: 10px !important;
}
td.fc-day {
        background: #FFF !important;
        font-family: 'Roboto', sans-serif;
    }

    td.fc-today {
        background: #FFF !important;
        position: relative;
    }

    .fc-first th {
        font-family: 'Roboto', sans-serif;
        background: #9675ce !important;
        color: #FFF;
        font-size: 14px !important;
        font-weight: 500 !important;

    }

    .fc-event-inner {
        font-family: 'Roboto', sans-serif;
        background: #03a9f3 !important;
        color: #FFF !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        padding: 5px 0px !important;
    }

    .fc {
        direction: ltr;
        text-align: left;
    }

    .fc table {
        border-collapse: collapse;
        border-spacing: 0;
    }

    html .fc,
    .fc table {
        font-size: 1em;
        font-family: "Helvetica Neue", Helvetica;

    }

    .fc td,
    .fc th {
        padding: 0;
        vertical-align: top;
    }

    .fc-header td {
        white-space: nowrap;
        padding: 15px 10px 0px;
    }

    .fc-header-left {
        width: 25%;
        text-align: left;
    }

    .fc-header-center {
        text-align: center;
    }

    .fc-header-right {
        width: 25%;
        text-align: right;
    }

    .fc-header-title {
        display: inline-block;
        vertical-align: top;
        margin-top: -5px;
    }

    .fc-header-title h2 {
        margin-top: 8px;
        white-space: nowrap;
        font-size: 20Px;
        font-weight: 100;
        margin-bottom: 10px;
        font-family: 'Roboto', sans-serif;
    }

    span.fc-button {
        font-family: 'Roboto', sans-serif;
        border-color: #9675ce;
        color: #9675ce;
    }

    .fc-state-down,
    .fc-state-active {
        background-color: #9675ce !important;
        color: #FFF !important;
    }

    .fc .fc-header-space {
        padding-left: 10px;
    }

    .fc-header .fc-button {
        margin-bottom: 1em;
        vertical-align: top;
    }

    /* buttons edges butting together */

    .fc-header .fc-button {
        margin-right: -1px;
    }

    .fc-header .fc-corner-right,
    /* non-theme */
    .fc-header .ui-corner-right {
        /* theme */
        margin-right: 0;
        /* back to normal */
    }

    /* button layering (for border precedence) */

    .fc-header .fc-state-hover,
    .fc-header .ui-state-hover {
        z-index: 2;
    }

    .fc-header .fc-state-down {
        z-index: 3;
    }

    .fc-header .fc-state-active,
    .fc-header .ui-state-active {
        z-index: 4;
    }

    /* Content
    ------------------------------------------------------------------------*/
    .fc-content {
        clear: both;
        border: 1px solid #ababab;
        padding: 2px 5px;
        zoom: 1;
        /* for IE7, gives accurate coordinates for [un]freezeContentHeight */
    }

    .fc-view {
        width: 100%;
        overflow: hidden;
    }

    th.fc-day-header.fc-widget-header {
        background: #9675ce;
        color: #ffffff;
        line-height: 30px;
    }

    td.fc-day-top {
        height: 100px !important;
    }

    .fc-today .fc-day-number {
        background-color: #ff3b30;
        color: #FFFFFF;
        border-radius: 50%;
        font-size: 18px;
        margin: 2px;
        padding: 4px;
        width: 25px;
        height: 25px;
    }

    /* Cell Styles
    ------------------------------------------------------------------------*/

    /* <th>, usually */
    .fc-widget-content {
        /* <td>, usually */
        border: 1px solid #e5e5e5;
    }

    .fc-widget-header {
        border-bottom: 1px solid #EEE;
    }

    .fc-state-highlight {
        /* <td> today cell */
        /* TODO: add .fc-today to <th> */
        /* background: #fcf8e3; */
    }

    .fc-state-highlight>div>div.fc-day-number {
        background-color: #ff3b30;
        color: #FFFFFF;
        border-radius: 50%;
        margin: 4px;
    }

    .fc-cell-overlay {
        /* semi-transparent rectangle while dragging */
        background: #bce8f1;
        opacity: .3;
        filter: alpha(opacity=30);
        /* for IE */
    }

    .fc-button {
        position: relative;
        display: inline-block;
        padding: 0 .6em;
        overflow: hidden;
        height: 1.9em;
        line-height: 1.9em;
        white-space: nowrap;
        cursor: pointer;
    }

    .fc-state-default {
        /* non-theme */
        border: 1px solid;
    }

    .fc-state-default.fc-corner-left {
        /* non-theme */
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    }

    .fc-state-default.fc-corner-right {
        /* non-theme */
        border-top-right-radius: 4px;
        border-bottom-right-radius: 4px;
    }

    .fc-text-arrow {
        margin: 0 .4em;
        font-size: 2em;
        line-height: 23px;
        vertical-align: baseline;
        /* for IE7 */
    }

    .fc-button-prev .fc-text-arrow,
    .fc-button-next .fc-text-arrow {
        /* for ‹ › */
        font-weight: bold;
    }

    .fc-button .fc-icon-wrap {
        position: relative;
        float: left;
        top: 50%;
    }

    .fc-button .ui-icon {
        position: relative;
        float: left;
        margin-top: -50%;

        *margin-top: 0;
        *top: -50%;
    }


    .fc-state-default {
        border-color: #ff3b30;
        color: #ff3b30;
    }

    .fc-button-month.fc-state-default,
    .fc-button-agendaWeek.fc-state-default,
    .fc-button-agendaDay.fc-state-default {
        min-width: 67px;
        text-align: center;
        transition: all 0.2s;
        -webkit-transition: all 0.2s;
    }

    .fc-state-hover,
    .fc-state-down,
    .fc-state-active,
    .fc-state-disabled {
        color: #333333;
        background-color: #FFE3E3;
    }

    .fc-state-hover {
        color: #ff3b30;
        text-decoration: none;
        background-position: 0 -15px;
        -webkit-transition: background-position 0.1s linear;
        -moz-transition: background-position 0.1s linear;
        -o-transition: background-position 0.1s linear;
        transition: background-position 0.1s linear;
    }

    .fc-state-down,
    .fc-state-active {
        background-color: #ff3b30;
        background-image: none;
        outline: 0;
        color: #FFFFFF;
    }

    .fc-state-disabled {
        cursor: default;
        background-image: none;
        background-color: #FFE3E3;
        filter: alpha(opacity=65);
        box-shadow: none;
        border: 1px solid #FFE3E3;
        color: #ff3b30;
    }

    .fc-event-container>* {
        z-index: 8;
    }

    .fc-event-container>.ui-draggable-dragging,
    .fc-event-container>.ui-resizable-resizing {
        z-index: 9;
    }

    .fc-event {
        border: 1px solid #FFF;
        /* default BORDER color */
        background-color: #FFF;
        /* default BACKGROUND color */
        color: #919191;
        /* default TEXT color */
        font-size: 12px;
        cursor: default;
    }

    .fc-event.chill {
        background-color: #f3dcf8;
    }

    .fc-event.info {
        background-color: #c6ebfe;
    }

    .fc-event.important {
        background-color: #FFBEBE;
    }

    .fc-event.success {
        background-color: #BEFFBF;
    }

    .fc-event:hover {
        opacity: 0.7;
    }

    a.fc-event {
        text-decoration: none;
    }

    a.fc-event,
    .fc-event-draggable {
        cursor: pointer;
    }

    .fc-rtl .fc-event {
        text-align: right;
    }

    .fc-event-inner {
        width: 100%;
        height: 100%;
        overflow: hidden;
        line-height: 15px;
    }

    .fc-event-time,
    .fc-event-title {
        padding: 0 1px;
    }

    .fc .ui-resizable-handle {
        display: block;
        position: absolute;
        z-index: 99999;
        overflow: hidden;
        /* hacky spaces (IE6/7) */
        font-size: 300%;
        /* */
        line-height: 50%;
        /* */
    }

    .fc-event-hori {
        border-width: 1px 0;
        margin-bottom: 1px;
    }

    .fc-ltr .fc-event-hori.fc-event-start,
    .fc-rtl .fc-event-hori.fc-event-end {
        border-left-width: 1px;
        /*
    border-top-left-radius: 3px;
     border-bottom-left-radius: 3px;
    */
    }

    .fc-ltr .fc-event-hori.fc-event-end,
    .fc-rtl .fc-event-hori.fc-event-start {
        border-right-width: 1px;
        /*
    border-top-right-radius: 3px;
     border-bottom-right-radius: 3px;
    */
    }

    .fc-event-hori .ui-resizable-e {
        top: 0 !important;
        /* importants override pre jquery ui 1.7 styles */
        right: -3px !important;
        width: 7px !important;
        height: 100% !important;
        cursor: e-resize;
    }

    .fc-event-hori .ui-resizable-w {
        top: 0 !important;
        left: -3px !important;
        width: 7px !important;
        height: 100% !important;
        cursor: w-resize;
    }

    .fc-event-hori .ui-resizable-handle {
        _padding-bottom: 14px;
        /* IE6 had 0 height */
    }

    table.fc-border-separate {
        border-collapse: separate;
    }

    .fc-border-separate th,
    .fc-border-separate td {
        border-width: 1px 0 0 1px;
    }

    .fc-border-separate th.fc-last,
    .fc-border-separate td.fc-last {
        border-right-width: 1px;
    }


    .fc-border-separate tr.fc-last td {}

    .fc-border-separate .fc-week .fc-first {
        border-left: 0;
    }

    .fc-border-separate .fc-week .fc-last {
        border-right: 0;
    }

    .fc-border-separate tr.fc-last th {
        border-bottom-width: 1px;
        border-color: #cdcdcd;
        font-size: 16px;
        font-weight: 300;
        line-height: 30px;
    }

    .fc-border-separate tbody tr.fc-first td,
    .fc-border-separate tbody tr.fc-first th {
        border-top-width: 0;
    }

    .fc-grid th {
        text-align: center;
    }

    .fc .fc-week-number {
        width: 22px;
        text-align: center;
    }

    .fc .fc-week-number div {
        padding: 0 2px;
    }

    .fc-grid .fc-day-number {
        float: right;
        padding: 0 2px;
    }

    .fc-grid .fc-other-month .fc-day-number {
        opacity: 0.3;
        filter: alpha(opacity=30);
        /* for IE */
        /* opacity with small font can sometimes look too faded
     might want to set the 'color' property instead
     making day-numbers bold also fixes the problem */
    }

    .fc-grid .fc-day-content {
        clear: both;
        padding: 2px 2px 1px;
        /* distance between events and day edges */
    }

    /* event styles */

    .fc-grid .fc-event-time {
        font-weight: bold;
    }

    /* right-to-left */

    .fc-rtl .fc-grid .fc-day-number {
        float: left;
    }

    .fc-rtl .fc-grid .fc-event-time {
        float: right;
    }

    .fc-agenda table {
        border-collapse: separate;
    }

    .fc-agenda-days th {
        text-align: center;
    }

    .fc-agenda .fc-agenda-axis {
        width: 50px;
        padding: 0 4px;
        vertical-align: middle;
        text-align: right;
        white-space: nowrap;
        font-weight: normal;
    }

    .fc-agenda .fc-week-number {
        font-weight: bold;
    }

    .fc-agenda .fc-day-content {
        padding: 2px 2px 1px;
    }

    .fc-agenda-days .fc-agenda-axis {
        border-right-width: 1px;
    }

    .fc-agenda-days .fc-col0 {
        border-left-width: 0;
    }

    /* all-day area */

    .fc-agenda-allday th {
        border-width: 0 1px;
    }

    .fc-agenda-allday .fc-day-content {
        min-height: 34px;
        /* TODO: doesnt work well in quirksmode */
        _height: 34px;
    }

    /* divider (between all-day and slots) */

    .fc-agenda-divider-inner {
        height: 2px;
        overflow: hidden;
    }

    .fc-widget-header .fc-agenda-divider-inner {
        background: #eee;
    }

    /* slot rows */

    .fc-agenda-slots th {
        border-width: 1px 1px 0;
    }

    .fc-agenda-slots td {
        border-width: 1px 0 0;
        background: none;
    }

    .fc-agenda-slots td div {
        height: 20px;
    }

    .fc-agenda-slots tr.fc-slot0 th,
    .fc-agenda-slots tr.fc-slot0 td {
        border-top-width: 0;
    }

    .fc-agenda-slots tr.fc-minor th.ui-widget-header {
        *border-top-style: solid;
        /* doesn't work with background in IE6/7 */
    }

    /* Vertical Events
    ------------------------------------------------------------------------*/

    .fc-event-vert {
        border-width: 0 1px;
    }

    .fc-event-vert.fc-event-start {
        border-top-width: 1px;
        border-top-left-radius: 3px;
        border-top-right-radius: 3px;
    }

    .fc-event-vert.fc-event-end {
        border-bottom-width: 1px;
        border-bottom-left-radius: 3px;
        border-bottom-right-radius: 3px;
    }

    .fc-event-vert .fc-event-time {
        white-space: nowrap;
        font-size: 10px;
    }

    .fc-event-vert .fc-event-inner {
        position: relative;
        z-index: 2;
    }

    .fc-event-vert .fc-event-bg {
        /* makes the event lighter w/ a semi-transparent overlay  */
        position: absolute;
        z-index: 1;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #fff;
        opacity: .25;
        filter: alpha(opacity=25);
    }

    .fc .ui-draggable-dragging .fc-event-bg,
    /* TODO: something nicer like .fc-opacity */
    .fc-select-helper .fc-event-bg {
        display: none\9;
        /* for IE6/7/8. nested opacity filters while dragging don't work */
    }

    /* resizable */

    .fc-event-vert .ui-resizable-s {
        bottom: 0 !important;
        /* importants override pre jquery ui 1.7 styles */
        width: 100% !important;
        height: 8px !important;
        overflow: hidden !important;
        line-height: 8px !important;
        font-size: 11px !important;
        font-family: monospace;
        text-align: center;
        cursor: s-resize;
    }

    .fc-agenda .ui-resizable-resizing {
        /* TODO: better selector */
        _overflow: hidden;
    }

    thead tr.fc-first {
        background-color: #f7f7f7;
    }

    table.fc-header {
        background-color: #FFFFFF;
        border-radius: 6px 6px 0 0;
    }

    .fc-week .fc-day>div .fc-day-number {
        font-size: 15px;
        margin: 2px;
        min-width: 19px;
        padding: 6px;
        text-align: center;
        width: 30px;
        height: 30px;
    }

    .fc-sun,
    .fc-sat {
        color: #b8b8b8;
    }

    .fc-week .fc-day:hover .fc-day-number {
        background-color: #B8B8B8;
        border-radius: 50%;
        color: #FFFFFF;
        transition: background-color 0.2s;
    }

    .fc-week .fc-day.fc-state-highlight:hover .fc-day-number {
        background-color: #ff3b30;
    }

    .fc-button-today {
        border: 1px solid rgba(255, 255, 255, .0);
    }

    .fc-view-agendaDay thead tr.fc-first .fc-widget-header {
        text-align: right;
        padding-right: 10px;
    }

    .fc-event {
        background: #fff !important;
        color: #000 !important;
    }

    /* for vertical events */

    .fc-event-bg {
        display: none !important;
    }

    .fc-event .ui-resizable-handle {
        display: none !important;
    }

    .select2-container {
        width: 100% !important;
    }

    .fc-prev-button.fc-button {
        border: 2px solid #5120a7 !important;
        background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;
        color: #ffffff !important;
        margin-right: 5px !important;
        border-radius: 3px !important;
    }

    .fc-next-button.fc-button {
        border: 2px solid #5120a7 !important;
        background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;
        color: #ffffff !important;
        margin-left: 4px !important;
        border-radius: 3px !important;
    }

    .fc-myCustom1-button {
        background-image: none !important;
        border: 2px solid #5120a7 !important;
        margin-right: 4px !important;
    }
    .nav-tabs > li > a:hover {
        border-color: #075387;
        color: #075387;
        background-color: #0cd1f1 !important;
    }
    .fc-myCustom2-button {
        background-image: none !important;
        border: 2px solid #5120a7 !important;
    }

    .fc-toolbar.fc-header-toolbar {
        margin-bottom: 0px !important;
        padding: 3px 0px 10px;
    }

    .fc-daygrid-body table td[colspan="7"] {
    colspan: auto !important;
    display: table-cell !important;
}

.fc-day-grid-event .fc-content {
        white-space: wrap !important;
    }

    .fc-toolbar .fc-center>div {
        display: flex;
        align-items: center;
    }

    .fc-toolbar .fc-center>div h2 {
        font-size: 22px;
        margin: 0 5px;
    }

/* .dataTables_info {
    display: flex;
    justify-content: center;
    margin-bottom: 20px;
} */

.dataTables_paginate {
    width: 50%;
    margin-top: 10px !important;
}
.nav-tabs>li{

    width:25% !important;

    text-align:center !important;

}
.fc-toolbar h2{
    font-size: 21px;
    }
    .fc-header-center {
            text-align: center;
        }

        .fc-header-right {
            width: 25%;
            text-align: right;
        }

        .fc-header-title {
            display: inline-block;
            vertical-align: top;
            margin-top: -5px;
        }
    .fc-toolbar.fc-header-toolbar {
            margin-bottom: 0px !important;
            padding: 3px 0px 10px;
        }
    .fc-prev-button.fc-button {
            border: 2px solid #5120a7 !important;
            background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;
            color: #ffffff !important;
            margin-right: 5px !important;
            border-radius: 3px !important;
        }
.fc-today .fc-day-number {
        background-color: #ff3b30;
        color: #FFFFFF;
        border-radius: 50%;
        font-size: 18px;
        margin: 2px;
        padding: 4px;
        width: 25px;
        height: 25px;
    }
.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {

    background-color: #075387;

    color: #fff;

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

        .nav-justified{

            display: flex;

            justify-content: space-between;

            flex-wrap: wrap;

        }

        .form-tab label{

            padding: 0px 0px !important;

        }

        .input-symbol-percent {

            position: relative;

        }

        .input-symbol-percent input {

            padding-left:15px !important;

        }

        .input-symbol-percent:after {

            position: absolute;

            top: 3px;

            content:"$";

            left: 5px;

            font-size: 19px;

        }

        .nav-tabs.nav-justified > .active > a, .nav-tabs.nav-justified > .active > a:hover, .nav-tabs.nav-justified > .active > a:focus {

    color: #FFF;

    border: 2px solid #29abe2;

}

    </style>

    <style>

    .form-check{width: 50%;float: left;}

    #photo{

        display:none;

    }

    input[type=checkbox] + label {

    background: url(icon_checkbox.png) no-repeat left top;

    padding-left: 10px;

    margin-top: 3px;

    height: 25px;

}

input[type=checkbox], input[type=radio]{

    width: 20px;

    height: 20px;

}

.form-check{

    display:flex;

}

.form-horizontal .control-label{

    padding-top:0px;

}

.fc-prev-button.fc-button {

    border: 2px solid #5120a7 !important;

    background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

    color: #ffffff !important;

    margin-right: 5px !important;

    border-radius: 3px !important;

}

th.fc-day-header.fc-widget-header {

    background: #9675ce;

    color: #ffffff;

    line-height: 30px;

}

.fc-myCustom1-button {

    background-image: none !important;

    border: 2px solid #5120a7 !important;

    margin-right: 4px !important;

}

.fc-next-button.fc-button {

    border: 2px solid #5120a7 !important;

    background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

    color: #ffffff !important;

    margin-left: 4px !important;

    border-radius: 3px !important;

}

.fc-state-down, .fc-state-active {

    background-color: #9675ce !important;

    color: #FFF !important;

}

/* === */

.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
.fc-toolbar .fc-center > div {display: flex;align-items: center;}

.schedule-date  {display: flex;align-items: center;list-style: none;justify-content: center; padding-left: 0;}
.schedule-date > .s-date {display: flex;align-items: center;margin-right: 10px;}
.schedule-date > div  label {white-space: nowrap;margin: 0 7px;}
.schedule-date >  div  input {width: 200px;}

@media (max-width:1280px) {
    
    #tab2primary .table-responsive {overflow-x: hidden;}
    #tab2primary .table-responsive table{display: block; overflow-x: auto;}
}

@media (max-width: 1199px) {
    .fc-toolbar .fc-left,.fc-toolbar .fc-center, .fc-toolbar .fc-right {width: 100%;margin-bottom: 10px;}
}

@media (max-width:1040px) {
    .form-group.remind-box .col-xs-12 {width: 100%;}
    .form-group.remind-box .col-xs-5 {margin-left: 35px;width: 38%;margin-top: 5px;}
    ul#myTab {display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;}
    ul#myTab > li{width: 50% !important;}
}

@media (max-width: 991px) {
    .schedule-date > div input {width: 150px;}
}

@media (max-width: 880px) {
    .schedule-date{flex-wrap: wrap;row-gap: 10px;}
    .schedule-date > div{width: 100%;}
    .schedule-date > .s-date{width: 100%;flex-wrap: wrap;padding: 0 15px;}
    .schedule-date > div label{width: 100%;padding: 0;padding-top: 0px;margin: 0;margin-bottom: 5px !important;text-align: left !important;}
    .schedule-date > div input{width: 100%;margin: 0;margin-bottom: 5px !important;}
    .schedule-date > .search-btn {text-align: center;}
}

@media (max-width: 550px) {
    .form-group.remind-box .col-xs-5 {width: calc(100% - 35px);}
    
}
@media (max-width: 480px) {
    ul#myTab > li{width: 100% !important;}
}

@media (min-width:1200px) and (max-width:1400px){
	.form-group > .col-lg-6.col-md-8 {width: 55%;}
}
.select2-container--default .select2-selection--multiple {
    background-color: white;
    border: 2px solid #29abe2;
    border-radius: 0;
    cursor: text;
}
.btn-success, .btn-primary {
    color: #444 !important;
    font-weight: 600 !important;
    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;
    padding: 3px 10px !important;
    font-size: 16px !important;
    border-bottom: 1px solid #03876b !important;
}
.schedule-date >  div  input {
    width: 150px;
}

@media (max-width: 1629px) {
    .responsivel {
        display: flex;
        flex-direction: column;
    }

    .maincheck {
        display: flex;
    }

        .checktext {
        font-size: 15px !important;
        white-space: nowrap;
    }

        .responsivediv {
        width: 48%;
    }
        #notification, #reminder {
       top:0 !important;
    }
    
}
</style>

<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $userrights=DB::table('employees')->where('id',$employeeID)->first();
?>

<div class="main">

        <!-- MAIN CONTENT -->

        <section class="content-header">
            <h3 >Appointment</h3>
        </section>

        <div class="main-content">

            <div class="container-fluid">

                <div class="panel">

                    <!-- <div class="panel-heading">

                        <h3 class="panel-title text-center">Appointment</h3>

                    </div> -->

                    <div class="panel-body">    


@if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
<section class="content">

    <div class="row">

        <div class="col-md-12">

            <div class="box box-success">

                 <!-- <div class="box-header" style="padding:4px;">

              

                    <div class="box-tools pull-right">

                            <div class="table-title">

                                

                                </div>

                    </div>

                </div> -->

                <div class="">

                    <div class="with-nav-tabs panel-primary">

                        <div class="">

                            <ul class="nav nav-tabs" id="myTab">

                            @php
                                    $act = 'active';
                                    $inact = 'Inactive';

                                    if (request()->has('tab')) {
                                        $act = 'Inactive';
                                        $inact = 'active';
                                    }
                                @endphp                                                             

                                
                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <li class="{{$act}}"><a href="#tab1primary" data-toggle="tab">Appointment</a></li>
                                @else
                                @if($userrights->appointmentadd == '1')
                                <li class="{{$act}}"><a href="#tab1primary" data-toggle="tab">Appointment</a></li>
                                @endif
                                @endif

                                <li class="{{$inact}}s"><a data-toggle="tab" href="#tab2primary" class="hvr-shutter-in-horizontal">List of Appointment</a></li>

                                <li><a data-toggle="tab" href="#tab3primary" class="hvr-shutter-in-horizontal">Calendar</a></li>

                                <li><a data-toggle="tab" href="#tab4primary" class="hvr-shutter-in-horizontal">Schedule</a></li>

                                <!--    <li><a href="#tab3primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Time Sheet</a></li>-->

                            </ul>

                        </div>

                        <div class="panel-body">

                            <div class="tab-content">

                            @if ( session()->has('msg') )

                                        <div class="alert alert-danger alert-dismissable">{{session()->get('msg') }}</div>

                                    @endif

                                    

                                     @if ( session()->has('success') )

                                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                                    @endif

                                <div class="tab-pane fade in {{$act}}" id="tab1primary"style="padding-top: 0;">
                                
                                    <form method="post" action="{{route('appointments.store')}}" class="form-horizontal" id="appoinment_form" novalidate="novalidate">

                                    {{csrf_field()}}

                                       
                                        <div class="form-tab-title">

                                            <h4>New Appointment</h4>

                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3 " style="padding-right:0px;">Regarding 1:</label>
                                            <div class="col-lg-5 col-md-8">
                                                <div class="">
                                                <?php 
                                                        $getservices=DB::table('services')->get();
                                                        ?>
                                                        <select name="regarding" id="regarding" class="form-control fsc-input select2">
                                                            <option value="">---Select---</option>
                                                            
                                                            
                                                            @foreach ($getservices as $value) 
                                                            
                                                            <option value="{{$value->id}}">{{$value->service_name}}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="hidden" value="" id="regarding_shortname" name="regarding_shortname">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3 " style="padding-right:0px;">Sub :</label>
                                            <div class="col-lg-5 col-md-8">
                                                <div class="">
                                                    <select name="subType" id="subType" class="form-control fsc-input select2" placeholder="---Select---">
                                                        <option value="">---Select---</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                        $type_of_meetings = explode(',',Auth::user()->work_responsibility);
                                        @endphp
                                        <!-- Type of Appo Start -->

                                         <div class="form-group">

                                            <label class="control-label col-lg-4 col-md-3 ">Type of Appt :</label>

                                            <div class="col-lg-5 col-md-8">

                                                <div class="">

                                                <select name="type_of_meeting" id="type_of_meeting" class="form-control fsc-input type_of_meeting">
                                                    <option value="">---Select---</option>
                                                    
                                                            @php $i=0;
                                                            @endphp
                                                            @foreach ($work_type as $type)
                                                            @if ($type->worktype != 'Work')
                                                            @php $i++; @endphp
                                                            <option value="{{ $type->id }}" style="background-color: {{ $type->color }} !important;color: #000;">
                                                            {{ $type->worktype }}
                                                                </option>
                                                            @endif
                                                            @endforeach
                                                        </select>
                                                        
                                                </div>

                                            </div>

                                            <div class="col-xs-1 purchase_estimate_date-asterisktype_of_meeting error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                           </div>

                                        <!-- Type of Appo End -->

                                        <div class="form-group">

                                            <label class="control-label col-lg-4 col-md-3 ">Appointment With :</label>

                                            <div class="col-lg-5 col-md-8">
                                                <input type="text" readonly class="form-control fsc-input" value="{{Auth::user()->fname}} {{Auth::user()->mname}} {{Auth::user()->lname}}">
                                                <input type="hidden" name="employee" id="employee" value="{{Auth::user()->id}}">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3 ">Name :</label>

                                            <div class="col-lg-5 col-md-8">

                                                <div class="">

                                                    <select name="client_type" id="client_type" style="width:100%" class="form-control fsc-input select2" tabindex="-1">

                                                        <option value="">---Select---</option>

                                                        <option value="insurance_company">Insurance Company</option>

                                                        <option value="agent_broker">Agent / Broker</option>

                                                        <option value="member">Member</option>

                                                        <option value="others">Other</option>

                                                    </select>

                                                </div>

                                            </div>

                                            <div class="col-xs-1 purchase_estimate_date-asteriskclient_type error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                        </div>

                                        <div class="insurance_company form-group{{ $errors->has('type') ? ' has-error' : '' }}" style="display:none;">

                                            <label class="control-label col-lg-4 col-md-3 ">Insurance Company :</label>

                                            <div class="col-lg-5 col-md-8">

                                                <div class="">

                                                    <select name="insurance_company" id="insurance_company" class="form-control select2" style="width:100%">

                                                        <option value="">---Select---</option>

                                                        @foreach($insurance_company as $insurance)

                                                        <option value="{{$insurance->insuranceid}}">{{$insurance->insuranceid}} - {{$insurance->company_name}}</option>

                                                        @endforeach

                                                    </select>

                                                    <a href="https://domyinsurance.com/live/employee/insurancecompany" title="Insurance Company" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                        <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                    </a>

                                                </div>

                                            </div>

                                            <div class="col-xs-1 purchase_estimate_date-asteriskinsurance_company error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>

                                        </div>

                                        <div class="agent_brokers form-group{{ $errors->has('type') ? ' has-error' : '' }}" style="display:none;">                                        

                                            <label class="control-label col-lg-4 col-md-3 ">Agent / Broker :</label>
                                            <div class="col-lg-5 col-md-8">                                              

                                                <div class="">

                                                    <select name="agent_broker" id="agent_broker" class="form-control select2" style="width:100%">

                                                        <option value="">---Select---</option>

                                                        @foreach($agent_brokers as $agent)

                                                        <option value="{{$agent->agent_id}}">{{$agent->agent_id}} - {{$agent->fname}} {{$agent->mname}} {{$agent->lname}}</option>

                                                        @endforeach

                                                    </select>

                                                    <a href="https://domyinsurance.com/live/employee/empagent" title="Agent" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                        <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                    </a>

                                                </div>

                                            </div>

                                             <div class="col-xs-1 purchase_estimate_date-asteriskagent_broker error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>

                                        </div>

                                        <div class="members form-group{{ $errors->has('type') ? ' has-error' : '' }}" style="display:none;">
                                            <label class="control-label col-lg-4 col-md-3 ">Member :</label>
                                            <div class="col-lg-5 col-md-8">
                                                <div class="">

                                                    <select name="customer" id="customer" class="form-control select2" style="width:100%">

                                                        <option value="">---Select---</option>

                                                        @foreach($members as $member)

                                                        <option value="{{$member->filename}}">{{$member->filename}} - {{$member->fname}} {{$member->lname}}</option>

                                                        @endforeach

                                                    </select>

                                                        <a href="https://domyinsurance.com/live/employee/employeecustomer" title="Member" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                            <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                        </a>

                                                </div>
                                            </div>

                                            <div class="col-xs-1 purchase_estimate_date-asteriskcustomer error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>

                                        </div>

                                        <div class="dis_other_information" style="display: none;">
                                                <div class="form-group">
                                                    <label class="control-label col-lg-4 col-md-3 " style="padding-right:0px;">Other Name :</label>
                                                    <div class="col-lg-8 col-md-9">
                                                        <div class="row">
                                                            <div class="col-lg-7 col-md-9 ">
                                                                <input type="text" class="form-control wizard-required" id="other_details" name="other_details" placeholder="Enter Other Name">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Other Email :</label>
                                                    <div class="col-lg-8 col-md-9">
                                                        <div class="row">
                                                            <div class="col-lg-7 col-md-9 ">

                                                                <input type="text" class="form-control wizard-required" id="other_details" name="other_details_email" placeholder="Enter Other Email">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>


                                        <div class="form-group ">
                                            <label class="control-label col-lg-4 col-md-3 ">Appointment Date :</label>

                                            <div class="col-lg-5 col-md-8">
                                                <input type="text" id="startdate1" name="date" value="" class="form-control opendate" required="" autocomplete="off">
                                            </div>                                            
                                            <div class="col-xs-1 purchase_estimate_date-asteriskstartdate1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                         
                                        </div>

                                        <div class="form-group">
                                                
                                                <label class="control-label col-lg-4 col-md-3 " style="padding-right:0px;"> Telephone : </label>
                                                <div class="col-lg-8 col-md-9">
                                                    <div class="row tele-box">
                                                        <div class="col-lg-3 col-md-4 col-xs-4">
                                                            <input type="text" class="form-control wizard-required" id="phone_noother" name="other_details_phone" placeholder="Enter Other Phone">
                                                        </div>

                                                        <div class="col-lg-2 col-md-3 col-xs-4">
                                                            <select name="other_details_select" id="phone_noothers" class="form-control fsc-input" style="height:-1% !important">
                                                                <option value="">Select</option>
                                                                <option value="Business">Business
                                                                </option>
                                                                <option value="Mobile">Mobile
                                                                </option>
                                                                <option value="Home">Home</option>
                                                                <option value="Work">Work</option>
                                                                <option value="Office">Office
                                                                </option>
                                                                <option value="Other">Other</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-lg-2 col-md-2 col-xs-4">
                                                            <input type="text" class="form-control wizard-required" id="phone_nootherss" maxlength="6" name="other_details_ext" placeholder="Ext">
                                                        </div>
                                                    </div>

                                                </div>
                                                
                                            </div>

                                        <div class="form-group dis_appo_time " >

                                            <label class="control-label col-lg-4 col-md-3 ">Appointment Time (EST) :</label>

                                            <div class=" col-lg-5 col-md-8" id="ptime">

                                                <input type="time" name="time" class="timepicker form-control fsc-input">

                                            </div>

                                        </div>

                                        <div class="form-group">

                                            <label class="control-label col-lg-4 col-md-3 ">Participant :</label>

                                            <div class="col-lg-5 col-md-8">

                                                <select name="participants[]" id="participant" class="form-control fsc-input select2" multiple="" tabindex="-1" style="width:100%">

                                                    <option value="">Select</option>

                                                    @foreach($employee as $emp)

                                                        <option value="{{$emp->employee_id}}">{{$emp->fname.' '.$emp->mname.' '.$emp->lname }} </option>

                                                    @endforeach

                                                </select>

                                            </div>

                                        </div>

                                        <div class="form-group">

                                            <label class="control-label col-lg-4 col-md-3 ">Priority :</label>

                                            <div class="col-lg-5 col-md-8">

                                                <select name="priority" id="priority" class="form-control">

                                                    <option value="">Select</option>

                                                    <option value="Time Sensitive">Time Sensitive</option>

                                                    <option value="Urgent">Urgent</option>

                                                    <option value="Regular">Regular</option>
                                                   
                                                </select>

                                            </div>

                                            <div class="col-xs-1 purchase_estimate_date-asteriskpriority error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                        </div>

                                        

                                        <div class="form-group">

                                            <label class="control-label col-lg-4 col-md-3 ">Details1 :</label>

                                            <div class="col-lg-5 col-md-8">

                                                <textarea class="form-control" name="details"></textarea>

                                            </div>

                                        </div>
                                        <div class="form-group remind-box">
                                            <div class="col-lg-4 col-md-3"></div>
                                            <div class="col-lg-5 col-md-8">
                                                <div class="row responsivel">
                                                    <div class="col-lg-8 col-md-8 col-xs-12 maincheck">
                                                        <input type="checkbox" name="notification" id="notification" checked style="position: relative;top: 4px;">
                                                        <label class="control-label p_cmn_991 checktext"  for="notification">Participant Will Be Receive Notification</label>
                                                    </div>
                                                    <div class="col-lg-4  col-md-4 col-xs-5 responsivediv">
                                                        <select name="notificationreceive" id="alertOn" class="form-control">
                                                        <option value="">Select</option>
                                                        <option value="15">15 Min</option>
                                                        <option value="30" selected>30 Min</option>
                                                        <option value="60">60 Min (1 Hour)</option>
                                                        <option value="120">120 Min (2 Hour)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        

                                        <div class="form-group d-none  remind-box" id="reminder_component">
                                            <div class="col-lg-4 col-md-3"></div>
                                                <div class="col-lg-5 col-md-8">
                                                <div class="row responsivel">
                                                    <div class="col-lg-8 col-md-8 col-xs-12 maincheck" >
                                                        <input type="checkbox" name="reminder" id="reminder" checked style="position: relative;top: 4px;">
                                                        <label class="control-label p_cmn_991 checktext"  for="reminder">Client Will Be Receive Reminder</label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4  col-xs-5 responsivediv">
                                                        <select name="alertOn" id="alertOn" class="form-control">
                                                            <option value="1">One day before</option>
                                                            <option value="2">Two days before</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-tab-button">
                                            <div class="btn-box">
                                                <ul>
                                                    <li><button type="submit" class="btn_new_save btn-primary1" style="padding:0px !important; width:78px !important; height:26px !important;margin: 0px;">Create</button></li>
                                                    <li><a href="#" class="btn_new_cancel" style="margin: 0px;">Cancel </a></li>
                                                </ul>
                                            </div>
                                        </div>

                                    </form>

                                </div>
                                

                                <div class="tab-pane fade {{$inact}} in" id="tab2primary">

                                    <div class="col-md-12" style="padding:0px;">

                                        <div class="table-responsive">

                                            <table class="table table-hover table-bordered" id="sampleTable345">
                                                <thead>
                                                    <tr>
                                                        <th width="4%">No.</th>
                                                        <th width="8%">Priority</th>
                                                        <th width="10%">Appt. Date</th>
                                                        <th width="15%">Appt. Time</th>
                                                        <th width="6%">Type</th>
                                                        <th width="18%">Name</th>
                                                        <th width="9%">Regards</th>
                                                        <th width="12%">Appt. With</th>
                                                        <th width="8%">Appt.By</th>
                                                        <th width="8%" style="min-width: 60px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($appointments as $appo)
                                                    @php
                                                        $color = "#fff";
                                                        if($appo['priority'] == "Time Sensitive") {
                                                            $color = "#ffcccb";
                                                        } elseif($appo['priority'] == "Urgent") {
                                                            $color = "#98FB98";
                                                        }
                                                    @endphp
                                                    <tr style="background-color:{{$color}}">
                                                        <td class="text-center"  style="text-align:center;">{{$loop->index + 1}}</td>
                                                        <td class="text-center">{{$appo['priority']}}</td>
                                                        <td style="text-align:center;">{{date('m/d/Y',strtotime($appo->startdate))}}</td>
                                                        <td class="text-center" style="text-align:center;">{{$appo['starttime']}} / <br> {{$appo['endtime']}}</td>
                                                        <td class="text-center"><span data-toggle="tooltip" data-placement="top" title="{{ $appo['work_type'] }}">{{$appo['work_type_id']}}</span></td>
                                                        <td >
                                                            @if($appo['client_type'] == "insurance_company")
                                                                <b> Insurance Company :</b>
                                                                @php
                                                                    $insurancecompany = DB::table('insurancecompany')->select('company_name')->where('insuranceid', $appo['client_id'])->first();
                                                                    echo $insurancecompany ? $insurancecompany->company_name .'('.$appo['client_id'].')' : 'Not Found';
                                                                @endphp
                                                            @elseif($appo['client_type'] == "agent_broker")
                                                                <b> Agent / Broker :</b>
                                                                @php
                                                                    $agent = DB::table('agents')->select('fname', 'lname')->where('agent_id', $appo['client_id'])->first();
                                                                    echo $agent ? $agent->fname.' '.$agent->lname.'('.$appo['client_id'].')' : 'Not Found';
                                                                @endphp
                                                            @elseif($appo['client_type'] == "member")
                                                                <b> Member :</b>
                                                                @php
                                                                    $member = DB::table('customers')->select('company_name')->where('filename', $appo['client_id'])->first();
                                                                    echo $member ? $member->company_name.'('.$appo['client_id'].')' : 'Not Found';
                                                                @endphp
                                                                @else
                                                                <b> Other :</b>

                                                                {{$appo['other_details']}}

                                                            @endif
                                                        </td>
                                                        <td><?php
                                                                $servicename = DB::table('services')
                                                                    ->where('id', '=', $appo['regarding'])
                                                                    ->first();

                                                                echo $servicename->service_name ?? '';
                                                                ?></td>
                                                        <td class="text-center">
                                                        <?php
                                                            if(isset($appo['appo_with']))
                                                            {
                                                                 $emp_details = DB::table('employees')->select('employee_id','fname','mname','lname')->where('id','=',$appo['appo_with'])->first();

                                                                if(!empty($emp_details))
                                                                {
                                                                    echo $emp_details->fname." ".$emp_details->mname." ". $emp_details->lname;
                                                                }
                                                            }

                                                            ?>
                                                        </td>
                                                        <td>
                                                        <?php
                                                            if($appo['appointment_by']==''){

                                                      		echo "New Client";

                                                      	}else{

                                                      		echo $appo['appointment_by'];

                                                      	}
                                                        ?>
                                                        </td>
                                                        <td class="text-center" style="display: flex; margin-bottom: 10px;">
                                                        <?php if($appo['client_type']=="insurance_company"){?> 
                                                            <a class="btn-action" 
                                                                style="color:#23527c; margin-top: 4px;" 
                                                                href="#" 
                                                                onclick="showCalendarOptions(
                                                                    '{{ $appo['work_type'] }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['starttime'])->format('Ymd\THis') }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['endtime'])->format('Ymd\THis') }}', 
                                                                    '{{ $appo['client_id'] . ' ' . $insurancecompany->company_name . ' ' .  $servicename->service_name}}'
                                                                )">
                                                                <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <?}else if($appo['client_type']=="agent_broker"){?>
                                                            <a class="btn-action" 
                                                                style="color:#23527c; margin-top: 4px;" 
                                                                href="#" 
                                                                onclick="showCalendarOptions(
                                                                    '{{ $appo['work_type'] }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['starttime'])->format('Ymd\THis') }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['endtime'])->format('Ymd\THis') }}', 
                                                                    '{{ $appo['client_id'] . ' ' . $agent->fname.' '.$agent->lname . ' ' .  $servicename->service_name}}'
                                                                )">
                                                                <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <?php }else if($appo['client_type']=="member") { ?>
                                                            <a class="btn-action" 
                                                                style="color:#23527c; margin-top: 4px;" 
                                                                href="#" 
                                                                onclick="showCalendarOptions(
                                                                    '{{ $appo['work_type'] }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['starttime'])->format('Ymd\THis') }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['endtime'])->format('Ymd\THis') }}', 
                                                                    {{ $appo['client_id'] . ' ' . (isset($member->company_name) ? $member->company_name : '') . ' ' . ($servicename->service_name ?? '') }}
                                                                )">
                                                                <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <?php } ?>
                                                            <div id="calendarModal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:20px; box-shadow:0px 4px 6px rgba(0,0,0,0.1); border-radius:8px; text-align:center; z-index:1000;">
                                                                <p style="font-size:16px; font-weight:bold; margin-bottom:15px;">Choose Calendar</p>
                                                                <button onclick="addToGoogleCalendar()" style="background:#4285F4; color:white; border:none; padding:10px 20px; margin:5px; cursor:pointer; border-radius:5px;">Add to Google Calendar</button>
                                                                <button onclick="addToOutlookCalendar()" style="background:#0078D4; color:white; border:none; padding:10px 20px; margin:5px; cursor:pointer; border-radius:5px;">Add to Outlook Calendar</button>
                                                                <br/>
                                                                <button onclick="closeCalendarModal()" style="margin-top:10px; background:#ccc; border:none; padding:8px 15px; cursor:pointer; border-radius:5px;">Cancel</button>
                                                            </div>
                                                            <?php if($appo['appointment_by'] =="employee"){?>
                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <a class="btn-action btn-view-edit" href="{{ route('appointments.edit', $appo['id']) }}"><i class="fa fa-edit"></i></a>
                                                            @else
                                                            @if($userrights->appointmentedit == '1' || $userrights->edit_Appointment == '1')
                                                            <a class="btn-action btn-view-edit" href="{{ route('appointments.edit', $appo['id']) }}"><i class="fa fa-edit"></i></a>
                                                            @else
                                                            <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                                                            @endif
                                                            @endif
                                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) { event.preventDefault(); document.getElementById('delete-id-{{$appo['id']}}').submit(); } else { event.preventDefault(); }" href=""><i class="fa fa-trash"></i></a>
                                                            @else
                                                            @if($userrights->appointmentdelete == '1' || $userrights->delete_Appointment == '1')
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) { event.preventDefault(); document.getElementById('delete-id-{{$appo['id']}}').submit(); } else { event.preventDefault(); }" href=""><i class="fa fa-trash"></i></a>
                                                            @else
                                                            <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                                                            @endif
                                                            @endif
                                                            <form action="{{ route('appointments.destroy', $appo['id']) }}" method="post" style="display:none" id="delete-id-{{$appo['id']}}">
                                                                {{ csrf_field() }} {{ method_field('DELETE') }}
                                                            </form>
                                                            <?}?>
                                                        </td>
                                                    </tr>
                                                    @endforeach    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>

                                <!-- <div class="tab-pane fade " id="tab3primary">

                                <div id="calendar"></div>

                                </div>

                                <div class="tab-pane fade" id="tab4primary"> -->

                                <div class="tab-pane fade" id="tab3primary">
                                        <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                                            @foreach ($work_type as $type)
                                                <div style="display: flex; align-items: center; gap: 10px;">
                                                    <span>{{ $type->worktype }}</span>
                                                    <label style="background-color: {{ $type->color }}; display: inline-block; width: 50px; height: 20px; border: 1px solid #000;"></label>
                                                </div>
                                                @if (!$loop->last) 
                                                    
                                                @endif
                                            @endforeach
                                        </div>

                                        <div id="calendar"></div>
                                    </div>

                                   @if (isset($_REQUEST['startdate']) && isset($_REQUEST['enddate']))
                                    <div class="tab-pane fade active in" id="tab4primary">
                                    @else
                                    <div class="tab-pane fade" id="tab4primary">
                                    @endif

                            

                                <form enctype="multipart/form-data" class="form-horizontal changepassword" action="" id="changepassword" method="GET"> 

                                    <input type="hidden" name="_token" value="Gd5OPhBDF4ABT6X54ZyiuRUKcgX8XVnZSadckJ6i">
                                    <input type="hidden" id="activeTab" name="activeTab" value="tab4primary">

                                  <div class="row">

                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                    

                                      <div class="form-group ">
                                        <div class="schedule-date">
                                            <div class="s-date">
                                                <label for="focusedinput" class="control-label">Schedule Date : </label>
                                                <input class="form-control opendate" name="startdate" id="startdate" type="text">
                                                <label for="focusedinput" class="col-sm-1 col-xs-2 control-label text-center m_top_767">To</label>
                                                <input class="form-control opendate" name="enddate" id="enddate1" type="text">
                                            </div>
                                            <div class="search-btn">
                                                <button class="btn-success btn" type="submit" name="search" style="margin: 0;"> Search</button>
                                            </div>
                                        </div>

                                        

                                      </div>


                                    </div>

                                  </div>

                                

                                  <br>

                            </form>
                            
                                        @if (isset($_REQUEST['startdate']) && isset($_REQUEST['enddate']))
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <?php
                                                        $start = date("d", strtotime($_REQUEST['startdate']));
                                                        $m = date("m", strtotime($_REQUEST['startdate']));
                                                        $y = date("Y", strtotime($_REQUEST['startdate']));
                                                        $start1 = date("d", strtotime($_REQUEST['enddate']));
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                        ?>
                                                            <th><?php echo $m . '-' . $p; ?></th>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    <tr>
                                                        <th>Emp. #</th>
                                                        <th>Emp. Name</th>
                                                        <th></th>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <th><?php echo substr(date('l', strtotime($today)), 0, 3); ?></th>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($emp1 as $em)
                                                    <tr>
                                                        <td>{{ $em->employee_id }}</td>
                                                        <td>{{ $em->fname . ' ' . $em->mname . ' ' . $em->lname }}
                                                        </td>
                                                        <td>In</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $in = date('H:i', strtotime($em2->emp_in)); ?>
                                                                @if ($today == $em2->emp_in_date)
                                                                @if ($em2->emp_in == null)
                                                                --
                                                                @else{{ date('g:i a', strtotime($in)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Out</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;

                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $out = date('H:i', strtotime($em2->emp_out)); ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->emp_out == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($out)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>L In</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $lunch_in = date('H:i', strtotime($em2->launch_in)); ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->launch_in == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($lunch_in)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>L Out</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $lunch_out = date('H:i', strtotime($em2->launch_out));
                                                                ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->launch_out == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($lunch_out)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>L1 In</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $lunch_in1 = date('H:i', strtotime($em2->launch_in_second)); ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->launch_in_second == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($lunch_in1)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>L1 Out</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $lunch_out1 = date('H:i', strtotime($em2->launch_out_second));
                                                                ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->launch_out_second == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($lunch_out1)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    @endforeach

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>

                                                        <td>Total Hours : <b> {{ number_format($sum, 2) }}</b></td>

                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        @else
                                        @endif

                        

         

                        </div>

                        

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="app_rules" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal">×</button>

                    <h4 class="modal-title">Appointment Rules</h4>

                  </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="input_rules">

                            <div class="col-xs-12" style="margin-bottom:10px;">

                                <div class="col-xs-1 text-center" style="padding-top:7px;">1.</div>

                                <div class="col-xs-10">

                                    <input type="text" class="form-control">

                                </div>

                                <div class="col-xs-1"><a class="btn btn-primary" id="add_rule"><i class="fa fa-plus"></i></a></div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-primary btn_new_save" style="width: auto;display: initial;margin-bottom: 0px;padding: 5px 16px;">Save</button>

                    <button class="btn btn-danger btn_new_cancel" data-dismiss="modal" aria-hidden="true" style="width: auto;display: initial;margin-bottom: 0px;padding: 5px 16px;">Close</button>

                </div>

            </div>

        </div>

    </div>

    </section>
    @else
    @if($userrights->appointmentviews == '1')
    <section class="content">

    <div class="row">

        <div class="col-md-12">

            <div class="box box-success">

                 <div class="box-header" style="padding:4px;">

              

              <div class="box-tools pull-right">

                  <div class="table-title">

                    

                    </div>

              </div>

            </div>

                <div class="col-md-12">

                    <div class="panel with-nav-tabs panel-primary">

                        <div class="panel-heading">

                            <ul class="nav nav-tabs" id="myTab">

                           @php
                                $act = 'active';
                                $inact = 'Inactive';

                                @if(request()->has('tab'))
                                    $act = 'Inactive';
                                    $inact = 'active';
                                @endif
                            @endphp 
                            
                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <li class="{{$act}}"><a href="#tab1primary" data-toggle="tab">Appointment</a></li>
                                @else
                                @if($userrights->appointmentadd == '1')
                                <li class="{{$act}}"><a href="#tab1primary" data-toggle="tab">Appointment</a></li>
                                @endif
                                @endif

                                <li class="{{$inact}}s"><a data-toggle="tab" href="#tab2primary" class="hvr-shutter-in-horizontal">List of Appointment</a></li>

                                <li><a data-toggle="tab" href="#tab3primary" class="hvr-shutter-in-horizontal">Calendar</a></li>

                                <li><a data-toggle="tab" href="#tab4primary" class="hvr-shutter-in-horizontal">Schedule</a></li>

                                <!--    <li><a href="#tab3primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Time Sheet</a></li>-->

                            </ul>

                        </div>

                        <div class="panel-body">

                            <div class="tab-content">

                            @if ( session()->has('msg') )

                                        <div class="alert alert-danger alert-dismissable">{{session()->get('msg') }}</div>

                                    @endif

                                    

                                     @if ( session()->has('success') )

                                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                                    @endif

                                <div class="tab-pane fade in {{$act}}" id="tab1primary">
                                
                                    <form method="post" action="{{route('appointments.store')}}" class="form-horizontal" id="appoinment_form" novalidate="novalidate">

                                    {{csrf_field()}}

                                       
                                        <div class="form-tab-title">

                                            <h4>New Appointment</h4>

                                        </div>

                                        <div class="form-group">

                                            <label class="control-label col-lg-3 col-md-3 p_cmn_991" style="padding-right:0px;">Regarding   :</label>

                                            <div class="col-lg-8 col-md-9">

                                            <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <?php 
                                                        $getservices=DB::table('services')->get();
                                                        ?>
                                                        <select name="regarding" id="regarding" class="form-control fsc-input">
                                                            <option value="">---Select---</option>
                                                            
                                                            
                                                            @foreach ($getservices as $value) 
                                                            
                                                            <option value="{{$value->id}}">{{$value->service_name}}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="hidden" value="" id="regarding_shortname" name="regarding_shortname">
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskregarding error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                               

                                            </div>
                                            

                                        </div>
                                        <div class="form-group">

                                            <label class="control-label col-lg-3 col-md-3 p_cmn_991" style="padding-right:0px;">Sub :</label>

                                            <div class="col-lg-8 col-md-9">

                                            <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <select name="subType" id="subType" class="form-control fsc-input select2" placeholder="---Select---">
                                                                <option value="">---Select---</option>
                                                            </select>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskregarding error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                               

                                            </div>
                                          

                                        </div>
                                        @php

                                        $type_of_meetings = explode(',',Auth::user()->work_responsibility);

                                        @endphp

                                        <!-- Type of Appo Start -->

                                        
                                           <div class="form-group">

                                            <label class="control-label col-lg-3 col-md-3 p_cmn_991" style="padding-right:0px;">Type of Appt :</label>

                                            <div class="col-lg-8 col-md-9">

                                            <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <select name="type_of_meeting" id="type_of_meeting" class="form-control fsc-input type_of_meeting">
                                                    <option value="">---Select---</option>
                                                    
                                                        @php $i=0;
                                                        @endphp
                                                        @foreach ($work_type as $type)
                                                        @if ($type->worktype != 'Work')
                                                        @php $i++; @endphp
                                                        <option value="{{ $type->id }}" style="background-color: {{ $type->color }} !important;color: #000;">
                                                        {{ $type->worktype }}
                                                            </option>
                                                        @endif
                                                        @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskregarding error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                               

                                            </div>
                                          

                                        </div>

                                        <!-- Type of Appo End -->
                                        <div class="form-group">

                                            <label class="control-label col-lg-3 col-md-3 p_cmn_991" style="padding-right:0px;">Appointment With  :</label>

                                            <div class="col-lg-8 col-md-9">

                                            <div class="row">
                                                     <div class="col-lg-7 col-md-9">

                                                <input type="text" readonly class="form-control fsc-input" value="{{Auth::user()->fname}} {{Auth::user()->mname}} {{Auth::user()->lname}}">

                                                <input type="hidden" name="employee" id="employee" value="{{Auth::user()->id}}">

                                            </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskregarding error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                               

                                            </div>
                                          

                                        </div>
                                        <div class="form-group">

                                            <label class="control-label col-lg-3 col-md-3 p_cmn_991" style="padding-right:0px;">Name :</label>

                                            <div class="col-lg-8 col-md-9">

                                            <div class="row">
                                                     <div class="col-lg-7 col-md-9">

                                                 <select name="client_type" id="client_type" style="width:100%" class="form-control fsc-input select2" tabindex="-1">

                                                        <option value="">---Select---</option>

                                                        <option value="insurance_company">Insurance Company</option>

                                                        <option value="agent_broker">Agent / Broker</option>

                                                        <option value="member">Member</option>

                                                    </select>

                                            </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskregarding error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                               

                                            </div>
                                          

                                        </div>
                                         
                                        

                                        <div class="insurance_company form-group{{ $errors->has('type') ? ' has-error' : '' }}" style="display:none;">
                                        
                                            <label class="control-label col-lg-3 col-md-3  p_cmn_991" style="padding-right:0px;">Insurance Company :</label>
                                            <div class="col-lg-8 col-md-9">
                                            <div class="row">
                                                <div class="col-lg-7 col-md-9">
                                                    <select name="insurance_company" id="insurance_company" class="form-control select2" style="width:100%">

                                                        <option value="">---Select---</option>

                                                        @foreach($insurance_company as $insurance)

                                                        <option value="{{$insurance->insuranceid}}">{{$insurance->insuranceid}} - {{$insurance->company_name}}</option>

                                                        @endforeach

                                                    </select>

                                                    <a href="https://domyinsurance.com/live/employee/insurancecompany" title="Insurance Company" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                     <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                    </a>
                                                        
                                                </div>

                                            </div>

                                            <div class="col-lg-1 purchase_estimate_date-asteriskinsurance_company error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                            </div>
                                        </div>

                                        <div class="agent_brokers form-group{{ $errors->has('type') ? ' has-error' : '' }}" style="display:none;">

                                         

                                            <label class="control-label col-lg-3 col-md-3  p_cmn_991" style="padding-right:0px;">Agent / Broker :</label>
                                            <div class="col-lg-8 col-md-9">
                                            <div class="row">

                                               

                                                <div class="col-lg-7 col-md-9">

                                                    <select name="agent_broker" id="agent_broker" class="form-control select2" style="width:100%">

                                                        <option value="">---Select---</option>

                                                        @foreach($agent_brokers as $agent)

                                                        <option value="{{$agent->agent_id}}">{{$agent->agent_id}} - {{$agent->fname}} {{$agent->mname}} {{$agent->lname}}</option>

                                                        @endforeach

                                                    </select>

                                                    <a href="https://domyinsurance.com/live/employee/empagent" title="Agent" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                     <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                    </a>

                                                </div>

                                            </div>

                                             <div class="col-lg-1 purchase_estimate_date-asteriskagent_broker error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                            </div>
                                        </div>

                                        <div class="members form-group{{ $errors->has('type') ? ' has-error' : '' }}" style="display:none;">

                                         

                                            <label class="control-label col-lg-3 col-md-3  p_cmn_991" style="padding-right:0px;">Member :</label>
                                                <div class="col-lg-8 col-md-9">
                                            <div class="row">

                                               

                                                <div class="col-lg-7 col-md-9">

                                                    <select name="customer" id="customer" class="form-control select2" style="width:100%">

                                                        <option value="">---Select---</option>

                                                        @foreach($members as $member)

                                                        <option value="{{$member->filename}}">{{$member->filename}} - {{$member->fname}} {{$member->lname}}</option>

                                                        @endforeach

                                                    </select>

                                                    <a href="https://domyinsurance.com/live/employee/employeecustomer" title="Agent" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                     <img src="https://domyinsurance.com/live/storage/insuranceCompanylogo/Conv.png" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                    </a>

                                                </div>

                                            </div>

                                             <div class="col-lg-1 purchase_estimate_date-asteriskcustomer error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                            </div>
                                        </div>

                                        <div class="form-group ">

                                           
                                            
                                                    <label class="control-label col-lg-3 col-md-3 col-xs-12 p_cmn_991" style="padding-right:0px;">Appointment Date :</label>
                                                     <div class="col-lg-8 col-md-9">
                                                        <div class="row">
                                                            <div class="col-lg-7 col-md-9">
                                                                <input type="text" id="startdate1" name="date" value="" class="form-control opendate" required="" autocomplete="off">
                                                                 
                                                            </div>
                                                           <div class="col-lg-1 purchase_estimate_date-asteriskregarding error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                        </div>
                                                       
                                                      </div>
                                                
                                           

                                        </div>
                                            <div class="form-group">
                                                
                                                <label class="control-label col-lg-3 col-md-3 " style="padding-right:0px;"> Telephone : </label>
                                                <div class="col-lg-8 col-md-9">
                                                    <div class="row tele-box">
                                                        <div class="col-lg-2 col-md-4 col-xs-4">
                                                            <input type="text" class="form-control wizard-required" id="phone_noother" name="other_details_phone" placeholder="Enter Other Phone">
                                                        </div>

                                                        <div class="col-lg-2 col-md-3 col-xs-4">
                                                            <select name="other_details_select" id="phone_noothers" class="form-control fsc-input" style="height:-1% !important">
                                                                <option value="">Select</option>
                                                                <option value="Business">Business
                                                                </option>
                                                                <option value="Mobile">Mobile


                                                                
                                                                </option>
                                                                <option value="Home">Home</option>
                                                                <option value="Work">Work</option>
                                                                <option value="Office">Office
                                                                </option>
                                                                <option value="Other">Other</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-lg-2 col-md-2 col-xs-4">
                                                            <input type="text" class="form-control wizard-required" id="phone_nootherss" maxlength="6" name="other_details_ext" placeholder="Ext">
                                                        </div>
                                                    </div>

                                                </div>
                                                
                                            </div>
                                        <div class="form-group ">
                                             <label class="control-label col-lg-3 col-md-3 col-xs-12 left_991 p_cmn_991" style="padding-right:0px;">Appointment Time (EST) :</label>
                                            <div class="col-lg-8 col-md-9 dis_appo_time" >

                                                <div class="row">

                                                   

                                                    <div class="col-lg-7 col-md-9" id="ptime">

                                                    <input type="time" name="time" class="timepicker form-control fsc-input">

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                        

                                        <div class="form-group">

                                            <label class="control-label col-lg-3 col-md-3 p_cmn_991" style="padding-right:0px;">Participant :</label>

                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                  <div class="col-lg-7 col-md-9">
                                                        <select name="participants[]" id="participant" class="form-control fsc-input select2" multiple="" tabindex="-1" style="width:100%">

                                                            <option value="">Select</option>

                                                            @foreach($employee as $emp)

                                                                <option value="{{$emp->employee_id}}">{{$emp->fname.' '.$emp->mname.' '.$emp->lname }} </option>

                                                            @endforeach

                                                        </select>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="form-group">

                                            <label class="control-label col-lg-3 col-md-3 p_cmn_991" style="padding-right:0px;">Priority :</label>

                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                  <div class="col-lg-7 col-md-9">
                                                    <select name="priority" id="priority" class="form-control select2">

                                                        <option value="">Select</option>

                                                        <option value="Time Sensitive">Time Sensitive</option>

                                                        <option value="Urgent">Urgent</option>

                                                        <option value="Regular">Regular</option>
                                                    
                                                    </select>
                                                   </div>
                                                      <div class="col-lg-1 purchase_estimate_date-asteriskregarding error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                             
                                            </div>

                                           

                                        </div>

                                        

                                         <div class="form-group">

                                            <label class="control-label col-lg-3 col-md-3 p_cmn_991" style="padding-right:0px;">Details :</label>

                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                  <div class="col-lg-7 col-md-9">
                                                <textarea class="form-control" name="details"></textarea>

                                            </div>
                                            </div>
                                            </div>

                                        </div>
                                        <div class="form-group remind-box">
                                            <div class="col-lg-3 col-md-3"></div>
                                            <div class="col-lg-5 col-md-8">
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-8 col-xs-12">
                                                        <input type="checkbox" name="notification" id="notification" checked>
                                                        <label class="control-label p_cmn_991"  for="notification">Participant Will Be Receive Notification</label>
                                                    </div>
                                                    <div class="col-lg-4  col-md-4 col-xs-5">
                                                        <select name="notificationreceive" id="alertOn" class="form-control">
                                                        <option value="">Select</option>
                                                        <option value="15">15 Min</option>
                                                        <option value="30" selected>30 Min</option>
                                                        <option value="60">60 Min (1 Hour)</option>
                                                        <option value="120">120 Min (2 Hour)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        
                                     

                                                <div class="form-group d-none" id="reminder_component">
                                                    <div class="col-lg-3 col-md-3"></div>
                                                    <div class="col-lg-5 col-md-8">
                                                    <div class="row">
                                                    <div class="col-lg-6 col-md-8 ">
                                                        <input type="checkbox" name="reminder" id="reminder" checked>
                                                        <label class="control-label p_cmn_991" style="padding-right:0px;padding-left:35px; padding-top:0 !important;" for="reminder">Client Will Be Receive Reminder</label>
                                                    </div>
                                                    <div class="col-lg-4  col-md-4 col-xs-5">
                                                        <select name="alertOn" id="alertOn" class="form-control">
                                                            <option value="1">One day before</option>
                                                            <option value="2">Two days before</option>
                                                        </select>
                                                    </div>
                                                    </div>
                                                </div>
                                                </div>

                                        

                                         <div class="form-tab-button">

                                        <div class="col-md-7 col-md-offset-3" style="margin-left: 23.7%;">

                                            <button type="submit" class="btn_new_save btn-primary1" style="padding:0px !important; width:78px !important; height:26px !important;margin-left: 72px;">Create</button>

                                            <a href="#" class="btn_new_cancel" style="margin-left: 172px;margin-top: -28px;">

                                                Cancel </a>

                                        </div>

                                    </div>

                                    </form>

                                </div>
                                

                                <div class="tab-pane fade {{$inact}} in" id="tab2primary">

                                    <div class="col-md-12" style="padding:0px;">

                                        <div class="table-responsive">

                                            <table class="table table-hover table-bordered" id="sampleTable345">
                                                <thead>
                                                    <tr>
                                                        <th width="4%">No.</th>
                                                        <th width="8%">Priority</th>
                                                        <th width="10%">Appt. Date</th>
                                                        <th width="15%">Appt. Time</th>
                                                        <th width="6%">Type</th>
                                                        <th width="18%">Name</th>
                                                        <th width="9%">Regards</th>
                                                        <th width="12%">Appt. With</th>
                                                        <th width="8%">Appt.By</th>
                                                        <th width="8%">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($appointments as $appo)
                                                    @php
                                                        $color = "#fff";
                                                        if($appo['priority'] == "Time Sensitive") {
                                                            $color = "#ffcccb";
                                                        } elseif($appo['priority'] == "Urgent") {
                                                            $color = "#98FB98";
                                                        }
                                                    @endphp
                                                    <tr style="background-color:{{$color}}">
                                                        <td class="text-center">{{$loop->index + 1}}</td>
                                                        <td class="text-center">{{$appo['priority']}}</td>
                                                        <td style="text-align:center;">{{date('m/d/Y',strtotime($appo->startdate))}}</td>
                                                        <td class="text-center">{{$appo['starttime']}} / {{$appo['endtime']}}</td>
                                                        <?php $worktypes = DB::table('appoinment_wotktype')->where('id', $appo->type_of_meeting)->first();?>
                                                        <td class="text-center">{{$worktypes->worktype}}</td>
                                                        <td>
                                                            @if($appo['client_type'] == "insurance_company")
                                                                <b> Insurance Company :</b>
                                                                @php
                                                                    $insurancecompany = DB::table('insurancecompany')->select('company_name')->where('insuranceid', $appo['client_id'])->first();
                                                                    echo $insurancecompany ? $insurancecompany->company_name .'('.$appo['client_id'].')' : 'Not Found';
                                                                @endphp
                                                            @elseif($appo['client_type'] == "agent_broker")
                                                                <b> Agent / Broker :</b>
                                                                @php
                                                                    $agent = DB::table('agents')->select('fname', 'lname')->where('agent_id', $appo['client_id'])->first();
                                                                    echo $agent ? $agent->fname.' '.$agent->lname.'('.$appo['client_id'].')' : 'Not Found';
                                                                @endphp
                                                                @elseif($appo['client_type'] == "member")
                                                                <b> Member :</b>
                                                                @php
                                                                    $member = DB::table('customers')->select('company_name')->where('filename', $appo['client_id'])->first();
                                                                    echo $member ? $member->company_name.'('.$appo['client_id'].')' : 'Not Found';
                                                                @endphp
                                                                @else
                                                                <b> Other :</b>

                                                                {{$appo['other_details']}}
                                                            @endif
                                                        </td>
                                                        <td><?php
                                                                $servicename = DB::table('services')
                                                                    ->where('id', '=', $appo['regarding'])
                                                                    ->first();

                                                                echo $servicename->service_name ?? '';
                                                                ?></td>
                                                        <td class="text-center">
                                                        <?php
                                                            if(isset($appo['appo_with']))
                                                            {
                                                                 $emp_details = DB::table('employees')->select('employee_id','fname','mname','lname')->where('id','=',$appo['appo_with'])->first();

                                                                if(!empty($emp_details))
                                                                {
                                                                    echo $emp_details->fname." ".$emp_details->mname." ". $emp_details->lname;
                                                                }
                                                            }

                                                            ?>
                                                        </td>
                                                        <td>
                                                        <?php
                                                            if($appo['appointment_by']==''){

                                                      		echo "New Client";

                                                      	}else{

                                                      		echo $appo['appointment_by'];

                                                      	}
                                                        ?>
                                                        </td>
                                                        <td class="text-center" style="display: flex; margin-bottom: 10px;">
                                                        <?php if($appo['client_type']=="insurance_company"){?> 
                                                            <a class="btn-action" 
                                                                style="color:#23527c; margin-top: 4px;" 
                                                                href="#" 
                                                                onclick="showCalendarOptions(
                                                                    '{{ $appo['work_type'] }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['starttime'])->format('Ymd\THis') }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['endtime'])->format('Ymd\THis') }}', 
                                                                    '{{ $appo['client_id'] . ' ' . $insurancecompany->company_name . ' ' .  $servicename->service_name}}'
                                                                )">
                                                                <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <?}else if($appo['client_type']=="agent_broker"){?>
                                                            <a class="btn-action" 
                                                                style="color:#23527c;margin-top: 4px;" 
                                                                href="#" 
                                                                onclick="showCalendarOptions(
                                                                    '{{ $appo['work_type'] }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['starttime'])->format('Ymd\THis') }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['endtime'])->format('Ymd\THis') }}', 
                                                                    '{{ $appo['client_id'] . ' ' . $agent->fname.' '.$agent->lname . ' ' .  $servicename->service_name}}'
                                                                )">
                                                                <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <?php }else if($appo['client_type']=="member") { ?>
                                                            <a class="btn-action" 
                                                                style="color:#23527c; margin-top: 4px;" 
                                                                href="#" 
                                                                onclick="showCalendarOptions(
                                                                    '{{ $appo['work_type'] }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['starttime'])->format('Ymd\THis') }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['endtime'])->format('Ymd\THis') }}', 
                                                                    {{ $appo['client_id'] }} {{ isset($member) ? $member->company_name : '' }} {{ isset($servicename) ? $servicename->service_name : '' }}'
                                                                )">
                                                                <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <?php } ?>
                                                            <div id="calendarModal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:20px; box-shadow:0px 4px 6px rgba(0,0,0,0.1); border-radius:8px; text-align:center; z-index:1000;">
                                                                <p style="font-size:16px; font-weight:bold; margin-bottom:15px;">Choose Calendar</p>
                                                                <button onclick="addToGoogleCalendar()" style="background:#4285F4; color:white; border:none; padding:10px 20px; margin:5px; cursor:pointer; border-radius:5px;">Add to Google Calendar</button>
                                                                <button onclick="addToOutlookCalendar()" style="background:#0078D4; color:white; border:none; padding:10px 20px; margin:5px; cursor:pointer; border-radius:5px;">Add to Outlook Calendar</button>
                                                                <br/>
                                                                <button onclick="closeCalendarModal()" style="margin-top:10px; background:#ccc; border:none; padding:8px 15px; cursor:pointer; border-radius:5px;">Cancel</button>
                                                            </div>
                                                            <?php if($appo['appointment_by'] =="employee"){?>
                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <a class="btn-action btn-view-edit" href="{{ route('appointments.edit', $appo['id']) }}"><i class="fa fa-edit"></i></a>
                                                            @else
                                                            @if($userrights->appointmentedit == '1')
                                                            <a class="btn-action btn-view-edit" href="{{ route('appointments.edit', $appo['id']) }}"><i class="fa fa-edit"></i></a>
                                                            @else
                                                             <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                                                            @endif
                                                            @endif
                                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) { event.preventDefault(); document.getElementById('delete-id-{{$appo['id']}}').submit(); } else { event.preventDefault(); }" href=""><i class="fa fa-trash"></i></a>
                                                            @else
                                                            @if($userrights->appointmentdelete == '1')
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) { event.preventDefault(); document.getElementById('delete-id-{{$appo['id']}}').submit(); } else { event.preventDefault(); }" href=""><i class="fa fa-trash"></i></a>
                                                            @else
                                                            <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash"></i></a>
                                                            @endif
                                                            @endif
                                                            <form action="{{ route('appointments.destroy', $appo['id']) }}" method="post" style="display:none" id="delete-id-{{$appo['id']}}">
                                                                {{ csrf_field() }} {{ method_field('DELETE') }}
                                                            </form>
                                                            <?}?>
                                                        </td>
                                                    </tr>
                                                    @endforeach    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>

                                <div class="tab-pane fade" id="tab3primary">
                                        <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                                            @foreach ($work_type as $type)
                                                <div style="display: flex; align-items: center; gap: 10px;">
                                                    <span>{{ $type->worktype }}</span>
                                                    <label style="background-color: {{ $type->color }}; display: inline-block; width: 50px; height: 20px; border: 1px solid #000;"></label>
                                                </div>
                                                @if (!$loop->last) 
                                                    
                                                @endif
                                            @endforeach
                                        </div>

                                        <div id="calendar"></div>
                                    </div>

                                   @if (isset($_REQUEST['startdate']) && isset($_REQUEST['enddate']))
                                    <div class="tab-pane fade active in" id="tab4primary">
                                    @else
                                    <div class="tab-pane fade" id="tab4primary">
                                    @endif

                            
                            <form enctype="multipart/form-data" class="form-horizontal changepassword" action="" id="changepassword" method="GET"> 

                                    <input type="hidden" name="_token" value="Gd5OPhBDF4ABT6X54ZyiuRUKcgX8XVnZSadckJ6i">
                                    <input type="hidden" id="activeTab" name="activeTab" value="tab4primary">

                                  <div class="row">

                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                    

                                      <div class="form-group ">

                                        <label for="focusedinput" class="col-md-3 control-label">Schedule  Date : <span class="required"> * </span></label>

                                        <div class="col-md-9" style="margin:0 !important;padding:0 !important;">

                                          <div class="col-lg-2 col-md-3 col-sm-5 col-xs-5">

                                            <input class="form-control opendate" name="startdate" id="startdate" type="text">

                                          </div>

                                          <label for="focusedinput" class="col-sm-1 col-xs-2 control-label text-center m_top_767">To</label>

                                          <div class="col-lg-2 col-md-3 col-sm-5 col-xs-5">

                                            <input class="form-control opendate datepicker" name="enddate" id="enddate1" type="text">

                                          </div>

                                        </div>

                                      </div>

                                      <div class="form-group ">

                                        <label for="focusedinput" class="col-md-3 control-label"></label>

                                        <div class="col-sm-8" style="margin:0 !important;padding:0 !important;">

                                          <div class="col-sm-3">

                                            <button class="btn-success btn" type="submit" name="search"> Search</button>

                                          </div>

                                        </div>

                                      </div>

                                    </div>

                                  </div>

                                

                                  <br>

                                </form> 
                                
                                        @if (isset($_REQUEST['startdate']) && isset($_REQUEST['enddate']))
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <?php
                                                        $start = date("d", strtotime($_REQUEST['startdate']));
                                                        $m = date("m", strtotime($_REQUEST['startdate']));
                                                        $y = date("Y", strtotime($_REQUEST['startdate']));
                                                        $start1 = date("d", strtotime($_REQUEST['enddate']));
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                        ?>
                                                            <th><?php echo $m . '-' . $p; ?></th>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    <tr>
                                                        <th>Emp. #</th>
                                                        <th>Emp. Name</th>
                                                        <th></th>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <th><?php echo substr(date('l', strtotime($today)), 0, 3); ?></th>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($emp1 as $em)
                                                    <tr>
                                                        <td>{{ $em->employee_id }}</td>
                                                        <td>{{ $em->fname . ' ' . $em->mname . ' ' . $em->lname }}
                                                        </td>
                                                        <td>In</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $in = date('H:i', strtotime($em2->emp_in)); ?>
                                                                @if ($today == $em2->emp_in_date)
                                                                @if ($em2->emp_in == null)
                                                                --
                                                                @else{{ date('g:i a', strtotime($in)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Out</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;

                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $out = date('H:i', strtotime($em2->emp_out)); ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->emp_out == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($out)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>L In</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $lunch_in = date('H:i', strtotime($em2->launch_in)); ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->launch_in == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($lunch_in)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>L Out</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $lunch_out = date('H:i', strtotime($em2->launch_out));
                                                                ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->launch_out == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($lunch_out)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>L1 In</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $lunch_in1 = date('H:i', strtotime($em2->launch_in_second)); ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->launch_in_second == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($lunch_in1)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td>L1 Out</td>
                                                        <?php
                                                        for ($i = $start; $i <= $start1; $i++) {
                                                            $p = $i;
                                                            $p = sprintf("%02d", $i);
                                                            $today = $y . '-' . $m . '-' . $p;
                                                        ?>
                                                            <td>
                                                                @foreach ($employee1 as $em2)
                                                                @if ($em2->employee_id == $em->id)
                                                                <?php $lunch_out1 = date('H:i', strtotime($em2->launch_out_second));
                                                                ?> @if ($today == $em2->emp_in_date)
                                                                @if ($em2->launch_out_second == null)
                                                                --
                                                                @else
                                                                {{ date('g:i a', strtotime($lunch_out1)) }}
                                                                @endif
                                                                @else
                                                                @endif
                                                                @endif
                                                                @endforeach
                                                            </td>
                                                        <?php
                                                        } ?>
                                                    </tr>
                                                    @endforeach

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>

                                                        <td>Total Hours : <b> {{ number_format($sum, 2) }}</b></td>

                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        @else
                                        @endif

                        

         
                        </div>

                        

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="app_rules" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal">×</button>

                    <h4 class="modal-title">Appointment Rules</h4>

                  </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="input_rules">

                            <div class="col-xs-12" style="margin-bottom:10px;">

                                <div class="col-xs-1 text-center" style="padding-top:7px;">1.</div>

                                <div class="col-xs-10">

                                    <input type="text" class="form-control">

                                </div>

                                <div class="col-xs-1"><a class="btn btn-primary" id="add_rule"><i class="fa fa-plus"></i></a></div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-primary btn_new_save" style="width: auto;display: initial;margin-bottom: 0px;padding: 5px 16px;">Save</button>

                    <button class="btn btn-danger btn_new_cancel" data-dismiss="modal" aria-hidden="true" style="width: auto;display: initial;margin-bottom: 0px;padding: 5px 16px;">Close</button>

                </div>

            </div>

        </div>

    </div>

    </section>
     @else
    <h3 style="text-align: center;">You have no access. Please ask administrator.</h3>
    @endif  
    @endif

    </div>

    </div>

    </div>

    </div>

    <div>

</div>
 <div id="UserrightsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModal" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">User Right</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="margin-left: 146px;text-align: center;">
					You have not access to this tab
				</p>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">

    //$("#phone_noother").mask("(999) 999-9999");
      $("#phone_noother").mask("(999) 999-9999");
      $('input#notification').on('change', (event) => {
            const divInstence = $('#reminder_component')
            event.target.checked ? divInstence.show() : divInstence.hide();
        })
    $("#starttime").timepicker({

        use24hours: true

    });

    $("#endtime").timepicker({

        use24hours: true

    });

</script>

<script>

$(document).ready(function(){

    $('#_enddate').hide();

    $('#regarding').on('change',function(){

        var id = $(this).find(':selected').text();

        $('#regarding_shortname').val(id);

    });

     $('#regarding').on('change', getSubTypes);

            //getSubServices
            function getSubTypes() {
                $('#subType').html('<option value="">---Select---</option>')
                const id = $('#regarding').val();
                
                if(!id){
                    return false;
                }
                
                var _token = $('input[name="_token"]').val();
                    $.ajax({
                        url: "{{ URL('employee/get-esubServices') }}",
                        method: "POST",
                        data: {
                            id,
                            _token: _token
                        },
                        success: function(data) {
                            let optionsList = '<option value="">---Select---</option>'

                           if(data && data.length > 0){
                                data.forEach((item) => optionsList += `<option value="${item.id}">${item.servicename}</option>`)
                           }

                           $('#subType').html(optionsList)
                        }
                    });
            }
            $(document).on('change','#startdate1',function(){

        $('.dis_appo_time').show();

        var work = $('#type_of_meeting').val();

        var emp = $('#employee').val();

        var date = $(this).val();

        $.ajax({

            type: 'GET',

            url: '{!!URL::to('employee/geteavailabletime')!!}',

            data : {'work_type':work,'employee':emp,'date':date},

            dataType : 'json',

            success: function (response) {


                $('#ptime').html('');

                $('#ptime').html(response.total_minute);           

            }

        });

    });

    $('#work_type_id').on('change',function(){

        var id = $(this).find(':selected').text();

        $('#work_type').val(id);

        if(id=="Work"){

            $('#_enddate').show();    

        }else{

           $('#_enddate').hide();   

        }

    });

    $(document).on('change','#client_type', function()

    {

        var id = $(this).val();

        if(id=='insurance_company'){

            $('.insurance_company').show();

            $('.agent_brokers').hide();

            $('.members').hide();

            $('.dis_other_information').hide();

        }else if(id=='agent_broker'){

            $('.agent_brokers').show();

            $('.insurance_company').hide();

            $('.members').hide();

            $('.dis_other_information').hide();

        }else if(id=="member"){

            $('.members').show();

            $('.insurance_company').hide();

            $('.agent_brokers').hide();

            $('.dis_other_information').hide();

        }else if (id=="others") {

        $('.dis_other_information').show();

        $('#members').hide();

        $('.insurance_company').hide();

        $('.agent_brokers').hide();  

        }

    });

});

    </script>
<script>
$(function() {

    /* initialize the external events
        -----------------------------------------------------------------*/
    function init_events(ele) {
        ele.each(function() {

            // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
            // it doesn't need to have a start or end
            var eventObject = {
                title: $.trim($(this).text()) // use the element's text as the event title
            }

            // store the Event Object in the DOM element so we can get to it later
            $(this).data('eventObject', eventObject)

            // make the event draggable using jQuery UI
            $(this).draggable({
                zIndex: 1070,
                revert: true,
            }); // will cause the event to go back to its
            $('#startdate,#enddate').datepicker({
                autoclose: true,
                dateFormat: 'mm/dd/yy'
            });

            $('#startdate,#enddate').on('show', function(e) {
                console.debug('show', e.date, $(this).data('stickyDate'));

                if (e.date) {
                    $(this).data('stickyDate', e.date);
                } else {
                    $(this).data('stickyDate', null);
                }
            });
            

            $('#startdate,#enddate').on('hide', function(e) {
                console.debug('hide', e.date, $(this).data('stickyDate'));
                var stickyDate = $(this).data('stickyDate');

                if (!e.date && stickyDate) {
                    console.debug('restore stickyDate', stickyDate);
                    $(this).datepicker('setDate', stickyDate);
                    $(this).data('stickyDate', null);
                }
            });
        });
    }
});
</script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/qtip2/3.0.3/jquery.qtip.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qtip2/3.0.3/jquery.qtip.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>

<script>

$(document).ready(function(){

    

    $("#allday").change(function() {

        

    });


    $("#appoinment_form").validate({

           rules: {

               regarding: {

                   required: true,

               },

               client_type: {

                   required: true,

               },

               work_type_id: {

                   required: true,

               },

               priority: {

                   required: true,

               },

                customer: {

                   required: true,

               },

                insurance_company: {

                   required: true,

               },

                agent_broker: {

                   required: true,

               },

               employeeid: {

                   required: true,

               }

           },

           messages: {

               regarding: {

                   required: "Please Select Regarding",

               },

               client_type: {

                   required: "Please Select with whome",

               },

               work_type_id: {

                   required: "Please select type of work",

               },

               priority: {

                   required: "Please select priority",

               },

               customer: {

                   required: "Please select customer",

               },

               insurance_company: {

                   required: "Please select insurance_company",

               },

               agent_broker: {

                   required: "Please select agent_broker",

               },

               employeeid: {

                   required: "Please select appoinment with",

               }

           },

           highlight: function(e) {

               $(e).closest('.form-group').removeClass('has-info').addClass('has-error');

               $(e).closest('.form-tab').removeClass('has-info').addClass('has-error');

           },

       
           success: function(e) {

               $(e).closest('.form-group').removeClass('has-error');

               $(e).closest('.form-tab').removeClass('has-error'); //.addClass('has-info');

               $(e).remove();

           },

           submitHandler: function(form) {

               form.submit();

           }

       });
});

</script>


<script>

  $(function () {



    /* initialize the external events

     -----------------------------------------------------------------*/

    function init_events(ele) {

      ele.each(function () {



        // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)

        // it doesn't need to have a start or end

        var eventObject = {

          title: $.trim($(this).text()) // use the element's text as the event title

        }



        // store the Event Object in the DOM element so we can get to it later

        $(this).data('eventObject', eventObject)



        // make the event draggable using jQuery UI

        $(this).draggable({

          zIndex        : 1070,

          revert        : true, // will cause the event to go back to its

          revertDuration: 0  //  original position after the drag

        })



      })

    }



    init_events($('#external-events div.external-event'))



    /* initialize the calendar

     -----------------------------------------------------------------*/

    //Date for the calendar events (dummy data)

    var date = new Date()

    var d    = date.getDate(),

        m    = date.getMonth()+1,

        y    = date.getFullYear(),

        day = date.getDay();

    
    var d2 = (d > 9) ? d : "0" + d;
    var m2 = (m > 9) ? d : "0" + m;

    var days = [

                'Sunday',

                'Monday',

                'Tuesday',

                'Wednesday',

                'Thursday',

                'Friday',

                'Saturday'

            ];

        //Not changeable area

    $('#calendar').fullCalendar({

        

        views: {

            month: {

              columnHeaderFormat: 'dddd'

            }

        },

        header    : {

            left: 'prev,agendaDay,myCustom1,myCustom2,next',
            center: 'prev,month,title,next',
            right: 'prev,agendaWeek,next'

        },

      

        firstDay: 1,

        allDayText: 'All Day',

        customButtons: {

            myCustom1: { 

                text: m2+'-'+d2+'-'+y,

            },

            myCustom2: {

                text: days[day],

            }

        },

        buttonText: {

            today: '04/03/2023',

            month: 'Month',

            week : 'Week',

            day  : 'Day'

        },

        views: {

            month: {columnFormat:'dddd',},

            week: {columnFormat:'dddd[ ]M/D[ ]',},

        },

     

        events:'{{URL('/employee/appointment/getAppointment')}}',

        eventDisplay:'auto',

        eventColor: '#378006',

        eventBackgroundColor:'#f0f0f0',

        eventRender: function(event, element) {

            //element.find('.fc-title').append("<br/>"); 

            element.find('.fc-content').css('background','linear-gradient(-180deg, '+event.color+', #e5e5e5)');

            element.find('.fc-time').hide();

            element.qtip({

            content: event.description + '<br />',

                style: {

                    background: 'black',

                    color: '#FFFFFF'

                },
                position: {

                    my: 'bottom center',

                    at: 'top center',

                    target: 'event',

                    viewport: $('#calendar'),

                    adjust: {

                        mouse: false,

                        scroll: false

                    }

                },

            });
        },

        //End Changeable area

        editable  : true,

        droppable : true, // this allows things to be dropped onto the calendar !!!

        drop      : function (date, allDay) { // this function is called when something is dropped


            var originalEventObject = $(this).data('eventObject')

            var copiedEventObject = $.extend({}, originalEventObject)

            // assign it the date that was reported

            copiedEventObject.start           = date

            copiedEventObject.allDay          = allDay

            copiedEventObject.backgroundColor = $(this).css('background-color')

            copiedEventObject.borderColor     = $(this).css('border-color')

            // render the event on the calendar

            // the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)

            $('#calendar').fullCalendar('renderEvent', copiedEventObject, true)

    

            // is the "remove after drop" checkbox checked?

            if ($('#drop-remove').is(':checked')) {

              // if so, remove the element from the "Draggable Events" list

              $(this).remove()

            }

        },

    dayClick: function(date, jsEvent, view) {
            var event = {
                title: 'Meeting',
                start: date,
                allDay: true
            };
            // Format the date in a way that is compatible with iCalendar (ICS)
            var formattedDate = date.format('MM/DD/YYYY');

            const calendarEl = $('a[href="#tab3primary"]')[0];
            const parentEl = calendarEl.parentNode
            parentEl.classList.add('Inactive');
            parentEl.blur()
            calendarEl.blur()

            $('a[href="#tab1primary"]').click().trigger('click');
            $('#startdate1').val(formattedDate).trigger('change');
            }
        })

    /* ADDING EVENTS */

    var currColor = '#3c8dbc' //Red by default

    //Color chooser button

    var colorChooser = $('#color-chooser-btn')

    $('#color-chooser > li > a').click(function (e) {

      e.preventDefault()

      //Save color

      currColor = $(this).css('color')

      //Add color effect to button

      $('#add-new-event').css({ 'background-color': currColor, 'border-color': currColor })

    })

    $('#add-new-event').click(function (e) {

      e.preventDefault()

      //Get value and make sure it is not null

      var val = $('#new-event').val()

      if (val.length == 0) {

        return

      }

      //Create events

      var event = $('<div />')

      event.css({

        'background-color': currColor,

        'border-color'    : currColor,

        'color'           : '#fff'

      }).addClass('external-event')

      event.html(val)

      $('#external-events').prepend(event)


      //Add draggable funtionality

      init_events(event)

      //Remove event from text input

      $('#new-event').val('')

    })

  })

  $( document ).ready(function() {

        $("#startdate").datepicker({

            dateFormat: "mm/dd/yy",

            onSelect: function(dateText, inst) {

                var stdate = $("#startdate2").val();
                    $("#enddate1").val(stdate); // Just the day of week

                    var dayName = setDayname(stdate);
                    var formats = reformatDate(stdate);

                    $('#startdate_hidden').val(formats);
                    $('#enddate_hidden').val(formats);

                    $(".day1").html(dayName);
                    $(".day2").html(dayName);
                },
                minDate: 0
            });
            $("#enddate1").datepicker({
                dateFormat: "mm/dd/yy",
                showOtherMonths: true,
                selectOtherMonths: true,
                onSelect: function(dateText, inst) {

                    var enddate = $("#enddate1").val();

                    var dayName = setDayname(enddate);
                    var formats = reformatDate(enddate);

                    $(".day2").html(dayName);
                    $('#enddate_hidden').val(formats);
                },
                minDate: 0
            });
        }); 


    function reformatDate(dateString){

        var d = new Date(dateString);

        var day    = d.getDate(),

            month    = d.getMonth()+1,

            year    = d.getFullYear();

        var d2 = (day>9) ? day : "0"+day;

        var m2 = (month>9) ? month : "0"+month;

        var stringdate = d2+"-"+m2+"-"+year;

        return stringdate;

    }

    function setDayname(datestring){

        var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        var d = new Date(datestring);

        var dayName = days[d.getDay()];

        return dayName;

    }

</script>

<script type="text/javascript">

    $(function () {

        $("#allday").click(function () {

            if ($(this).is(":checked")) {

                $("#starttime").attr("readonly", "readonly");

                $("#starttime").val("12:00 AM");

                $("#endtime").attr("readonly", "readonly");

                $("#endtime").val("11:30 PM");

            } else {

                $("#starttime").removeAttr("readonly");

                $("#endtime").removeAttr("readonly");

                $("#starttime").val("");

                $("#endtime").val("");

            }

        });

    });

    function diff() {

        alert('123');

            var starttime = $("#starttime").val();

         alert(starttime);return false;

        var endtime = $("#endtime").val();

    var  start = starttime.split(":");

    var  end = endtime.split(":");

    var startDate = new Date(0, 0, 0, start[0], start[1], 0);

    var endDate = new Date(0, 0, 0, end[0], end[1], 0);

    var diff = endDate.getTime() - startDate.getTime();

    var hours = Math.floor(diff / 1000 / 60 / 60);

    diff -= hours * 1000 * 60 * 60;

    var minutes = Math.floor(diff / 1000 / 60);

    // alert(hours)

    alert ((hours < 9 ? "0" : "") + hours + ":" + (minutes < 9 ? "0" : "") + minutes);

}

function SumHours() {

  var smon = document.getElementById('starttime1').value ;

  var fmon = document.getElementById('endtime1').value ;

  var diff = 0 ;

  if (smon && fmon) {

    smon = ConvertToSeconds(smon);

    fmon = ConvertToSeconds(fmon);

    diff = Math.abs( fmon - smon ) ;

    console.log( 'time difference is : ' + secondsTohhmmss(diff) );

  }



  function ConvertToSeconds(time) {

    var splitTime = time.split(":");

    return splitTime[0] * 3600 + splitTime[1] * 60;

  }



  function secondsTohhmmss(secs) {

    var hours = parseInt(secs / 3600);

    var seconds = parseInt(secs % 3600);

    var minutes = parseInt(seconds / 60) ;

    $('.totalhourse').show();

    $('#totalhourse').text(hours + " hours : " + minutes + " minutes ");
  }
}

</script>

<!-- New Code implement by Leena  Start -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js" integrity="sha512-d4KkQohk+HswGs6A1d6Gak6Bb9rMWtxjOa0IiY49Q3TeFd5xAzjWXDCBW9RS7m86FQ4RzM2BdHmdJnnKRYknxw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">

<script>

$('#regarding,#customer,#participant,#work_type_id,').select2();

$('#regarding,#customer,').on('select2:opening select2:closing', function( event ) {

    var $searchfield = $(this).parent().find('.select2-search__field');

    $searchfield.prop('disabled', true);

});

</script>

<script>
        var $start = $(".input-daterange").find('#startdate');
        var $end = $(".input-daterange").find('#enddate');
        $(".input-daterange").datepicker({
            orientation: "bottom left",
            autoclose: true,
            start: '+1d',
        });
        $end.on('show', function(e) {
            var date = $start.datepicker('getDate');
            date = moment(date).add(1, 'year').toDate();
            $end.datepicker('setEndDate', date);
        });
        $('#regarding').change(function(e) {
        $('.purchase_estimate_date-asteriskregarding').hide();
    });
         $('#client_type').change(function(e) {
        $('.purchase_estimate_date-asteriskclient_type').hide();
    });
          $('#insurance_company').change(function(e) {
        $('.purchase_estimate_date-asteriskinsurance_company').hide();
    });
           $('#agent_broker').change(function(e) {
        $('.purchase_estimate_date-asteriskagent_broker').hide();
    });
            $('#customer').change(function(e) {
        $('.purchase_estimate_date-asteriskcustomer').hide();
    });
              $('#priority').change(function(e) {
        $('.purchase_estimate_date-asteriskpriority').hide();
    });
        $('#startdate1').change(function(e) {
        $('.purchase_estimate_date-asteriskstartdate1').hide();
    });   
    $('#type_of_meeting').change(function(e) {
        $('.purchase_estimate_date-asterisktype_of_meeting').hide();
    });    
    </script>  
    

<script>
    $(document).ready(function() {
            var table = $('#sampleTable345').DataTable({
                dom: 'frtlip', 
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
            });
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
document.getElementById('startdate1').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});


//Add 
    document.getElementById('startdate').addEventListener('input', function (e) { 
        const input = e.target;
        let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
        
        // Format value based on length
        if (value.length >= 3 && value.length <= 4) {
            value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
        } else if (value.length > 4) {
            value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
        }

        // Handle 2-digit year to 4-digit year conversion
        if (value.length === 8) { // MM/DD/YY format
            const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
            
            // Always append 20 to years after 2000
            const fullYear = 2000 + twoDigitYear;

            value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
        }

        input.value = value.substring(0, 10); // Limit to 10 characters
    });

        document.getElementById('enddate1').addEventListener('input', function (e) { 
        const input = e.target;
        let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
        
        // Format value based on length
        if (value.length >= 3 && value.length <= 4) {
            value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
        } else if (value.length > 4) {
            value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
        }

        // Handle 2-digit year to 4-digit year conversion
        if (value.length === 8) { // MM/DD/YY format
            const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
            
            // Always append 20 to years after 2000
            const fullYear = 2000 + twoDigitYear;

            value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
        }

        input.value = value.substring(0, 10); // Limit to 10 characters
    }); 
        
        $(document).ready(function() {
            // Get the URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            // Check if the 'tab' parameter exists
            if (urlParams.has('tab')) {
                // Get the value of the 'tab' parameter
                const tab = urlParams.get('tab');
                // Activate the corresponding tab
                $('.nav-tabs a[href="#' + tab + '"]').tab('show');
            }
        });
        $('[data-toggle="tooltip"]').tooltip();

    </script>
<script>
let calendarEvent = {};

function showCalendarOptions(subject, startDateTime, endDateTime, details) {
    // Store event details globally
    calendarEvent = { subject, startDateTime, endDateTime, details };

    // Show the modal
    document.getElementById("calendarModal").style.display = "block";
}

function closeCalendarModal() {
    document.getElementById("calendarModal").style.display = "none";
}

function addToGoogleCalendar() {
    closeCalendarModal();
    const baseUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE";
    const params = new URLSearchParams({
        text: calendarEvent.details,
        dates: `${calendarEvent.startDateTime}/${calendarEvent.endDateTime}`,
        details: calendarEvent.subject
    });

    window.open(`${baseUrl}&${params.toString()}`, "_blank");
}

function addToOutlookCalendar() {
    closeCalendarModal();

    // ✅ Convert 'Ymd\THis' to 'YYYY-MM-DDTHH:MM:SS' format for Outlook
    function formatDateTime(dateTime) {
        return `${dateTime.substring(0, 4)}-${dateTime.substring(4, 6)}-${dateTime.substring(6, 8)}T${dateTime.substring(9, 11)}:${dateTime.substring(11, 13)}:${dateTime.substring(13, 15)}`;
    }

    const formattedStart = formatDateTime(calendarEvent.startDateTime);
    const formattedEnd = formatDateTime(calendarEvent.endDateTime);

    const baseUrl = "https://outlook.live.com/calendar/0/deeplink/compose";
    const params = new URLSearchParams({
        path: "/calendar/action/compose",
        subject: calendarEvent.details,
        startdt: formattedStart,
        enddt: formattedEnd,
        body: calendarEvent.subject
    });

    window.open(`${baseUrl}?${params.toString()}`, "_blank");
}
</script>


<script type="text/javascript">

$(document).ready(function() {
        $("#startdate1").datepicker({
            beforeShowDay: function(date) {
            var day = date.getDay();
            return [(day != 0 && day != 6),  ''];
            },
            dateFormat: 'mm/dd/yy', 
            minDate:0
        });
    });

</script>
<style>
.tooltip {
    opacity: 100% !important;
}
.tooltip-inner {
    background: #e8f5f9 !important;
    border: 2px solid #99c2cd !important;
    color: #000;
    opacity: 100% !important;
    font-size: 16px;
    line-height: 20px;
    text-align: left;
    max-width: 280px;
    }
.tooltip.top .tooltip-arrow {
    border-top-color: #99c2cd;
}
</style>
<script>
    var dat2 = $('#phone_nootherss').val();

    $('#phone_noothers').on('change', function() {

        if (this.value == 'Office') {

            
            document.getElementById('phone_nootherss').readOnly = true;
            $('#phone_nootherss').val('');

           

        } else {
            
             document.getElementById('phone_nootherss').removeAttribute('readonly');
            $('#phone_nootherss').val();
            

        }

    })
</script>

@endsection()



