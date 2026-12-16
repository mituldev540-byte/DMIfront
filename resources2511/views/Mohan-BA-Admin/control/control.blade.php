@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<div class="main">
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="container-fluid">
        	<div class="panel">
                <div class="panel-heading">
                    <h3 class="panel-title">View / Edit Control Number</h3>
                </div>

				<div class="panel-body">
                    <div class="panel-body-form">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-3 pull-right">
									<a href="{{route('control.create')}}" class="btn btn-primary btn-block add_new_emp">Add New</a>
								</div>
							</div>
						
								<div class="table-responsive">
									<table class="table table-hover table-bordered" id="sampleTable3">
										<thead>
											<tr>
												<th>#</th>
												<th>State</th>
												<th>Control Number</th>
										
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
			                                @foreach($control as $bus)
			                          
											<tr>
												<td>{{$loop->index + 1}}</td>
												<td>{{$bus->statename}}</td>
												<td>{{$bus->controlname}}</td>
			                                    <td>
													<a class="btn-action btn-view-edit" href="{{route('control.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
			                                        <form action="{{ route('control.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
			                                        {{csrf_field()}} {{method_field('DELETE')}}
			                                        </form>
			                                        
													<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
			                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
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
	
@endsection()