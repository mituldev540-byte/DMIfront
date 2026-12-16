@extends('customers.layouts.app')

@section('main-content')
<style>
    .form-check{width: 50%;float: left;}
    #photo1{
        display:none;
    }
	.error { 
		color:red;
	}
    input[type=checkbox] + label {
    background: url(icon_checkbox.png) no-repeat left top;
    padding-left: 10px;
    margin-top: 3px;
    height: 25px;
}
input[type=checkbox], input[type=radio]{
    width: 20px;
    height: 20px;
}
.form-check{
    display:flex;
}
.form-horizontal .control-label{
    padding-top:0px;
}
.fc-prev-button.fc-button {
    border: 2px solid #5120a7 !important;
    background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;
    color: #ffffff !important;
    margin-right: 5px !important;
    border-radius: 3px !important;
}
th.fc-day-header.fc-widget-header {
    background: #9675ce;
    color: #ffffff;
    line-height: 30px;
}
.fc-myCustom1-button {
    background-image: none !important;
    border: 2px solid #5120a7 !important;
    margin-right: 4px !important;
}
.fc-next-button.fc-button {
    border: 2px solid #5120a7 !important;
    background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;
    color: #ffffff !important;
    margin-left: 4px !important;
    border-radius: 3px !important;
}
.fc-state-down, .fc-state-active {
    background-color: #9675ce !important;
    color: #FFF !important;
}
</style>

<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" rel="stylesheet">
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>
<!-- MAIN -->
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1>Frequently Asked Questions</h1>
            </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <div class="panel-body">
              <div class="panel-body-form">
                
                    <div class="col-md-12">
            				<div class="box box-success" style="
    height: 500px;
">
            			      <div class="box-header">
                          
                          <div class="box-tools pull-right">
                            
                          </div>
                        </div>
            				<div class="col-md-12">			
            					<form method="post" action="{{route('memberfaq.store')}}" class="form-horizontal" id="register_form" enctype="multipart/form-data">
            					{{csrf_field()}}
            						<div class="form-group">
            							<label class="control-label col-md-3">Question <span class="star-required"></span>:</label>
            							<div class="col-md-5">
            								<input name="question" type="type" id="subject" class="form-control" placeholder="Subject" required>
            							</div>
            								<div class="col-md-1 purchase_estimate_date-asterisksubject error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>  
            						</div>	
            						
            						<div class="form-group">
            							<label class="control-label col-md-3">Answer :</label>
            							<div class="col-md-5">
            									<input name="answer" type="text" id="website" class="form-control" placeholder="Website" required>			
            							</div>
            								<div class="col-md-1 purchase_estimate_date-asteriskwebsite error" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>  
            						</div>
									
            						
            						
                						<div class="card-footer">
                						    <div class="form-group">
                							<label class="control-label col-md-3"></label>
                							<div class="col-md-2" style="margin-left: 13% !important;">
                							    <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                							</div>
                							<div class="col-md-2 row" style="margin-left: -8% !important;">
                							    <a class="btn_new_cancel" href="{{url('employee/memberfaq')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> 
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
      </div>   
    </div>
   <!-- Copy Fields -->
<script>
$("#telephone").mask("(999) 999-9999");   
var room1 = 1;
var coun ='';
var z = room1 + coun; 
function education_field_note() {
room1++;
z++;
var objTo = document.getElementById('input_fields_wrap_notes')
var divtest = document.createElement("div");
divtest.setAttribute("class", "form-group removeclass"+z);
divtest.innerHTML = '<label class="control-label col-md-3">Step '+ z +' :</label><div class="col-md-5"><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]"  rows="1" type="text" style="height: 80px !important;" id="step" placeholder="Create Step" class="form-control"></textarea></div><div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin"><label class="file-upload btn btn-primary">Browse for file <input name="photo[]" onchange="pressedfed_file7('+z+')"  style="opecity:0;display:none;" placeholder="Upload Service Image" id="photo'+ z +'" type="file"></label><span id="photo_file'+ z +'"></span></div></div><div class="col-md-1"> <button class="btn btn-danger" type="button" onclick="remove_education_fields('+ z +');"  style="width: 50px;  margin-left: 8px;"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';
var rdiv = 'removeclass'+z;
var rdiv1 = 'Schoolname'+z;
objTo.appendChild(divtest)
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
function remove_education_fields(rid) {
$('.removeclass'+rid).remove();
z--;
room1--;
}
</script>

<script> 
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
window.pressedfed_file = function(){
	var b = document.getElementById('photo1');
	if(b.value == "")
	{
		tax_fed_file12.innerHTML = "Choose file";
		$("#photo_file1").html('Choose file');
	}
	else
	{
		var theSplit = b.value.split('\\');
		$("#photo_file1").html(theSplit[theSplit.length-1]);
	}
};
$(document).ready(function()
{
        $("#telephone").on("input", function(evt) {
		var self = $(this);
		self.val(self.val().replace(/[^\d].+/, ""));
		if ((evt.which < 48 || evt.which > 57)) 
		{
			evt.preventDefault();
		}});
        
		$("#register_form").validate(
		{
				rules: {
					subject: {
							required: true,
							minlength: 3
								},
					website: {
							minlength: 5,
							url:true
								},
					software: {
							minlength: 1
								},
				
								
				},

				messages:{
					subject: {
							required: "Please enter a subject",
							minlength: "Please enter a atleast at 3 characters!"
								},
					website: {
							minlength: "Please enter a atleast at 5 characters!"
								},
					software: {
                            minlength: "Please enter a atleast at 5 characters!"
								},
					
			},
		});		
});	


</script>
<script>
	$('#subject').keyup(function(e) {
		$('.purchase_estimate_date-asterisksubject').hide();
	});
    
    $('#website').keyup(function(e) {
		$('.purchase_estimate_date-asteriskwebsite').hide();
	});
    
</script>

@endsection()

