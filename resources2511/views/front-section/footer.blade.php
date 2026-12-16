	@php
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
@endphp
		<div class="web-contact-section">
			<div class="container">
				<div class="col-md-12">
					<div class="footer-col quick-links">
					 <h4 style="margin-top:30px !important;">Quick Links</h4>
					</div>
				</div>
			</div>
		</div>

		<div class="web-footer">
			<div class="container">
				<div class="col-md-12">
					<div class="row">
					    
						
						 <div class="quick-links-grid">
    <ul>
        <li><a href="{{url('/')}}"><i class="fas fa-angle-right" style="color:fff !important;"></i>Home</a></li>
        <li><a href="{{url('/contact')}}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Contact Us</a></li>
        <li><a href="{{url('/complaints')}}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Complaint</a></li>
    </ul>
    <ul>
        <li><a href="{{route('customers.login') }}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Member Login</a></li>
        <li><a href="{{route('customers.memberinquiry') }}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Member Inquiry</a></li>
        <li><a href="{{ url('/customers/customerregister') }}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Member Registration</a></li>
        
    </ul>
    <ul>
        <li><a href="{{route('broker-agent.login') }}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Agent / Agency Login</a></li>
        <li><a href="{{route('broker-agent.inquiry') }}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Agent / Agency Inquiry</a></li>
         <li><a href="{{ url('broker-agent/registration') }}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Agent / Agency Registration</a></li>
       
    </ul>
    <ul>
         <li><a href="{{ url('/employee/login') }}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Employee</a></li>
         <li><a href="{{ url('/employment') }}"><i class="fas fa-angle-right"style="color:fff !important;"></i>Employment</a></li>
        <li><a href="" data-toggle="modal" data-target="#product_modal"><i class="fas fa-angle-right"style="color:fff !important;"></i>Industries</a></li>
       
        
        <!--<li><a href="#"><i class="fas fa-angle-right"></i>&nbsp;</a></li>-->
    </ul>
</div>	
					</div>
				</div>
			</div>
		</div>
<div class="vimbo_section">
    <div class="container-fluid">
        <div class="row">
						
						 <div class="footer-bottom-inner" style="color:fff;">
            <p>&copy; 2026 <strong>DO MY INSURANCE</strong>. All rights reserved.</p>
              <img src="{{ s3_public_url('forntcss/images/footer-logo-right.png') }}" alt="" style="width:12%;">
           
        </div>
					</div>
						</div>
						</div>
</div>


<!--Popup_one-->

<!--Popup_one-->




<!-- Include Bootstrap Wizard -->

<script type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>
<!--<script src="//cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap-wizard/1.2/jquery.bootstrap.wizard.min.js"></script>-->
<script type="text/javascript" src="{{URL::asset('frontcss/js/bootstrap.validation.min.js')}}"></script>
<script type="text/javascript" src="{{URL::asset('frontcss/js/bootstrapvalidator.min.js')}}"></script>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker.min.css" />
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.min.css" />
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.min.js"></script>


<!--<script type="text/javascript">
function checkemail()
{
 var basic_email=document.getElementById( "basic_email" ).value;
	
 if(basic_email)
 {
  $.ajax({
  type: 'post',
  url: '{{ URL::to('/checkagentmail') }}',
  data: {
   basic_email:email,
  },
  success: function (response) {
   $( '#email_status' ).html(response);
   if(response=="OK")	
   {
    return true;	
   }
   else
   {
    return false;	
   }
  }
  });
 }
 else
 {
  $( '#email_status' ).html("");
  return false;
 }
}

function checkall()
{
 var emailhtml=document.getElementById("email_status").innerHTML;

 if((emailhtml)=="OK")
 {
  return true;
 }
 else
 {
  return false;
 }
}

</script>-->


<script> 
$(document).ready(function(){
    $('.autoadd1').prop('disabled',true);
    $('.fnme').keyup(function(){
        $('.autoadd1').prop('disabled', this.value == "" ? true : false);     
    })
    $('.lnme').keyup(function(){
        $('.autoadd1').prop('disabled', this.value == "" ? true : false);     
    })
    $('#email_ai').keyup(function(){
        $('.autoadd1').prop('disabled', this.value == "" ? true : false);     
    })
    // $('.con_num').keyup(function(){
    //     $('.autoadd1').prop('disabled', this.value == "" ? true : false);     
    // })

    setInterval(function () {
    if ($('.con_num').val() <=10 )
        $(".autoadd1").prop('disabled',true );
    else
        $(".autoadd1").prop("disabled", false);
    }, 1);    
});


	function FillBilling(f) { 
		if(f.primaryemail.checked == true) { f.username.value = f.email.value;  } } 
