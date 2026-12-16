@extends('front-section.app')
@section('main-content')
<style type="text/css">
.help-block strong { color:#a94442; font-size:15px; font-weight:normal; margin-left:28px; }
.help-block { color:#a94442; }
#residential-error { position:absolute; top:-18px; }
.navbar.slider-from-navbar { opacity:0; pointer-events:none; min-height:auto; }
.step-box { border-top:0; }
.slider-from { margin: 20px 0 60px; }
.slider-from-tab { float:left; width:100%; padding:14px 10px 10px 10px; }
.resi { display: none;}
.commmerical { display:none;}
.plus { font-size:25px !important; padding: 3px 0 0 10px !important; }
.create_my { margin:0 auto; width:100%; float:left; text-align:center; }
.create_my_btn { margin-bottom:-80px; }

.regsiterpage .registercontainer {
    width: 100%;
    background: #ffffff;
    margin-bottom: 50px;
    border-radius: 15px;
    min-height: 600px;
    padding: 40px;
}
.regsiterpage .registercontainer .formbox {
    margin-bottom: 20px;
    background: #f8f8f8;
    padding: 20px 30px;
    border-radius: 15px;
    width: 100%;
}
.regsiterpage .registercontainer .formbox h3 {
    font-size: 25px;
    font-weight: 600;
    margin-bottom: 20px;
}
.regsiterpage .registercontainer .formbox ul {
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: space-between;
}
.regsiterpage .registercontainer .formbox ul .threecol {
    width: 32%;
}
.regsiterpage .registercontainer .formbox ul li {
    list-style: none;
    margin-bottom: 20px;
}
.formbox ul li {
    position: relative;
}
.regsiterpage .registercontainer .formbox ul li .form-control {
    height: 50px;
}
.form-control {
    display: block;
    width: 100%;
    padding: .375rem .75rem;
    font-size: 15px;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: .25rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
}
.regsiterpage .registercontainer .formbox ul .fivecol {
    width: 18.5%;
}
.regsiterpage .registercontainer .formbox ul .wd30 {
    width: 29%;
}
.regsiterpage .registercontainer .formbox ul .fivecol {
    width: 18.5%;
}
.regsiterpage .registercontainer .formbox ul .wd30 {
    width: 29%;
}
.regsiterpage .registercontainer .formbox ul .twocol {
    width: 49%;
}
.regsiterpage .registercontainer .formbox ul .fourcol {
    width: 23.5%;
}
.regsiterpage .registercontainer .formbox ul .onecol {
    width: 100%;
}
</style>
<div class="web-home-banner">
			<div class="home-banner">
				<div class="container regsiterpage" style="padding-top:80px;">
					    
				<div class="registercontainer">
             
              <form id="applyService" method="post" action="{{url('/companyinfo')}}" method="post" novalidate="novalidate">
			    {{csrf_field()}}

                    <div class="formbox">
                      <h3><?php if(isset($servicetype)!=''){echo $servicetype;} ?></h3>
                      <input type="hidden" name="servicename" id="servicename" value="">
					  <input type="hidden" name="servicetype" value="<?php if(isset($servicetype)!=''){echo $servicetype;} ?>">
											
                      <ul>
                        <li class="threecol"><input type="text" class="form-control" id="company_name" name="company_name" placeholder="Company Name *"></li>
                        <li class="threecol">	<input type="text" class="form-control" id="business_name" name="business_name" placeholder="Business Name *">
													</li>
                        <li class="threecol">	<input class="form-control" name="type_of_business" id="type_of_business" placeholder="Type Of Business *">
													<span></span></li>
                       
                      </ul>
                   </div>

                   <div class="formbox">
                    <h3>Contact Information</h3>
                    <ul>
                      <li class="fivecol">
                          <select class="form-control" name="mr"><option value="Mr.">Mr.</option><option value="Ms.">Ms.</option><option value="Mrs.">Mrs.</option></select></li>
                      <li class="wd30"><input type="text" name="firstName" class="form-control" id="firstName" placeholder="First Name *"></li>
                      <li class="fivecol">	<input type="text" class="form-control" name="middleName" id="middleName" placeholder="Middle"></li>
                      <li class="wd30"><input type="text" name="lastName" class="form-control" id="lastName" placeholder="Last Name *"></li>
                      <li class="twocol"><input type="text" class="form-control" id="address" name="address" placeholder="Address 1 *"></li>
                      <li class="twocol"><input type="text" class="form-control" id="address2" name="address2" placeholder="Address 2"> </li>
                      <li class="fourcol">
                       	<select name="countryId" id="countryId" class="form-control ">
						<option value="1">USA</option>
						</select>
                      </li> 
                      <li class="fourcol">
                       	<input type="text" class="form-control" id="city" name="city" placeholder="City *"></li> 
                      <li class="fourcol">
                       <select name="stateId" id="stateId" class="form-control">
																<option value="">State</option>
																<option value="2">AK</option>
																<option value="3">AS</option>
																<option value="4">AZ</option>
																<option value="5">AR</option>
																<option value="6">CA</option>
																<option value="7">CO</option>
																<option value="8">CT</option>
																<option value="9">DE</option>
																<option value="10">DC</option>
																<option value="11">FM</option>
																<option value="12">FL</option>
																<option value="13">GA</option>
																<option value="14">GU</option>
																<option value="15">HI</option>
																<option value="16">ID</option>
																<option value="17">IL</option>
																<option value="18">IN</option>
																<option value="19">IA</option>
																<option value="20">KS</option>
																<option value="21">KY</option>
																<option value="22">LA</option>
																<option value="23">ME</option>
																<option value="24">MH</option>
																<option value="25">MD</option>
																<option value="26">MA</option>
																<option value="27">MI</option>
																<option value="28">MN</option>
																<option value="29">MS</option>
																<option value="30">MO</option>
																<option value="31">MT</option>
																<option value="32">NE</option>
																<option value="33">NV</option>
																<option value="34">NH</option>
																<option value="35">NJ</option>
																<option value="36">NM</option>
																<option value="37">NY</option>
																<option value="38">NC</option>
																<option value="39">ND</option>
																<option value="40">MP</option>
																<option value="41">OH</option>
																<option value="42">OK</option>
																<option value="43">OR</option>
																<option value="44">PW</option>
																<option value="45">PA</option>
																<option value="46">PR</option>
																<option value="47">RI</option>
																<option value="48">SC</option>
																<option value="49">SD</option>
																<option value="50">TN</option>
																<option value="51">TX</option>
																<option value="52">UT</option>
																<option value="53">VT</option>
																<option value="54">VI</option>
																<option value="55">VA</option>
																<option value="56">WA</option>
																<option value="57">WV</option>
																<option value="58">WI</option>
																<option value="59">WY</option>
															</select>
                      </li>
                      <li class="fourcol">
                        <input type="text" class="form-control income_number" id="zip" name="zip" minlength="5" maxlength="6" placeholder="Zipcode *">
                      </li>
                      <li class="fourcol">
                       	<input type="text" class="form-control income_number" id="telephoneNo1" name="telephoneNo1" minlength="10" maxlength="10" placeholder="Telephone 1 *">
													</li>
                      <li class="fourcol">
                        	<select name="telephoneNo1Type" id="telephoneNo1Type" class="form-control">
																<option value="">Select</option>
																<option value="Mobile">Mobile</option>
																<option value="Home">Home</option>
																<option value="Office">Office</option>
																<option value="Other">Other</option>
															</select>
                      </li>
                      <li class="fourcol">
                        <input type="text" id="ext1" name="ext1" class="form-control income_number" placeholder="Ext" style="display:none;">
                      </li>
                      <li class="fourcol">
                        &nbsp;</li>
                      
                      <li class="fourcol">
                        	<input type="text" class="form-control income_number" id="telephoneNo2" name="telephoneNo2" minlength="10" maxlength="10"  placeholder="Telephone 2">
													
                      </li>
                      <li class="fourcol">
                      	<select name="telephoneNo2Type" id="telephoneNo2Type" class="form-control">
																<option value="">Select</option>
																<option value="Mobile">Mobile</option>
																<option value="Home">Home</option>
																<option value="Office">Office</option>
																<option value="Other">Other</option>
															</select>
                      </li> 
                        <li class="fourcol">
                        	<input type="text" id="ext2" name="ext2" class="form-control income_number" placeholder="Ext" style="display:none;">
                      </li>
                      <li class="fourcol">
                        &nbsp;</li>
                    
                      <li class="fourcol">
                        <input type="text" name="fax" id="fax" class="form-control income_number" placeholder="Fax Number" minlength="10" maxlength="10">
                      </li> 
                      <li class="twocol">
        &nbsp;              </li> 
                      
                      <li class="twocol">
                        <input type="text" class="form-control" id="email" name="email" placeholder="Email Address *">
                      </li> 
                       <li class="twocol">
        <input class="form-control" id="reference" name="reference" value="" placeholder="Reference Code">            </li> 
                     
                     
                      <li class="twocol">
                        <textarea class="form-control" rows="3" id="note" name="note" placeholder="Note"></textarea> 
                      </li>
                      <li class="twocol">
        &nbsp;              </li> 
                      
                                             <li class="twocol">
                        <div class="captchabox">
                          <input class="form-control" type="text" placeholder="Write Text Here" name="captcha" id="captcha">
                          
                        </div>
                      </li> 
                      <!--<li class="twocol"><img style="width:20% !important;" src="captcha.php"></li>-->
                      <li class="onecol text-left">
                        <button type="submit" name="save" id="save" class="btn btn-primary btnsubmit">SUBMIT</button>
                    </li>

                    </ul>
                 </div>
                 </form>
            </div>
					
				</div>
			</div>
		</div>
		
		
	

</div>





<script type="text/javascript">
    

$(document).ready(function() 
{
    $('#applyService').validate({
        rules: { 
                company_name: {
                    required: true,
                    },
                business_name: {
                    required: true,
                    },
                type_of_business: {
                    required: true,
                    },
                firstName: {
                    required: true,
                    },
                middleName: {
                    required: true,
                    },
                lastName: {
                    required: true,
                     },
                address: {
                    required: true,
                    },
                    
                city: {
                    required: true,
                    },
                stateId: {
                    required: true,
                    },
                zip: {
                    required: true,
                    },
                telephoneNo1: {
                    required: true,
                    },
                telephoneNo1Type: {
                    required: true,
                    },
                email: {
                    required: true,
                    }
            },
            messages: {
   
                company_name: {
                    required: "Please Enter Company Name",
                        },
                business_name: {
                    required: "Please Enter Busines Name",
                        },
                type_of_business: {
                    required: "Please Enter Business Type",
                    },
                firstName: {
                    required: "Please Enter First Name",
                    },
                middleName: {
                    required: "Please Enter Middle Name",
                    },
                lastName: {
                    required: "Please Enter Last Name",
                    },
                    
                    
                address: {
                    required: "Please Enter Address",
                    },
                city: {
                    required: "Please Enter City",
                    },
                stateId: {
                    required: "Please Select State",
                    },
                zip: {
                    required: "Please Enetr Zip-Code",
                    },
                telephoneNo1: {
                    required: "Please Enter Mobile Number",
                    },
                telephoneNo1Type: {
                    required: "Please Select Mobile Type",           
                     },
                email: {
                    required: "Please Enter Email",            
                    }
       },
    });   		
});










    $(".income_number").on("input", function(evt) 
    {
		var self = $(this);
		self.val(self.val().replace(/[^\d].+/, ""));
		if ((evt.which < 48 || evt.which > 57)) 
		{
			evt.preventDefault();
		}
    });

$("#one").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#7").prop("checked", !$("#7").prop("checked"));
});

