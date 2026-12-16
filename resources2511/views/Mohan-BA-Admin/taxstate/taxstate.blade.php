@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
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

.add-btns {
    float: right;
    position: absolute;
    z-index: 1;
    top: 0px;
    right: 20px;
}

@media (max-width:400px) {
    .add-btns {margin-bottom: 10px;}
    .dt-buttons {margin-right: 0px;}
    
}

.dt-buttons button img {
    width: 25px;
}

.dt-buttons {
    float: right;
    margin-right: 101px;
    margin-bottom: 6px;
}
</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
        <h1>County<span style="float:right;">View / Edit</span></h1>
      </section>
    <div class="main-content">
        <div class="container-fluid">
        	<div class="panel">

				<div class="panel-body">
                    <div class="panel-body-form">
						<div class="col-md-12">
							<div class="row">
								<div class="add-btns">
								<a href="{{route('taxstate.create')}}"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add New</a>
						        </div>
							</div>

					<div class="table-responsive">
						<table class="table table-hover table-bordered" id="sampleTable3">
							<thead>
								<tr>
									<th style="text-align:center;width:5%;">#</th>
									<th style="text-align:center;" style="text-align:center;" style="text-align:center;" style="text-align:center;">State</th>
									<th style="text-align:center;" style="text-align:center;" style="text-align:center;">County</th>
                 					<th style="text-align:center;" style="text-align:center;">County Code</th>		
									<th style="text-align:center;width:10%;" class="noExport">Action</th>
								</tr>
							</thead>
							<tbody>
                                @foreach($price as $bus)
                          
								<tr>
									<td style="text-align:center;">{{$loop->index + 1}}</td>
									<td>{{$bus->state}}</td>
									<td>{{$bus->county}}</td>	                                     
									<td>{{$bus->countycode}}</td>
									<td  style="text-align:center;padding:5px !important;">
										<div style="display: flex;align-items: center;justify-content: center;">
											<a class="btn-action btn-view-edit" href="{{route('taxstate.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
											<form action="{{ route('taxstate.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
											{{csrf_field()}} {{method_field('DELETE')}}
											</form>
											
											<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
												{event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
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
			</div>
		</div>
	</div>		
</div>
	
@endsection()