</script>


<script>
var elem = document.getElementById("agent");
elem.onchange = function(){
    var hiddenDiv = document.getElementById("showMe");
    hiddenDiv.style.display = (this.value == "Broker");
};
</script>

<script>
var dat2 = $('#basic_ext1').val();
$('#basic_telephone_type1').on('change', function() {
if(this.value=='Office')
{
document.getElementById('basic_ext1').removeAttribute('readonly');
$('#basic_ext1').val();
}
else
{
document.getElementById('basic_ext1').readOnly =true;
  $('#basic_ext1').val('');
}
})
</script>
<script>
var dat2 = $('#basic_ext2').val();
$('#basic_telephone_type2').on('change', function() {
if(this.value=='Office')
{
document.getElementById('basic_ext2').removeAttribute('readonly');
$('#basic_ext2').val();
}
else
{
document.getElementById('basic_ext2').readOnly =true;
  $('#basic_ext2').val('');
}
})
</script>

<script>
var dat2 = $('#ext1').val();
$('#telephone_type1').on('change', function() {
if(this.value=='Office')
{
document.getElementById('ext1').removeAttribute('readonly');
$('#ext1').val();
}
else
{
document.getElementById('ext1').readOnly =true;
  $('#ext1').val('');
}
})
</script>
<script>
var dat2 = $('#ext2').val();
$('#telephone_type2').on('change', function() {
if(this.value=='Office')
{
document.getElementById('ext2').removeAttribute('readonly');
$('#ext2').val();
}
else
{
document.getElementById('ext2').readOnly =true;
  $('#ext2').val('');
}
})
</script>

