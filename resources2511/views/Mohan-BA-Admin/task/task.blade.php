@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
label{float:left;}
  .btn-primary {
    background-color: #52b6ef !important;
    border-color: #52b6ef !important;
}
.buttons-copy{
    display:none;
}
.btn-view-edit,.btn-delete {
    background: transparent;
}
.fa-edit{
    color: #0f4cc5!important;
}
.fa-trash{
    color: #ef1010!important;
}
</style>
<div class="main">
    <section class="content-header">
     		<h1>Task<span style="float:right;">View / Edit</span></h1>
    </section>
<div class="main-content">
    <div class="container-fluid">
        <div class="panel">
      <!-- Content Header (Page header) -->
      <!-- Main content -->
    	<div class="panel-body">
                    <div class="panel-body-form">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-2 pull-right-add">
									<a href="{{route('task.create')}}" class="btn btn-primary btn-block add_new_emp">Add New Task</a>
								</div>
							</div>
				<div class="card-body col-md-12">
				
					@if ( session()->has('success') )
    <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
@endif
					<div class="table-responsive">
						<table class="table table-hover table-bordered" id="sampleTable3">
						
							<thead>
								<tr>
									<th>#</th>
									<th>Assign By</th>
									<th>Employee Name</th>
									<th>Title</th>
									<th>Description</th>
									<th>Commnet</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>							
							<tbody>
                           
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
@endsection()