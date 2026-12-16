@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<div class="main">
  <!-- Content Header (Page header) -->

  <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/contact')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Contact</h3>
      </div>
   </div>
</section>
    <!-- Main content -->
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
             <form  action="" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
				
	               <div class="form-group">
							<label class="control-label col-lg-4 col-md-3"> Date / Time :</label>
							<div class="col-md-2">
								<input name="date" type="text" id="date" class="form-control" value="{{date('M d-Y', strtotime($city->created_at))}}" />                                                           
							</div>
								<div class="col-md-2">
								<input name="date" type="text" id="date" class="form-control" value="{{date('g:i a ', strtotime($city->created_at))}}" />                                                           
							</div>
						</div>
						<div class="form-group">
							<label class="control-label col-lg-4 col-md-3"> Name :</label>
							<div class="col-lg-4 col-md-8">
								<input name="branch" type="text" id="branch" class="form-control" value="{{$city->fullname}}" />                                                           
									
							</div>
						</div>
						
						<div class="form-group">
							<label class="control-label col-lg-4 col-md-3">Email :</label>
							<div class="col-lg-4 col-md-8">
								<input name="branch" type="text" id="branch" class="form-control" value="{{$city->email}}" />                                                   
                                                
							</div>
						</div>
										
						<div class="form-group">
							<label class="control-label col-lg-4 col-md-3">Message :</label>
							<div class="col-lg-4 col-md-8">
								<textarea name="branch" type="text" id="branch" class="form-control" value=""> {{$city->subject}}</textarea>
								
							</div>
						</div>		
					</form>
						<div class="card-footer">
							<div class="button-box">
								<ul style="margin-bottom: 15px;">
									<li>
										<a class="btn btn-primary icon-btn" href="{{url('Ganesh-Admin/contact')}}"><< Back</a>
									</li>
									<li>
										<form action="{{ route('contact.destroy',$city->id) }}" method="post" style="display:none" id="delete-id-{{$city->id}}">
												{{csrf_field()}} {{method_field('DELETE')}}
										</form>
										<a class="btn_new_cancel" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$city->id}}').submit();} else{event.preventDefault();}" href="">Delete</a>
									</li>
								</ul>								
							</div>
						</div>
				
				</div>
			</div>
		</div>
	</div>
	  </section>
</div>
<script>
$("#branch1").mask("(999) 999-9999");
   $(".ext").mask("99999");
   $("#ext1").mask("99999");
   $("#ext2").mask("99999");
   //$("#telephoneNo2").mask("(999) 999-9999");
  // //$("#mobile_no").mask("(999) 999-9999");
   $(".usapfax").mask("(999) 999-9999");
  // $("#zip").mask("99999");
</script>
@endsection()