<style>
    a {
    color: #fff !important;
    }
    /* ===========================
       FOOTER STYLES
    =========================== */
    #site-footer {
        background: #2a5684;
        color: #fff;
        font-size: 0.88rem;
        padding-left: 0px;
        margin-left: 0px;
        margin-top: 100%;
    }

    .footer-top {
        padding: 0px 5% 10px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
    }
    .quick-links-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.quick-links ul{
padding:0;
margin:0;
list-style:none;
}
    .quick-links-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
    .footer-grid {
        /*display: grid;*/
        /*grid-template-columns: 1.6fr  1.4fr;*/
        gap: 48px;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Brand */
    .footer-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 30px;
    }

    .footer-logo-icon {
        /* width: 100px; height: 100px; */
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        border-radius: 10px;
        display: grid;
        place-items: center;
        font-size: 18px;
        color: var(--navy);
    }

    .footer-logo-text span {
        display: block;
        /* font-family: 'Playfair Display', serif; */
        font-size: 1rem;
        font-weight: 700;
        color: var(--white);
    }

    .footer-logo-text small {
        font-size: 0.65rem;
        color: var(--gold-light);
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .footer-desc {
        line-height: 1.75;
        margin-bottom: 24px;
        max-width: 300px;
        font-size: 16px;
        font-weight: bold;
    }

    .footer-socials {
        display: flex;
        gap: 10px;
    }

    .footer-socials a {
        width: 38px; height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.12);
        display: grid;
        place-items: center;
        color: rgba(255,255,255,0.6);
        font-size: 0.85rem;
        transition: var(--transition);
    }

    .footer-socials a:hover {
        background: var(--gold);
        border-color: var(--gold);
        color: var(--navy);
        transform: translateY(-3px);
    }

    /* Columns */
    .footer-col h4 {
        /* font-family: 'Playfair Display', serif; */
        font-size: 23px;
        color: #fff;
        font-weight: bold;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 12px;
        border-bottom: 2px solid #337ab7;
            text-align: center;
    }

    .footer-col h4::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0;
        width: 36px; height: 2px;
        /*background: var(--gold);*/
        border-radius: 2px;
    }

    .footer-col ul li {
        margin-bottom: 10px;
    }

    .footer-col ul li a {
        color: #fff;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        font-size: 15px;
    }

    .footer-col ul li a i {
        font-size: 0.7rem;
        color: var(--gold);
        transition: transform 0.25s;
    }

    .footer-col ul li a:hover {
        color: var(--navy-mid);
        padding-left: 4px;
        font-weight: bold
    }

    /* Contact */
    .contact-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 14px;
    }

    .contact-list li i {
        color: var(--gold);
        font-size: 0.95rem;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .contact-list a {
        color: rgba(255,255,255,0.65);
        transition: color 0.25s;
    }

    .contact-list a:hover { color: var(--gold-light); }

    /* Newsletter */
    .newsletter { margin-top: 24px; }

    .newsletter p {
        color: rgba(255,255,255,0.75);
        font-size: 0.85rem;
        margin-bottom: 10px;
        font-weight: 500;
    }

    .newsletter-form {
        display: flex;
        gap: 0;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.12);
    }

    .newsletter-form input {
        flex: 1;
        background: rgba(255,255,255,0.05);
        border: none;
        padding: 12px 16px;
        font-size: 0.83rem;
        color: var(--white);
        outline: none;
        /*font-family: 'DM Sans', sans-serif;*/
    }

    .newsletter-form input::placeholder { color: rgba(255,255,255,0.35); }

    .newsletter-form button {
        background: var(--gold);
        border: none;
        color: var(--navy);
        padding: 0 18px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: background 0.25s;
    }

    .newsletter-form button:hover { background: var(--gold-light); }

    /* Footer Bottom */
    .footer-bottom {
        padding: 10px 0px;
        background: #3498db;
    }

    .footer-bottom-inner {
        max-width: 1280px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .footer-bottom p { font-size: 17px; color: #fff; }
    .footer-bottom p strong { color: var(--gold-light); }

    .footer-bottom-links {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.83rem;
    }

    .footer-bottom-links span { opacity: 0.3; }

    .footer-bottom-links a {
        color: rgba(255,255,255,0.55);
        transition: color 0.25s;
    }

    .footer-bottom-links a:hover { color: var(--gold); }
    


    /* Back to Top */
    #back-to-top {
        position: fixed;
        bottom: 32px; right: 32px;
        width: 46px; height: 46px;
        border-radius: 50%;
        background: var(--navy);
        color: var(--white);
        border: none;
        font-size: 1rem;
        cursor: pointer;
        box-shadow: 0 6px 20px #337ab7;
        opacity: 0;
        transform: translateY(20px);
        /* transition: var(--transition); */
        z-index: 900;
    }

    #back-to-top.visible {
        opacity: 1;
        transform: translateY(0);
    }

    #back-to-top:hover { background: var(--white); color:var(--navy) }

    /* Footer Responsive */
    @media (max-width: 1100px) {
        .footer-grid { grid-template-columns: 1fr 1fr; gap: 40px; }
        .footer-brand { grid-column: 1 / -1; }
        .footer-desc { max-width: 100%; }
    }

    @media (max-width: 600px) {
        .footer-grid { grid-template-columns: 1fr; gap: 32px; }
        .footer-top { padding: 60px 5% 40px; }
        .footer-bottom-inner { flex-direction: column; text-align: center; }
        #back-to-top { bottom: 20px; right: 20px; }
    }
      @media (max-width: 1399px) and (min-width: 1200px) {
          .web-who-we-are {padding: 6% 0 !important;}
          .footer-col h4 {    margin-bottom: 10px !important;}
          
      }
</style>


<script type="text/javascript">
	
