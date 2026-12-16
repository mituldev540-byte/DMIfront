@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style type="text/css">
.form-control::placeholder { color: #777; }
.sub_label {
    display: block;
    font-size: 13px;
    padding: 2px 5px 0 0;
    color: #000;
    margin: 15px 0;
}
</style>

<div class="main">
    <!-- MAIN CONTENT -->

	  <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('/employee/empadminupload')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Upload</h3>
      </div>
   </div>
</section>
    <div class="main-content">
        <div class="container-fluid">

            <div class="panel">

			<div class="panel-body">
                <div class="panel-body-form">
					<div class="col-md-12">
					<form method="post" action="{{route('empadminupload.update', $empadminupload->id)}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
					{{csrf_field()}}{{method_field('PATCH')}}
					<div class="form-tab {{ $errors->has('user_type') ? ' has-error' : '' }}">
							<label class="col-md-3">User Type :</label>
							<div class="col-md-6">
								<select name="user_type" type="text" id="user_type" class="form-control">
                                <option value=""> Select</option>
                                <option value="Customer" @if($empadminupload->user_type=='Customer') selected @endif>Customer</option>
                                <option value="Agent" @if($empadminupload->user_type=='Agent') selected @endif>Agent</option>
                                <option value="Employee" @if($empadminupload->user_type=='Employee') selected @endif>Employee</option>
                                <option value="Admin" @if($empadminupload->user_type=='Admin') selected @endif>Admin</option>
                                </select>   
                                    @if ($errors->has('user_type'))
										<span class="help-block">
											<strong>{{ $errors->first('user_type') }}</strong>
										</span>
									@endif
							</div>
						</div>
						<div class="form-tab {{ $errors->has('upload_name') ? ' has-error' : '' }}">
							<label class="col-md-3">Upload Name :</label>
							<div class="col-md-6">
								<select name="upload_name" type="text" id="upload_name" class="form-control" value="">
                                <option value=""> Select</option>
<option value="SOS Certificate" @if($empadminupload->upload_name=='SOS Certificate') selected @endif> SOS Certificate</option>
<option value="SOS-AOI" @if($empadminupload->upload_name=='SOS-AOI') selected @endif> SOS-AOI</option>
<option value="CERTIFICATE OF ORGANIZATION"  @if($empadminupload->upload_name=='CERTIFICATE OF ORGANIZATION') selected @endif> CERTIFICATE OF ORGANIZATION</option>
                                <option value="ARTICLES OF ORGANIZATION"  @if($empadminupload->upload_name=='ARTICLES OF ORGANIZATION') selected @endif>ARTICLES OF ORGANIZATION</option>
<option value="{{ Auth::user()->id}}"  @if($empadminupload->upload_name==Auth::user()->id) selected @endif>Business License {{ Auth::user()->business_license_jurisdiction}} {{ Auth::user()->business_license}}</option>
@foreach($admin_professional as $admin_pr)
<option value="{{$admin_pr->pro_id}}" @if($empadminupload->upload_name==$admin_pr->pro_id) selected @endif>Professional License {{$admin_pr->profession}} {{$admin_pr->profession_state}}</option>
@endforeach
                                </select>   
                                    @if ($errors->has('upload_name'))
										<span class="help-block">
											<strong>{{ $errors->first('upload_name') }}</strong>
										</span>
									@endif
							</div>
						</div>
						
						<div class="form-tab {{ $errors->has('upload') ? ' has-error' : '' }}">
							<label class="col-md-3">Upload :</label>
							<div class="col-md-6">								
                        <input type="file" name="upload" id="upload" class="form-control"/>
                         <input type="hidden" name="upload1" id="upload1" value="{{$empadminupload->upload}}">
                            @if ($errors->has('upload'))
								<span class="help-block">
									<strong>{{ $errors->first('upload') }}</strong>
								</span>
							@endif
							</div>
						</div>
						<div class="form-tab {{ $errors->has('licence_period') ? ' has-error' : '' }}">
							<label class="col-md-3">Renewal :</label>
							<div class="col-md-2">
							<input type="text" name="licence_period" id="licence_period" class="form-control quantity" value="{{$empadminupload->licence_period}}" placeholder="Renewal" />
                            @if ($errors->has('licence_period'))
								<span class="help-block">
									<strong>{{ $errors->first('licence_period') }}</strong>
								</span>
							@endif
							</div>
							<div class="col-md-2">
							    <div class="row">
								<span style="margin-top: 6px;display: inline-block;">Year</span>
								</div>
							</div>
						</div>
						<div class="form-tab {{ $errors->has('expired_date') ? ' has-error' : '' }}" id="sandbox">
							<label class="col-md-3">Renewal Date :</label>
							<div class="col-md-2">
                        <input type="text" name="expired_date" id="expired_date" class="form-control" value="{{date('d-M',strtotime($empadminupload->expired_date))}}" placeholder="Expired Date"/>
                            @if ($errors->has('expired_date'))
								<span class="help-block">
									<strong>{{ $errors->first('expired_date') }}</strong>
								</span>
							@endif
							</div>
						</div>
						<div class="form-tab {{ $errors->has('reminder') ? ' has-error' : '' }}">
							<label class="col-md-3" style="margin-top: 16px;">Days :</label>
							<div class="col-md-2">
							        <span>Reminder</span>
                        <input type="text" name="reminder" id="reminder" value="{{$empadminupload->reminder}}" class="form-control quantity"/>
                            @if ($errors->has('reminder'))
								<span class="help-block">
									<strong>{{ $errors->first('reminder') }}</strong>
								</span>
							@endif
							</div>
							<div class="col-md-2">
							    
							    <span>Notification</span>
                        <input type="text" name="notification" id="notification" value="{{$empadminupload->notification}}" class="form-control quantity"/>
                            @if ($errors->has('notification'))
								<span class="help-block">
									<strong>{{ $errors->first('notification') }}</strong>
								</span>
							@endif
						
							</div>
							<div class="col-md-2">
							        <span>Warning</span>
                        <input type="text" name="warning" id="warning" value="{{$empadminupload->warning}}" class="form-control quantity"/>
                            @if ($errors->has('warning'))
								<span class="help-block">
									<strong>{{ $errors->first('warning') }}</strong>
								</span>
							@endif
							</div>
						</div>
						<div class="form-tab">
							<label class="col-md-3">Website Link :</label>
							<div class="col-md-6">
								<input type="text" name="website_link" id="website_link" class="form-control" value="{{$empadminupload->website_link}}" placeholder="Website Link" />
								<p><span class="sub_label">This is for Renewal Website Link:</span></p>
							</div>
						
						</div>
						<div class="form-tab"  style="margin-top:10px">
							<label class="col-md-3">Name :</label>
							<div class="col-md-6">
								<input type="text" name="name" id="name" class="form-control" value="{{$empadminupload->name}}" placeholder="Name" />
							</div>
						</div>
						<div class="form-tab">
							<label class="col-md-3">Main Website :</label>
							<div class="col-md-4">
								<input type="text" name="main_website" id="main_website" class="form-control" value="{{$empadminupload->main_website}}" placeholder="Main Website" />
							</div>
						</div>
							<div class="form-tab">
							<label class="col-md-3">Telephone :</label>
							<div class="col-md-2">
								<input type="text" name="telephone" id="telephone" class="form-control" value="{{$empadminupload->telephone}}" placeholder="Telephone" />
							</div>
						</div>
						<div class="form-tab-button">
                                    	<div class="col-xs-12">
											<div class="btn-box">
												<ul>
													<li><button type="submit" class="btn_new_save"  name="submit">Save</button></li>
													<li><a href="{{url('/employee/empadminupload')}}" class="btn_new_cancel"> Cancel </a></li>
												</ul>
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
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker3.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.min.js"></script>

<script>
	$("#telephone").mask("(999) 999-9999");
var date = new Date();
var today = new Date(date.getFullYear(), date.getMonth(), date.getDate());

var optSimple = {
  format: 'dd-M',
  todayHighlight: true,
  orientation: 'bottom right',
  autoclose: true,
  container: '#sandbox'
};

var optComponent = {
  format: 'dd-M',
  container: '#datePicker',
  orientation: 'auto top',
  todayHighlight: true,
  autoclose: true
};

// SIMPLE
$( '#expired_date' ).datepicker( optSimple );

// COMPONENT
$( '#datePicker' ).datepicker( optComponent );

// ===================================

$( '#datepicker1' ).datepicker({
  format: "mm : dd : yyyy",
  todayHighlight: true,
  autoclose: true,
  container: '#box1',
  orientation: 'top right'
});

$( '#datepicker2' ).datepicker({
  format: 'mm \\ dd \\ yyyy',
  todayHighlight: true,
  autoclose: true,
  container: '#box2',
  orientation: 'top right'
});

$( '#datepicker1, #datepicker2, #simple, #datePicker' ).datepicker( 'setDate', today );
</script>
@endsection()