@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp

<style>

.btn-action {
    margin: 0px 6px 0px 4px;
}

    section.panel {
    margin-top: 0px;
    margin-left: 10px;
    margin-right: 10px;
}
    .select2-container--default .select2-selection--single, .select2-selection .select2-selection--single {
        padding: 6px 0px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered{
        color: #000;
    }

    .table > thead > tr > th {padding-right: 25px !important;white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after {bottom: 5px;}
    .panel {
	padding-bottom: 0px !important;
	padding-top: 0px;
}
    .dataTables_filter {
        width: 40%;
        float: left;
        margin-top: 0px;
        margin-bottom: 10px;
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

    .panel-body {
        padding: 5px;
    }
        .dataTables_length, .dataTables_info {
            width: 26% !important;
            display: inline-block;
        }

    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 2px solid #29abe2;
        border-radius: 0px;
    }
    .select2-container .select2-selection--single {
        box-sizing: border-box;
        cursor: pointer;
        display: block;
        height: 35px;
        user-select: none;
        -webkit-user-select: none;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple, .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 2px solid #29abe2 !important;
        border-radius: 0;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple, .select2-container--default .select2-search--dropdown .select2-search__field {
        border-color: #29abe2 !important;
    }
    .select2-container--default .select2-selection--multiple {
        background-color: white;
        border: 2px solid #29abe2;
        border-radius: 0;
        cursor: text;
    }
.panel-primary > .panel-heading {
	color: #fff;
	background-color: white;
	border-color: white !important;
}
.panel .panel-heading {
	margin-top: 10px;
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
.main-content {
	padding: 0px 0;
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
.schedule-date > ul li label {
	white-space: nowrap;
	margin: 0 7px;
}
.schedule-date > ul li > input {
	width: 200px;
}
ul > li {
	list-style-type: none !important;
}
.form-control {
	padding: 0px 3px;
}
.schedule-date > ul li label {
	white-space: nowrap;
	margin: 0 7px;
}
.schedule-date > ul li label {
	white-space: nowrap;
	margin: 0 7px;
}
.schedule-date > ul li {
	display: flex;
	align-items: center;
	margin-right: 10px;
}
.schedule-date > ul {
	display: flex;
	align-items: center;
	list-style: none;
	justify-content: center;
	flex-wrap: wrap;
	row-gap: 10px;
	padding-left: 0;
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
@media (max-width:1038px) {
    .table-responsive:has(#sampleTable345) {
        overflow-x: hidden !important;
    }

    .table-responsive:has(#sampleTable345) table {
        display: block !important;
        overflow-x: auto !important;
    }
}
@media (max-width:1024px) {
    .nav-tabs > li {
        width: 50% !important;
        text-align: center !important;
        margin-top: 2px;
        margin-bottom: 2px;
    }
}
@media (max-width: 991px) {
    .schedule-date > ul li {
        width: 100%;
        flex-wrap: wrap;
        padding: 0 15px;
    }
    .schedule-date > ul li label {
        width: 100%;
        padding: 0;
        margin: 0;
        text-align: left !important;
    }
    .schedule-date > ul li > input {
        width: 100%;
        margin: 0;
    }
}

@media (min-width: 768px) {
  .form-horizontal .control-label {
    padding-top: 7px;
    margin-bottom: 0;
    text-align: right;
  }
}
@media (max-width: 767px) {
  .fc th, .fc td {
        width: 100px !important;
    }
  .fc-view, .fc-view > table {
        overflow: auto !important;
    }
}
@media (max-width:460px) {
    .nav-tabs > li {
        width: 100% !important;
    }
}
@media (max-width: 480px) {
  .tab-pane {
    padding: 0px 5px 10px 5px;
  }
}
@media only screen and (max-width: 420px) {
  .panel-body {
    /* margin-top: 220px !important; */
    margin-top: 0px !important;
  }
}

.fc-event {
    position: relative;
    display: block;
    font-size: 12px !important;
    line-height: 1.3 !important;
    border-radius: 3px !important;
    border: 1px solid #3a87ad !important;
}

#sampleTable345 td{
    line-height: 20px !important;
}

@media (max-width:1629px){
    .maincheck{
display: flex;
}
#notification, #reminder{
width: 13px;
height: 15px;
}
.checktext{
font-size: 15px !important;
 white-space: nowrap;
}

.responsivel{
    display: flex;
    flex-direction: column;
}
.responsivediv{
       width: 48%;
}


    

}
</style>

<div class="main">

        <!-- MAIN CONTENT -->

        <div class="main-content">

            <div class="">

                <div class="">

                    <div class="content-header">

                        <h1 class="panel-title text-center">Appointment</h1>

                    </div>

                    <div class="panel-body">                        

<section class="panel">



    <div class="">

        <div class="">

            <div class="">

                 <div class="box-header" style="padding:4px;">

              

                    <div class="box-tools pull-right">

                        <div class="table-title">

                            

                            </div>

                    </div>

           

                <div class="">

                    <div class=" with-nav-tabs panel-primary">

                        <div class="panel-heading">

                            <ul class="nav nav-tabs" id="myTab">

                                   @php
                                    $act = request()->has('tab') ? 'Inactive' : 'active';
                                    $inact = request()->has('tab') ? 'active' : 'Inactive';
                                  @endphp                                                            

                                

                                <li class="{{$act}}"><a href="#tab1primary" data-toggle="tab">Appointment</a></li>

                                <li class="{{$inact}}s"><a data-toggle="tab" href="#tab2primary" class="hvr-shutter-in-horizontal">List of Appointment</a></li>

                                <li><a data-toggle="tab" href="#tab3primary" class="hvr-shutter-in-horizontal">Calendar</a></li>

                                @if (isset($_REQUEST['startdate']) && isset($_REQUEST['enddate']))
                                    <li class="active"><a data-toggle="tab" href="#tab4primary" class="hvr-shutter-in-horizontal">Schedule</a></li>
                                    @else
                                    <li><a data-toggle="tab" href="#tab4primary" class="hvr-shutter-in-horizontal">Schedule</a></li>
                                    @endif

                                <!--    <li><a href="#tab3primary" data-toggle="tab" class="hvr-shutter-in-horizontal">Time Sheet</a></li>-->

                            </ul>

                        </div>

                        <div class="panel-body">

                            <div class="tab-content" style="margin-top: 0;"> 

                            @if ( session()->has('msg') )

                                        <div class="alert alert-danger alert-dismissable">{{session()->get('msg') }}</div>

                                    @endif

                                    

                                     @if ( session()->has('success') )

                                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                                    @endif

                                <div class="tab-pane fade in {{$act}}" id="tab1primary">
                                
                                    <form method="post" action="{{route('adminappointment.store')}}" class="form-horizontal" id="appoinment_form" novalidate="novalidate">

                                    {{csrf_field()}}

                                       
                                        <div class="form-tab-title">

                                            <h4>New Appointment</h4>

                                        </div>



                                        
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Regarding  :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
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
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskregarding error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Sub :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <select name="subType" id="subType" class="form-control fsc-input select2" placeholder="---Select---">
                                                            <option value="">---Select---</option>
                                                        </select>
 
                                                        <a href="{{url('/Ganesh-Admin/servicetype')}}" title="Service Name" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                         <img src="{{s3_public_url('/storage/insuranceCompanylogo/Conv.png')}}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                        $type_of_meetings = explode(',',Auth::user()->work_responsibility);
                                        @endphp
                                        <!-- Type of Appo Start -->

                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Type of Appt :</label>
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
                                                        <a href="{{url('/Ganesh-Admin/appointment_worktype')}}" title="Work Type Appointment" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                          <img src="{{s3_public_url('/storage/insuranceCompanylogo/Conv.png')}}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asterisktype_of_meeting error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>
                                            
                                        <!-- Type of Appo End -->

                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Appointment With :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <!--<input type="text" readonly class="form-control fsc-input" value="{{ $work_type_emp->fname }}{{ $work_type_emp->mname ? ' ' . $work_type_emp->mname : '' }} {{ $work_type_emp->lname }}">
                                                        <input type="hidden" name="employee" id="employee" value="{{ $work_type_emp->id }}">-->
                                                        <select class="form-control fsc-input" name="employee" id="employee">
                                                                <option>Select</option>
                                                            </select>
                                                            <a href="{{url('/Ganesh-Admin/employee')}}" title="Employee" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                            <img src="{{s3_public_url('/storage/insuranceCompanylogo/Conv.png')}}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Name :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <select name="client_type" id="client_type" style="width:100%" class="form-control fsc-input select2" tabindex="-1">
                                                            <option value="">---Select---</option>
                                                            <option value="insurance_company">Insurance Company</option>
                                                            <option value="agent_broker">Agent / Broker</option>
                                                            <option value="member">Member</option>
                                                            <option value="others">Other</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskclient_type error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="insurance_company form-group{{ $errors->has('type') ? ' has-error' : '' }}" style="display:none;">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Insurance Company :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <select name="insurance_company" id="insurance_company" class="form-control select2 " style="width:100%">
                                                            <option value="">---Select---</option>
                                                            @foreach($insurance_company as $insurance)
                                                            <option value="{{$insurance->insuranceid}}">{{$insurance->insuranceid}} - {{$insurance->company_name}}</option>
                                                            @endforeach
                                                        </select>
                                                        <a href="{{url('Ganesh-Admin/insurance')}}" title="Insurance Company" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                         <img src="{{s3_public_url('/storage/insuranceCompanylogo/Conv.png')}}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskinsurance_company error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="agent_brokers form-group{{ $errors->has('type') ? ' has-error' : '' }}" style="display:none;">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Agent / Broker :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <select name="agent_broker" id="agent_broker" class="form-control select2" style="width:100%">
                                                            <option value="">---Select---</option>
                                                            @foreach($agent_brokers as $agent)
                                                            <option value="{{$agent->agent_id}}">{{$agent->agent_id}} - {{$agent->fname}} {{$agent->mname}} {{$agent->lname}}</option>
                                                            @endforeach
                                                        </select>
                                                        <a href="{{url('Ganesh-Admin/agent')}}" title="Agent" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                         <img src="{{s3_public_url('/storage/insuranceCompanylogo/Conv.png')}}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskagent_broker error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="members form-group{{ $errors->has('type') ? ' has-error' : '' }}" style="display:none;" id="members">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Member :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <select name="customer" id="customer" class="form-control select2" style="width:100%">
                                                            <option value="">---Select---</option>
                                                            @foreach($members as $member)
                                                            <option value="{{$member->filename}}">{{$member->filename}} - {{$member->fname}} {{$member->lname}}</option>
                                                            @endforeach
                                                        </select>
                                                        <a href="{{url('Ganesh-Admin/customer')}}" title="Member" Target="_Blank" style="position: absolute; right: -10px; top: 50%; transform: translateY(-50%);">
                                                         <img src="{{s3_public_url('/storage/insuranceCompanylogo/Conv.png')}}" class="go-img" style="height:20px; width:20px; object-fit:contain;">
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskcustomer error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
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
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Appointment Date :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9 ">
                                                        <input type="text" id="startdate1" name="date" value="" class="form-control opendate" required="" autocomplete="off">
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskstartdate1 error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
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

                                        <div class="form-group ">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Appointment Time (EST) :</label>
                                            <div class="col-lg-8 col-md-9" style="">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9" id="ptime">
                                                        <input type="time" name="time" class="timepicker form-control fsc-input">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Participant :</label>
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
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Priority :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9">
                                                        <select name="priority" id="priority" class="form-control">
                                                            <option value="">Select</option>
                                                            <option value="Time Sensitive">Time Sensitive</option>
                                                            <option value="Urgent">Urgent</option>
                                                            <option value="Regular">Regular</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-1 purchase_estimate_date-asteriskpriority error" style="color:red;padding: 8px; right: -10px;"> <i class="fa fa-asterisk "></i> </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-lg-4 col-md-3" style="padding-right:0px;">Details :</label>
                                            <div class="col-lg-8 col-md-9">
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-9">
                                                        <textarea class="form-control" name="details"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group remind-box">
                                            <div class="col-lg-4 col-md-3"></div>
                                            <div class="col-lg-5 col-md-8">
                                                <div class="row responsivel">
                                                    <div class="col-lg-7 col-md-8 col-xs-12 maincheck" >
                                                        <input type="checkbox" name="notification" id="notification" checked style="position: relative;top: 4px;">
                                                        <label class="control-label p_cmn_991 checktext" style=""  for="notification">Participant Will Be Receive Notification</label>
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


                                        <!-- <div class="form-group participant-box">
                                            <div class="col-lg-8 col-md-9 col-lg-offset-4 col-md-offset-3">
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-8  lab-box">
                                                        <input type="checkbox" name="notification" id="notification" checked>
                                                        <label class="control-label p_cmn_991" style="padding-right:0px; padding-left:35px; padding-top:0 !important;" for="notification">Participant Will Be Receive Notification</label>
                                                    </div>
                                                    <div class="col-lg-3 col-md-4">
                                                        <select name="notificationreceive" id="alertOn" class="form-control">
                                                            <option value="">Select</option>
                                                            <option value="15">15 Min</option>
                                                            <option value="30">30 Min</option>
                                                            <option value="60">60 Min (1 Hour)</option>
                                                            <option value="120">120 Min (2 Hour)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                       
                                        <!-- <div class="form-group d-none" id="reminder_component">
                                            <div class="col-lg-8 col-md-9 col-lg-offset-4 col-md-offset-3">
                                                <div class="row">
                                                    <div class="col-lg-12 col-md-8  lab-box">
                                                        <input type="checkbox" name="reminder" id="reminder" checked>
                                                        <label class="control-label" style="padding-right:0px;padding-left:35px; padding-top:0 !important;" for="reminder">Client Will Be Receive Reminder</label>
                                                    </div>
                                                    <div class="col-lg-3 col-md-4">
                                                        <select name="alertOn" id="alertOn" class="form-control">
                                                            <option value="1">One day before</option>
                                                            <option value="2">Two days before</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->

                                        <div class="form-group d-none  remind-box" id="reminder_component">
                                            <div class="col-lg-4 col-md-3"></div>
                                                <div class="col-lg-5 col-md-8">
                                                <div class="row responsivel">
                                                    <div class="col-lg-7 col-md-8 col-xs-12 maincheck" >
                                                        <input type="checkbox" name="reminder" id="reminder" checked style="position: relative;top: 4px;">
                                                        <label class="control-label p_cmn_991 checktext"  for="reminder">Client Will Be Receive Reminder</label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4  col-xs-5 responsivediv ">
                                                        <select name="alertOn" id="alertOn" class="form-control">
                                                            <option value="1">One day before</option>
                                                            <option value="2">Two days before</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                                <div class="card-footer" style="margin-top:20px; margin-right: -220px;">
                                                    <div class="col-md-2 col-md-offset-4">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><input class="btn_new_save" type="submit" name="submit" value="Create"></li>
                                                                <li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/adminappointment')}}">Cancel</a> </li>
                                                            </ul>
                                                        </div>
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
                                                        <th width="20%">Appt. Time</th>
                                                        <th width="6%">Type</th>
                                                        <th width="18%">Name</th>
                                                        <th width="9%">Regards</th>
                                                        <th width="12%">Appt. With</th>
                                                        <th width="8%">Appt.By</th>
                                                        <th width="9%" style="width: 50px;" class="noExport">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($appodata as $appo)

                                                    @php $color="#fff" @endphp

                                                    @if($appo['priority'] == "Time Sensitive")

                                                        @php $color = "#ffcccb" @endphp

                                                    @elseif($appo['priority'] == "Urgent")

                                                        @php $color = "#98FB98" @endphp

                                                    @endif

                                                    <tr style="background-color:{{$color}}">

                                                        <td class="text-center" style="text-align:center;">{{$loop->index+1}}</td>

                                                        <td class="text-center">{{$appo['priority']}}</td>

                                                        <td class="text-center" style="text-align: center;">{{$appo['startdate']}}</td>

                                                        <td class="text-center" style="text-align: center;">{{$appo['starttime']}} / <br> {{$appo['endtime']}}</td>

                                                        <td class="text-center" ><span data-toggle="tooltip" data-placement="top" title="{{ $appo['work_type'] }}">{{$appo['type']}}</span></td>
                                                    
                                                        <td class="">
                                                        <?php if($appo['client_type']=="insurance_company"){?> 

                                                    <b> Insurance Company :</b>

                                                        <?php $insurancecompany= DB::table('insurancecompany')->select('company_name')->where('insuranceid','=',$appo['client_id'])->first();
                                                        if(isset($insurancecompany->company_name))
                                                        {
                                                            echo  $insurancecompany->company_name .'('.$appo['client_id'].')';
                                                        }
                                                        ?>

                                                    <?}elseif($appo['client_type']=="agent_broker"){?>

                                                        <b> Agent / Broker :</b>

                                                        <?php $agent= DB::table('agents')->select('fname','lname')->where('agent_id','=',$appo['client_id'])->first();

                                                        if(isset($agent))

                                                        {
                                                            echo  $agent->fname.' '.$agent->lname.'('.$appo['client_id'].')';

                                                        }

                                                        ?>

                                                        
                                                    <?php }else if($appo['client_type']=="member") { ?>

                                                        
                                                        <b> Member :</b>

                                                        <?php $member= DB::table('customers')->select('company_name')->where('filename','=',$appo['client_id'])->first();

                                                        if(isset($member))

                                                        {

                                                            echo  $member->company_name.'('.$appo['client_id'].')';

                                                        } ?>

                                                   <?php  }  else { ?>
                                                             
                                                             <b> Other :</b>

                                                             {{$appo['other_details']}}
                                                  <?php  } ?>


                                                        </td>

                                                        <td class="">
                                                            <?php 
                                                            $servicename = DB::table('services')->where('id','=',$appo['regarding'])->first();
                                                            echo  $servicename->service_name ?? '';
                                                            ?>
                                                    </td>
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

                                                        <td class="text-center" style="display: flex; justify-content: center;" >
                                                            <?php if($appo['client_type']=="insurance_company"){?> 
                                                            <a class="btn-action" 
                                                                style="color:#23527c; margin-right: 10px;" 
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
                                                                style="color:#23527c; margin-right: 10px;" 
                                                                href="#" 
                                                                onclick="showCalendarOptions(
                                                                    '{{ $appo['work_type'] }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['starttime'])->format('Ymd\THis') }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['endtime'])->format('Ymd\THis') }}', 
                                                                    {{
                                                                        ($appo['client_id'] ?? '') . ' ' .
                                                                        ($agent->fname ?? '') . ' ' .
                                                                        ($agent->lname ?? '') . ' ' .
                                                                        ($servicename->service_name ?? '')
                                                                    }}
                                                                )">
                                                                <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <?php }else if($appo['client_type']=="member") { ?>
                                                            <a class="btn-action" 
                                                                style="color:#23527c; margin-right: 10px;" 
                                                                href="#" 
                                                                onclick="showCalendarOptions(
                                                                    '{{ $appo['work_type'] }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['starttime'])->format('Ymd\THis') }}', 
                                                                    '{{ \Carbon\Carbon::parse($appo['startdate'] . ' ' . $appo['endtime'])->format('Ymd\THis') }}', 
                                                                   '{{ $appo['client_id'] . ' ' . ($member->company_name ?? 'N/A') . ' ' . ($servicename->service_name ?? 'N/A') }}'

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

                                                            <?php if($appo['appointment_by'] =="Admin"){?>

                                                            <a class="btn-action btn-view-edit" href="{{route('adminappointment.edit' ,$appo['id'])}}" style="margin: 0;"><i class="fa fa-edit" style="margin: 0;margin-right:10px !important;"></i></a>

                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                                                            {event.preventDefault();document.getElementById('delete-id-{{$appo['id']}}').submit();} else{event.preventDefault();}" href="" style="margin: 0;"><i  style="margin-left:0px !important;"class="fa fa-trash"></i></a>

                                                            <form action="{{ route('adminappointment.destroy',$appo['id']) }}" method="post" style="display:none" id="delete-id-{{$appo['id']}}">

                                                                {{csrf_field()}} {{method_field('DELETE')}}

                                                            </form>

                                                            <?php }else{ ?>
                                                            <a class="btn-action btn-delete"href="#" data-toggle="modal" data-target="#UserrightsModaldelete" style="margin: 0;"><i class="fa fa-trash" style="margin-left:0px !important;"></i></a>
                                                                <?php 
                                                                 
                                                            }?>
                                                            
                                                            
                                                            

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

                                </div> -->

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
                                            <ul>
                                                <li>
                                                    <label for="focusedinput" class="control-label">Schedule Date : </label>
                                                    <input class="form-control opendate" name="startdate" id="startdate" type="text">
                                                    <input class="form-control" name="nameapt" value="nameapt" type="hidden">
                                                    <label for="focusedinput" class="col-sm-1 col-xs-2 control-label text-center m_top_767" style="padding-left: 0; text-align: center;">To</label>
                                                    <input class="form-control opendate" name="enddate" id="enddate1" type="text">
                                                </li>
                                                <li>
                                                    <button class="btn-success btn" type="submit" name="search"> Search</button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
<!-- 
                                        <div class="form-group ">

                                            <label for="focusedinput" class="col-md-3 control-label">Schedule  Date : <span class="required"> * </span></label>

                                            <div class="col-md-9" style="margin:0 !important;padding:0 !important;">

                                                <div class="col-lg-2 col-md-3 col-sm-5 col-xs-5">

                                                    <input class="form-control opendate" name="startdate" id="startdate" type="text">

                                                </div>

                                                <label for="focusedinput" class="col-sm-1 col-xs-2 control-label text-center m_top_767">To</label>

                                                <div class="col-lg-2 col-md-3 col-sm-5 col-xs-5">

                                                    <input class="form-control opendate" name="enddate" id="enddate1" type="text">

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

                                        </div> -->

                                    </div>

                                  </div>

                                 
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
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li><button type="button" class="btn_new_save">Save</button></li>
                                <li><button class="btn_new_cancel" data-dismiss="modal" aria-hidden="true">Cancel</button></li>
                            </ul>
                        </div>
                    </div>

                    

                    

                </div>

            </div>

        </div>

    </div>

    </section>

    </div>

    </div>

    </div>

    </div>

    <div>
    </div>
</div>
<script>


$(document).on('change', '.type_of_meeting', function() {
            var work = $('#type_of_meeting').val();
            $.ajax({
                type: 'GET',
                
                url: "{{ route('getworktypeemp') }}",
                data: {
                    work_type: work,
                },
                dataType: 'json',
                success: function(response) {
                    if (response.work_type_emp != '') {
                        $('#employee').html(response.work_type_emp);
                    }
                }
            });
        });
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
                        url: "{{ URL('/get-subServices') }}",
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

        url: "{{ url('Ganesh-Admin/getavailabletime') }}",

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

    $('#members').hide();

    $('.dis_other_information').hide();

}else if(id=='agent_broker'){

    $('.agent_brokers').show();

    $('.insurance_company').hide();

    $('#members').hide();

    $('.dis_other_information').hide();

}else if(id=="member"){

    $('#members').show();

    $('.insurance_company').hide();

    $('.agent_brokers').hide();

    $('.dis_other_information').hide();
}
else if (id=="others") {

$('.dis_other_information').show();

$('#members').hide();

$('.insurance_company').hide();

$('.agent_brokers').hide();  
}

});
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
    const baseUrl = "https://outlook.live.com/calendar/0/deeplink/compose";
    const params = new URLSearchParams({
        path: "/calendar/action/compose",
        subject: calendarEvent.details,
        startdt: calendarEvent.startDateTime,
        enddt: calendarEvent.endDateTime,
        body: calendarEvent.subject
    });

    window.open(`${baseUrl}?${params.toString()}`, "_blank");
}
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
                dateFormat: 'dd/mm/yy'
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

     

        events:'{{URL('/Ganesh-Admin/appointments/getAppointmenta')}}',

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

                // var date = $.datepicker.parseDate(inst.settings.dateFormat || $.datepicker._defaults.dateFormat, dateText, inst.settings);

                // var dateText = $.datepicker.formatDate("DD", date, inst.settings);

                // $(".day1").html( dateText );

                // $(".day2").html( dateText );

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

// $('#participant,#work_type_id').select2();

// $('#insurance_company,#agent_broker,#customer').on('select2:opening select2:closing', function( event ) {

//     var $searchfield = $(this).parent().find('.select2-search__field');

//     $searchfield.prop('disabled', true);

// });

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





// $('#phone').mask('(999) 999-9999');

        

$("#phone_noother").mask("(999) 999-9999");




         $("#phone_no").mask("(999) 999-9999");

         /* Preferred time (EST)*/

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
</script>
<script type="text/javascript">    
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

@endsection()