$('.residential').on('change',function() {
	$('.residential').not(this).prop('checked',false);
	//alert($(this).attr("value"));
	if($(this).attr("value")=='Auto Insurance') {
		$('#insurance_type').val('Personal');
	}
	if($(this).attr("value")=='Home Insurance') {
		$('#insurance_type').val('Personal');
	}
	if($(this).attr("value")=='Auto + Home') {
		$('#insurance_type').val('Personal');
	}
	if($(this).attr("value")=='Boat Insurance') {
		$('#insurance_type').val('Personal');
	}
	if($(this).attr("value")=='Renters Insurance') {
		$('#insurance_type').val('Personal');
	}
	if($(this).attr("value")=='Others') {
		$('#insurance_type').val('Personal');
	}
	if($(this).attr("value")=='Life Insurance') {
		$('#insurance_type').val('Personal');
	}
	if($(this).attr("value")=='Health Insurance') {
		$('#insurance_type').val('Personal');
	}
	if($(this).attr("value")=='Visitor Medical Insurance') {
		$('#insurance_type').val('Personal');
	}
	
	if($(this).attr("value")=='Bond') {
		$('#insurance_type').val('Commercial');
	}
	if($(this).attr("value")=='Business Liability') {
		$('#insurance_type').val('Commercial');
	}
	if($(this).attr("value")=='Workman\'s Company') {
		$('#insurance_type').val('Commercial');
	}
	if($(this).attr("value")=='Professional Liability') {
		$('#insurance_type').val('Commercial');
	}
	if($(this).attr("value")=='Investment Propert') {
		$('#insurance_type').val('Commercial');
	}
	if($(this).attr("value")=='Hotel/Motel Insurance') {
		$('#insurance_type').val('Commercial');
	}
	
	
	var insutype=$('#insurance_type').val();
	if(insutype=='Commercial')
	{
	    $('.commer_type').show();
	    $('.per_type').hide();
	    $(".ent").keyup(function()
        {
            if($('.company_name_ainone').val() =='' || $('.email_ainone').val() =='' || $('.cont_telephone_number_ainone').val() =='') {
                $('.emailnone').css('opacity','0.7');
                    $('.emailnone').css("pointer-events", "none");
            }
            else{
                $('.emailnone').css('opacity','1');
                    $('.emailnone').css("pointer-events", "");
            }
        
            $(".ent2").keyup(function(){
                if($('.addressent2').val() =='' || $('.cityent2').val() =='' || $('.stateent2').val() =='' || $('.zipent2').val() =='' ||  
                        $('.content2').val() =='' || $('.passent2').val() =='' || $('.cpassent2').val() =='' || $('.terment2').val() =='') 
                {
                    //$('.st_next').css("display","none");
                }
                else{
                    $('.st_next').css("display","block");
                }
            });
    
            $(".ent3").keyup(function(){
                if($('.productnameent3').val() =='') 
                {
                    //$('.st_next').css("display","none");
                }
                else{
                    $('.st_next').css("display","block");
                }
            });
    
            $(".ent4").keyup(function(){
                if($('.paytypeent4').val() =='') 
                {
                    //$('.st_next').css("display","none");
                }
                else{
                    $('.st_next').css("display","block");
                }
            });
        }); 
	}
	else
	{
	    $('.commer_type').hide();
	    $('.per_type').show();
	    $(".ent").keyup(function()
    {
        if($('.fname_ainone').val() =='' || $('.lname_ainone').val() =='' || $('.email_ainone').val() =='' || $('.cont_telephone_number_ainone').val() =='') {
            $('.emailnone').css('opacity','0.7');
                $('.emailnone').css("pointer-events", "none");
        }
        else{
            $('.emailnone').css('opacity','1');
                $('.emailnone').css("pointer-events", "");
        }
    
        $(".ent2").keyup(function(){
            if($('.addressent2').val() =='' || $('.cityent2').val() =='' || $('.stateent2').val() =='' || $('.zipent2').val() =='' ||  
                    $('.content2').val() =='' || $('.passent2').val() =='' || $('.cpassent2').val() =='' || $('.terment2').val() =='') 
            {
                //$('.st_next').css("display","none");
            }
            else{
                $('.st_next').css("display","block");
            }
        });

        $(".ent3").keyup(function(){
            if($('.productnameent3').val() =='') 
            {
                //$('.st_next').css("display","none");
            }
            else{
                $('.st_next').css("display","block");
            }
        });

        $(".ent4").keyup(function(){
            if($('.paytypeent4').val() =='') 
            {
                //$('.st_next').css("display","none");
            }
            else{
                $('.st_next').css("display","block");
            }
        });
    });
	}
    
    
    

});

</script>
<script>
   $("#obilgee_zip").mask("99999");
   $("#cont_zip").mask("99999");
   $("#cont_telephone_number1").mask("(999) 999-9999");
   $("#cont_telephone_number2").mask("(999) 999-9999");
   $("#cont_telephone_ext1").mask("99999");
   $("#cont_telephone_ext2").mask("99999");
   
   $("#cont_telephone_number_ai").mask("(999) 999-9999");
