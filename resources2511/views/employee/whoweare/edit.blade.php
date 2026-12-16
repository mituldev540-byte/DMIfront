@extends('employee.employeelayouts.app')
@section('main-content')
<style>
	.main-content {
		padding: 10px 0;
	}
</style>
<div class="main">
    <!-- MAIN CONTENT -->
  

	  <section class="content-header">
   <div class="row">
      <div class="pull-left" style="padding-left:15px;">
            <a href="{{ url('employee/empwhoweare') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Who We Are</h3>
      </div>
   </div>
</section>
    <div class="main-content">
        <div class="container-fluid">

            <div class="panel">

			<div class="panel-heading">
                <div class="box-header">
					<div class="col-md-12">
					<form method="post" action="{{route('empwhoweare.update',$who->id)}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
					{{csrf_field()}}{{method_field('PATCH')}}
						
						<div class="form-group {{ $errors->has('description') ? ' has-error' : '' }}">
							<label class="control-label  col-md-2">Description:</label>
							<div class="col-md-8">
								<textarea style="text-transform: capitalize;" name="description" rows="10" type="text" id="description" class="form-control"> {!! $who->description !!} </textarea>
									@if ($errors->has('description'))
										<span class="help-block">
											<strong>{{ $errors->first('description') }}</strong>
										</span>
									@endif
									<script>
							 CKEDITOR.replace('description');
							</script>
							</div>
						</div>	</div></div>
						<div class="modal-footer" style="padding-bottom: 0;">
							<div class="row">
								<!--<div class="col-md-8 col-md-offset-2">
									<input class="btn btn-primary icon-btn" type="submit" name="submit" value="save">
								</div>-->
								<div class="col-xs-12">
									<div class="btn-box">
										<ul>
											<li><input class="btn_new_save" type="submit" name="submit" value="save"></li>
											<a class="btn_new_cancel" href="{{url('employee/empwhoweare')}}" style="padding:-1px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 
											
										</ul>
									</div>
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

@endsection()