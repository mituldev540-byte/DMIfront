@extends('customers.layouts.app')
@section('main-content')
<style>
    .form-check{width: 50%;float: left;}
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
input[type=file]{
    display:none;
}
input[type=checkbox], input[type=radio] {
    width: 20px;
    height: 20px;
}
.form-horizontal .control-label{
    padding-top:0px;
}
</style>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>
<!-- MAIN -->
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
             <h1>Edit Frequently Asked Questions</h1>
            </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            
            <div class="panel-body">
              <div class="panel-body-form">
                <!--<div class="col-md-12">-->
                <!--    <div class="wizard">-->
                       

                        <div class="col-md-12">
				<div class="box box-success">
			      <div class="box-header">
              
              <div class="box-tools pull-right">
                
              </div>
            </div>
				<div class="col-md-12">			
					<form method="post" action="{{route('memberfaq.update',$faqs->id)}}" id="register_form" class="form-horizontal"  enctype="multipart/form-data">
					{{csrf_field()}} {{method_field('PATCH')}}
						<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">
							<label class="control-label col-md-3">Question :</label>
							<div class="col-md-5">
								<input name="question" type="type" id="subject" value="{{$faqs->question}}" class="form-control">
								@if ($errors->has('question'))
										<span class="help-block">
											<strong>{{ $errors->first('question') }}</strong>
										</span>
									@endif							
							</div>
						</div>	
							<div class="form-group{{ $errors->has('answer') ? ' has-error' : '' }}">
							<label class="control-label col-md-3">Answer :</label>
							<div class="col-md-5">
									<input name="answer" type="text" id="website"  value="{{$faqs->answer}}" class="form-control">			
							</div>
						</div>	
						
							
						</div>	
						    
						
						<div class="input_fields_wrap_notes">
										
						<div class="card-footer">
						    <div class="form-group">
							<label class="control-label col-md-3"></label>
							<div class="col-md-2" style="margin-left: 17% !important;">
<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
							</div>
							<div class="col-md-2 row" style="margin-left: -7% !important;">
<a class="btn_new_cancel" href="{{url('customers/memberfaq')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> 
							</div>
						</div>
						  </div>
						
					</form>
				</div>
			</div>
		</div>
                      
                <!--    </div>-->
                <!--</div>-->
          </div>
            
        </div>
      </div>
    </div>
    
       


     <!-- Copy Fields -->

    <script>
    $("#telephone").mask("(999) 999-9999");
    </script>

    <script>
		
		

function remove_education_fields(rid) {
$('.removeclass'+rid).remove();
z--;
room1--;
}
function finalstep1()
{
	if ($('#finalCheck1').is(":checked"))
	{
		$('#add_step_btn').hide();
	}
	else
	{
		$('#add_step_btn').show();
	}
}
window.pressedfed_file7 = function(count){
	var b = document.getElementById('photo'+count);
	if(b.value == "")
	{
		tax_fed_file12.innerHTML = "Choose file";
		$("#photo_file"+count).html('Choose file');
	}
	else
	{
		var theSplit = b.value.split('\\');
		$("#photo_file"+count).html(theSplit[theSplit.length-1]);
	}
};
</script>

    
@endsection()