</script>
<script>
var dat2 = $('#cont_telephone_ext1').val();
$('#cont_telephone_type1').on('change', function() {
if(this.value=='Office')
{
document.getElementById('cont_telephone_ext1').removeAttribute('readonly');
$('#cont_telephone_ext1').val();
}
else
{
document.getElementById('cont_telephone_ext1').readOnly =true;
  $('#cont_telephone_ext1').val('');
}
})
</script>
<script>
var dat2 = $('#cont_telephone_ext2').val();
$('#cont_telephone_type2').on('change', function() {
if(this.value=='Office')
{
document.getElementById('cont_telephone_ext2').removeAttribute('readonly');
$('#cont_telephone_ext2').val();
}
else
{
document.getElementById('cont_telephone_ext2').readOnly =true;
  $('#cont_telephone_ext2').val('');
}
})
</script>

<script>

$(document).ready(function(){
    

    $(document).on('change','#bond_category', function()
	{
		
		//console.log('htm');
		var id = $(this).val();
		//alert(id);
		$.get('{!!URL::to('/getBondsubcat')!!}?id='+id, function(data)
		{  
			$('#bond_subcategory').empty();
           $.each(data, function(index, subcatobj)
		   {
			   $('#bond_subcategory').append('<option value="'+subcatobj.id+'">'+subcatobj.categoryname+'</option>');
		   })

		});
			
	});
    
	$(document).on('change','.category', function()
	{
		
		//console.log('htm');
		var id = $(this).val();
		//alert(id);
		$.get('{!!URL::to('/getRequest')!!}?id='+id, function(data)
		{  
			$('#obilgee_state').empty();
			$('#type_of_bond').empty();
			$('#obilgee').empty();
			$('#obilgee_address').empty();
			$('#obilgee_city').empty();
			$('#obilgee_zip').empty();
           $.each(data, function(index, subcatobj)
		   {
			   $('#obilgee_state').append('<option value="'+subcatobj.state1+'">'+subcatobj.state1+'</option>');
			   $('#type_of_bond').append('<option value="'+subcatobj.type_of_bond+'">'+subcatobj.type_of_bond+'</option>');
		   	   $('#obilgee').val(subcatobj.obilgee_name);
		   	   $('#obilgee_address').val(subcatobj.address);
		   	   $('#obilgee_city').val(subcatobj.city);
		   	   $('#obilgee_zip').val(subcatobj.zip);
		   })

		});
			
	});
});

</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.5.3/js/bootstrapValidator.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.5.3/js/bootstrapValidator.min.js"></script>-->
<script type="text/javascript">
$.ajaxSetup({
	headers:{'X-CSRF-Token': $('input[name="_token"]').val()}
});

