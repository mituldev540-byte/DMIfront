@extends('Mohan-BA-Admin.layouts.app')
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

/* =============== */

.check-box {display: flex;align-items: center; float: left;}
.check-box > label{text-align: left !important; white-space: nowrap;}
.btn-box > ul { display: flex;justify-content: center;padding: 0;list-style: none;width: 100%;}
.check-box {
	margin-right: 50px;
}
.card-footer {
	margin-top: 10px;
}
input[type="checkbox"], input[type="radio"] {
	width: 20px;
	height: 20px !important;
}
</style>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>
<!-- MAIN -->
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
             <h1>Edit Frequently Asked Question</h1>
            </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            
            <div class="panel-body">
              <div class="">
                <!--<div class="col-md-12">-->
                <!--    <div class="wizard">-->
                       

                        <div class="col-md-12">
				<div class="">
			      <div class="box-header">
              
              <div class="box-tools pull-right"></div>
			  		<div class="col-md-12">			
						<form method="post" action="{{route('faq.update',$faqs->id)}}" id="register_form" class="form-horizontal"  enctype="multipart/form-data">
						{{csrf_field()}} {{method_field('PATCH')}}
						<div class="form-group{{ $errors->has('subject') ? ' has-error' : '' }}">
							<label class="control-label col-md-4 pll-0">Question :</label>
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
							<label class="control-label col-md-4 pll-0">Answer :</label>
							<div class="col-md-5">
									<input name="answer" type="text" id="website"  value="{{$faqs->answer}}" class="form-control">			
							</div>
						</div>	
						<div class="form-group">
						<label class="control-label col-md-4 pll-0">View Access :</label>
						<div class="col-lg-8 col-md-8">
							<div class="check-box">
								<input type="checkbox" class="form-control"  name="View_Access_FSC_Employee" id="View_Access_FSC_Employee" value="1" @if($faqs->View_Access_FSC_Employee =='1') checked @endif> 
								<label for="View_Access_FSC_Employee" class="control-label col-md-3"> Employee / User</label>
							</div>

							<div class="check-box">
								<input type="checkbox" class="form-control" name="View_Access_Client" id="View_Access_Client" value="1" @if($faqs->View_Access_Client =='1') checked @endif> 
								<label for="View_Access_Client" class="control-label col-md-3">Member</label>
							</div>

							<div class="check-box"style="margin-right:0px;">
								<input type="checkbox" class="form-control" name="View_Access_Client_Employee" id="View_Access_Client_Employee" value="1" @if($faqs->View_Access_Client_Employee =='1') checked @endif> 
								<label for="View_Access_Client_Employee" class="control-label col-md-3">Agent / Agancy</label>
							</div>
						</div>
					</div>
              	
            </div>
					
							
						</div>	
						    
						
						<div class="input_fields_wrap_notes">
										
						<div class="card-footer">
							<div class="btn-box">
								<ul>
									<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
									<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/faq')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> </li>
								</ul>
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

