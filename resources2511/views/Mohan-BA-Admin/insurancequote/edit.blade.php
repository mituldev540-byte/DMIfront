@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
              <h1>Edit Insurance Quote</h1>
            </section>
    <div class="main-content">
        <div class="container-fluid">

            <div class="panel">

			<div class="panel-body">
                <div class="panel-body-form">
					<div class="col-md-12">
					<form method="post" action="{{route('insurancequote.update',$insquote->id)}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
					{{csrf_field()}}{{method_field('PATCH')}}
						<div class="form-group {{ $errors->has('bondtype') ? ' has-error' : '' }}">
							<label class="control-label col-md-3">State:</label>
							<div class="col-md-4">
								<select name="bondtype" id="bondtype" class="form-control fsc-input">

								<option value="{{$insquote->bondtype}}">Select</option>
                                <option value="Residential">Residential</option>
                                <option value="Commercial">Commercial</option>
							</select>                                                            
									@if ($errors->has('bondtype'))
										<span class="help-block">
											<strong>{{ $errors->first('bondtype') }}</strong>
										</span>
									@endif
							</div>
						</div>
						
						
						<div class="form-group {{ $errors->has('bondname') ? ' has-error' : '' }}">
							<label class="control-label col-md-3">Control Number:</label>
							<div class="col-md-4">
								<input style="text-transform: capitalize;" name="bondname" type="text" id="bondname" class="form-control" value="{{$insquote->bondname}}" />
								@if ($errors->has('bondname'))
										<span class="help-block">
											<strong>{{ $errors->first('bondname') }}</strong>
										</span>
									@endif
							</div>
						</div>	
						<div class="card-footer">
							<div class="row">
								<div class="col-md-8 col-md-offset-3">
									<input class="btn btn-primary icon-btn" type="submit" name="submit" value="save">
								</div>
							</div>
						</div>
						
					</form>
					</div>
				</div>
			</div>
			</div>
		</div>
	</div>
</div>

@endsection()