$(document).ready(function() {
 	$('#datePicker').datepicker({
        format: 'mm/dd/yyyy',
        todayHighlight :true,
        startDate: "today",
        autoclose: true
    })

    .on('changeDate', function(e) {
        // Revalidate the date field
        $('#Agentregister').formValidation('revalidateField', 'effective_date');
    });

   	$.validator.addMethod("regex", function(value, element, regexpr) {          
     	return regexpr.test(value);
   	}, "The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character");  
 $.validator.addMethod("email", function(value, element) {
                return this.optional(element) || /^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/i.test(value);
            }, "Email Address is invalid: Please enter a valid email address.");
	var $validator = $("#Customerregister").validate({
	    rules: {  
	   		effective_date: {
		    	required: true,
		  	},
	      	residential: {
	        	required: true,
	      	},
	      	bond_state: {
	      		required: true,
	      	},
	      	type_of_bond: {
		        required: true,
	      	},
	      	fname_ai: {
		        required: true,
	      	},
	      	lname_ai: {
		        required: true,
	      	},
	      	company_name_ai: {
		        required: true,
	      	},
	      	email_ai: {
	        	required: true,
	        },
	      	
	      	cont_telephone_number_ai: {
		        required: true,
	      	},
	      	amount: {
	        	required: true,
	      	},
	       	obilgee: {
	        	required: true,
	       	},
	       	obilgee_city: {
	        	required: true,
	       	},
	       	obilgee_state: {
	        	required: true,  
	       	},
	       	obilgee_zip : {
	        	required: true,  
	       	},
	       	fname: {
	        	required: true,
	       	},
	       	lname: {
	        	required: true,
	       	},
	       	cont_address: {
	        	required: true,
	       	},
	       	cont_city: {
	       	 	required: true,
	       	},
	       	cont_state: {
	       	 	required: true,
	       	},
	       	cont_zip: {
	       	 	required: true,
	       	},
	       	cont_telephone_number1: {
	       	 	required: true,
	       	},
	        term: {
		       	required: true,
		    },
	 		email: {
	        	required: true,
	       	},
			password: {
	        	required: true,
	        	regex: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8}/
	        },
			cpassword: {
				required: true,       
				equalTo: "#password"
			}
	    },
	 	messages: {
			/*c_email: {
	            required: "Please Enter Your Email Address",
	            email: "Please Enter A Valid Email Address",
	            remote: "Email already in use!"            
	        },*/
			bond_state: {
	            required: "Please Select Your state",
	        },
			type_of_bond: {
	            required: "Please Select Your Type of Bond",
	            
	        },
			fname_ai: {
	            required: "This Field is required",
	            
	        },
	        lname_ai: {
	            required: "This Field is required",
	        },
	        company_name_ai: {
	            required: "This Field is required",
	        },
	      	email_ai: {
		        required: "This Field is required",
			},
	      	cont_telephone_number_ai: {
		         required: "This Field is required",
	      	},
			amount: {
	            required: "Please enter Amount",
	            
	        },
			obilgee: {
	            required: "Please enter Your Obilgee Name",
	            
	        },
			obilgee_city: {
	            required: "Please enter City",
	            
	        },
			obilgee_state: {
	            required: "Please Select State",
	            
	        },
			obilgee_zip: {
	            required: "Please enter Zip Code",
	            
	        },

			fname: {
	            required: "Please enter Your First Name ",
	            
	        },
			lname: {
	            required: "Please enter Your Last Name",
	            
	        },
			cont_address: {
	            required: "Please enter Your Address",
	            
	        },
			cont_city: {
	        	required: "Please enter City",
	            
			},
			cont_state: {
	        	required: "Please Select State",
	            
			},
			cont_zip: {
	            required: "Please enter Zip Code",
	            
	        },
			cont_telephone_number1: {
	        	required: "Please enter Your Telephone Number",
			},
			term:  {
	        	required: "Please Select Terms & Condition",
	            
			},
			email: {
	        	required: "Please enter Your email",
	            
			},
// 			passwrord: {
            password: {
	           // required: "Please enter Your Password",
				//minlength: "The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character",
	           // regex: "The password should contain Minimum 8 and Maximum 12 characters at least 1 Uppercase Alphabet, 1 Lowercase Alphabet, 1 Number and 1 Special Character",             
	        },
			//cpasswrord: {
			cpassword: {
	            required: "Please enter Your Confirm Password",
	            cpassword: "Enter Confirm Password Same as Password"
	        },
	    }
	});

	$('#smartwizard').bootstrapWizard({
	    'tabClass': 'nav nav-pills',
	    'onNext': function(tab, navigation, index) {
	      	var $valid = $("#Customerregister").valid();

	      	if (!$valid) {
	        	$validator.focusInvalid();
	        	return false;
	      	}
	    },
	    'onTabClick': function(activeTab, navigation, currentIndex, nextIndex) {
	    	if (nextIndex <= currentIndex) {
	    		return;
	    	}
	    	var $valid = $("#Customerregister").valid();
	    	if (!$valid) {
	    		$validator.focusInvalid();
	    		return false;
	    	}
	    	if (nextIndex > currentIndex+1){
	    		return false;
	    	}
	    }
	});
});
</script>

<script>
   	function FillBilling(f) {
	   	if(f.billingtoo.checked == true) {
	    	f.username.value = f.email.value;   
	   	}
   	}
</script>

