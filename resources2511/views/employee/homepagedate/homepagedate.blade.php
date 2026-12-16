@extends('employee.employeelayouts.app')
@section('main-content')

<style>
    .howtodopopup .form-group{margin-bottom:10px!important; display:block!important;}
    .howtodopopup .form-group .form-control{width:100%;}
    label{float:left;}
    .box-tools{
        position:absolute !important;
        margin-top: 7px !important;
        /*margin-right: 150px !important;*/
    }
    .page-title {
        display: -ms-flexbox;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-pack: justify;
        justify-content: space-between;
        -ms-flex-direction: row;
        flex-direction: row;
        padding: 8px 18px !important;
        box-shadow: 0 1px 2px rgba(0,0,0,.1);
        background-color: #D6EBFA !important;
        text-align: center;
    }

 .table-title a{margin-right: 7px !important;}
 
 .fa{
    font-size: 16px !important;
}
.content-header.page-title h2 {
    margin: 0;
    font-size: 22px!important;
    font-weight: 600!important;
    color: #222!important;
}
@media only screen and (max-width: 991px){
    .table-title a {
        margin-top: 0px !important; 
        margin-right: -10px !important;
    }
}
@media only screen and (max-width: 860px){
    .box-header>.box-tools{
        position: relative !important;
        /*margin-right: 5px !important;*/
        margin-top: 0px !important;
    }
}
@media only screen and (max-width: 490px){
    div.dataTables_wrapper div.dataTables_filter{
        width: 98%;
        display: flex;
    }
    div.dataTables_wrapper div.dataTables_filter label{
        width: 84%;
    }
    .table-title a {
        margin-top: -34px !important;
        margin-right: 10px !important;
    }
    .box-header>.box-tools {
        position: relative !important;
        margin-top: 30px !important;
        /*margin-right: 120px !important;*/
    }
    .box-header {
        padding: 10px !important;
    }

    .table-title{ width: 100%;text-align: center;}
    .table-title a {
    margin-top: 4px !important;
    margin-right: 10px !important;
    float: none;
    text-align: center;
    display: inline-block;
}
}
div#work_to_do_table_paginate {
    display: block !important;
}
.pull-right-add {

    left: 75% !important;

    padding-left:228px;

}

/* ===== */

#exampleletter_info {
	padding-top: 2px;
	margin-left: 20px;
	margin-bottom: 0 !important;
}
.text-center.ac-td {
	white-space: nowrap;
}
.text-center.ac-td a {
	display: inline-block;
	width: 30px;
	margin-right: 5px !important;
}
section.content-header>h1 {
        font-size: 26px;
        margin: 10px;
    }

    .table-responsive{
        overflow-y: hidden;
    }
    .dataTables_paginate a {
	padding: 6px 10px;

}
#exampleletter_paginate {
	margin: -32px 0;
}
.dt-buttons {
	margin-bottom: 10px;
    margin-right: 170px;
}

@media (max-width:1399px) {
    
    .add-ref {
        padding: 0 !important;
        width: 150px;
    }
}
@media (max-width: 1250px) {
  .dt-buttons img {
    width: 25px;
  }
}
@media (max-width: 1100px) {

.add-ref {
	top: 70px;
	right: 15px;
	left: auto !important;
}
/* #exampleletter_wrapper .dt-buttons {
	width: 100%;
	text-align: right;
} */
}
@media (max-width: 992px) {
.add-ref {
	position: unset;
	display: block;
	width: 100%;
	margin-bottom: 10px;
}
.add-ref a {
	width: 150px;
	margin-left: auto;
	margin-right: 0;
}
#exampleletter_filter input {
  width: 100% !important;
  max-width: 65%;
}
#exampleletter_filter {
	width: 50% !important;
	margin-top: 6px;
}

#exampleletter_filter label {
	width: 100%;
}
#exampleletter_wrapper .dt-buttons {
	width: 50%;
	text-align: right;
}
}


@media (max-width: 767px) {
    .table-responsive {
	overflow: auto !important;
	border: none !important;
}
}
@media (max-width: 576px) {
    #exampleletter_filter {
	/* width: 100% !important; */
	margin-top: 0;
}
#exampleletter_wrapper .dt-buttons {
	/* width: 100%; */
	text-align: right;
}


}
@media (max-width: 480px) {
    #exampleletter_filter {
	width: 100% !important;
}
#exampleletter_wrapper .dt-buttons {
	width: 100%;
}
.add-ref a {
	margin: 0 auto !important;
}
#exampleletter_wrapper .dt-buttons {
	text-align: center;
}
section.content-header > h1 {
	font-size: 20px;
}
}

</style>

<div class="main">
    
    <!-- Content Header (Page header) -->

       <section class="content-header">

              <h1 class="panel-title">Home Page Date<span style="float:right;">Add / View / Edit</span></h1>

      </section>
   
   <!-- Main content -->
   <section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

      <div class="col-md-12">
        
	  <form method="post" action="{{route('emphomepagedate.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

{{csrf_field()}}

<input type="hidden" name="id" value="{{ $Referance->id ?? '' }}">
	<div class="form-tab">

		<label class="col-md-5 control-label"> Home page date:</label>

		<div class="col-md-2" style="min-width: 150px;">

			<input class="form-control datepicker" value="{{$Referance->home_page_date ?? ''}}" placeholder="Home page date" name="home_page_date" id="home_page_date" style="text-align:center;">

			@if ($errors->has('home_page_date'))

				<span class="help-block">

				<strong>{{ $errors->first('home_page_date') }}</strong>

				</span>

			@endif

		</div>

	</div>						
<div class="card-footer">

	<div class="form-group  file-group">

		<label class="control-label col-md-5 hide_991"></label>

		<div class="col-xs-2" style="width:90px;">
		
			<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="margin: 0;padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;margin-top: 10px !important;">

		</div>

		<div class="col-xs-2" style="width:155px;">

			<a class="btn_new_cancel" href="{{url('employee/emphomepagedate')}}" style="margin: 0;padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;margin-top: 10px !important;">Cancel</a> 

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

<style>

    .dataTables_filter{display:block;}

</style>
@endsection()