$("#two").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#1").prop("checked", !$("#1").prop("checked"));
});

$("#three").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#2").prop("checked", !$("#2").prop("checked"));
});

$("#four").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#4").prop("checked", !$("#4").prop("checked"));
});

$("#five").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#5").prop("checked", !$("#5").prop("checked"));
});

$("#six").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#8").prop("checked", !$("#8").prop("checked"));
});

$("#seven").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#9").prop("checked", !$("#9").prop("checked"));
});

$("#eight").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#10").prop("checked", !$("#10").prop("checked"));
});

$("#nine").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#11").prop("checked", !$("#11").prop("checked"));
});

$("#ten").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#12").prop("checked", !$("#12").prop("checked"));
});

$("#thirteen").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#13").prop("checked", !$("#13").prop("checked"));
});

$("#fourty").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#14").prop("checked", !$("#14").prop("checked"));
});

$("#fifteen").click(function(e) {
  if((e.target).tagName == 'INPUT') return true; 
  e.preventDefault();
  $("#15").prop("checked", !$("#15").prop("checked"));
});
</script>

<script>
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        document.getElementById("one").style.display = "block";
    } else {
        document.getElementById("one").style.display = "none";
    }
}
// When the user clicks on the button, scroll to the top of the document
function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction2() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction3() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction4() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction5() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction6() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction7() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction8() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction9() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

function topFunction10() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}
</script>

@endsection