<script>
$(document).on("change", ".numeric1", function() {
    var sum = 0;
    $(".numeric1").each(function(){
    	sum += +$(this).val().replace("%", "");
    	var num = parseFloat($(this).val());
    	$(this).val(num.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
    	//$(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));
    	//$(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"%");
    	//$(".numeric2").val(num.toFixed(2));
    });
	if(sum > 100){
		$(".total").val(sum.toFixed(2)+"%");
		$('.btn-primary1').addClass("disabled");
		$('#t1').show();
	}else if(sum < 100){
		$(".total").val(sum.toFixed(2)+"%");
		$('.btn-primary1').addClass("disabled");
		$('#t1').show();
	}else if(sum = 100){
		$(".total").val(sum.toFixed(2)+"%");
		$('.btn-primary1').removeClass("disabled");
		$('#t1').hide();
	}else{
		$(".total").val(sum.toFixed(2)+"%");
		$('.btn-primary1').removeClass("disabled");
	}
});
</script>

<script type="text/javascript">
	$(function () {
        $(".resi-check").click(function () {
            if ($(this).is(":checked")) {
                $(".auto-ins-one").show();
                $(".home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.other-ins-one,.business-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".auto-ins-one").hide();
            }
        });
        $(".home-check").click(function () {
            if ($(this).is(":checked")) {
                $(".home-ins-one").show();
                $(".auto-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.other-ins-one,.business-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".home-ins-one").hide();
            }
        });
        $(".home-auto-check").click(function () {
            if ($(this).is(":checked")) {
                $(".home-auto-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.boat-ins-one,.renters-ins-one,.other-ins-one,.business-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".home-auto-ins-one").hide();
            }
        });
        $(".boat-check").click(function () {
            if ($(this).is(":checked")) {
                $(".boat-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.renters-ins-one,.other-ins-one,.business-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".boat-ins-one").hide();
            }
        });
        $(".renters-check").click(function () {
            if ($(this).is(":checked")) {
                $(".renters-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.other-ins-one,.business-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".renters-ins-one").hide();
            }
        });
        $(".other-check").click(function () {
            if ($(this).is(":checked")) {
                $(".other-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.business-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".other-ins-one").hide();
            }
        });
        $(".life-insu-check").click(function () {
            if ($(this).is(":checked")) {
                $(".life-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.business-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.other-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".life-ins-one").hide();
            }
        });
        $(".medical-check").click(function () {
            if ($(this).is(":checked")) {
                $(".medical-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.business-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.other-ins-one,.life-ins-one,.visitor-medical-one").hide();
            } else {
                $(".medical-ins-one").hide();
            }
        });
        $(".visitor-medical-check").click(function () {
            if ($(this).is(":checked")) {
                $(".visitor-medical-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.business-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.other-ins-one,.life-ins-one,.medical-ins-one").hide();
            } else {
                $(".visitor-medical-one").hide();
            }
        });
        $(".bond-check").click(function () {
            if ($(this).is(":checked")) {
                $(".bond-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.other-ins-one,.business-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".bond-ins-one").hide();
            }
        });
        $(".business-check").click(function () {
            if ($(this).is(":checked")) {
                $(".business-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.other-ins-one,.bond-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".business-ins-one").hide();
            }
        });
        $(".workman-check").click(function () {
            if ($(this).is(":checked")) {
                $(".workman-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.other-ins-one,.bond-ins-one,.business-ins-one,.professional-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".workman-ins-one").hide();
            }
        });
        $(".professional-check").click(function () {
            if ($(this).is(":checked")) {
                $(".professional-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.other-ins-one,.bond-ins-one,.business-ins-one,.workman-ins-one,.investment-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".professional-ins-one").hide();
            }
        });
        $(".investment-check").click(function () {
            if ($(this).is(":checked")) {
                $(".investment-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.other-ins-one,.bond-ins-one,.business-ins-one,.workman-ins-one,.professional-ins-one,.motel-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".investment-ins-one").hide();
            }
        });
        $(".motel-check").click(function () {
            if ($(this).is(":checked")) {
                $(".motel-ins-one").show();
                $(".auto-ins-one,.home-ins-one,.home-auto-ins-one,.boat-ins-one,.renters-ins-one,.other-ins-one,.bond-ins-one,.business-ins-one,.workman-ins-one,.professional-ins-one,.investment-ins-one,.life-ins-one,.medical-ins-one,.visitor-medical-one").hide();
            } else {
                $(".motel-ins-one").hide();
            }
        });
    });
</script>

