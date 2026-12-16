@extends('front-section.app')
@section('main-content')
@php
use Illuminate\Support\Facades\URL;
@endphp

<style>

/* ===========================
        FOOTER STYLES
    =========================== */
    :root {
        --primary-blue: #0d6efd;
        --transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #site-footer {
        background: #1e3a5f;
        color: #fff;
        font-size: 0.88rem;
        padding-left: 0px;
        margin-left: 0px;
        position: relative;
        margin-top: 0px;
    }
    
    .footer-wave-wrapper {
        position: absolute;
        top: -98px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }
    
    .footer-wave {
        display: block;
        width: calc(100% + 1.3px);
        height: 100px;
    }

    .footer-top {
        padding: 15px 5% 30px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
    }
    
    .footer-grid { 
        display: grid; 
        grid-template-columns: 300px 1fr; 
        gap: 60px; 
        max-width: 1400px; 
        margin: 0 auto; 
    }
    
    .footer-about p {
        color: rgba(255,255,255,0.7);
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 20px;
        margin-top: 15px;
    }
    
    .social-icons a {
        width: 32px;
        height: 32px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        margin-right: 8px;
        transition: 0.3s;
    }
    
    .social-icons a:hover {
        background: var(--primary-blue);
        border-color: var(--primary-blue);
    }

    .quick-links-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .quick-links ul { padding: 0; margin: 0; list-style: none; }
    
    .footer-col h4 {
        font-size: 16px; color: #fff; font-weight: bold; margin-bottom: 20px;
        padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.1); text-align: left;
    }
    .footer-col ul li { margin-bottom: 12px; }
    .footer-col ul li a { color: rgba(255,255,255,0.8); display: flex; align-items: center; gap: 8px; transition: var(--transition); font-size: 13px; text-decoration: none;}
    .footer-col ul li a i { font-size: 0.7rem; color: #fff; }
    .footer-col ul li a:hover { color: #fff; padding-left: 4px; }

    /* Footer Bottom */
    .footer-bottom { padding: 20px 0px; background: #1e3a5f; }
    .footer-bottom-inner { max-width: 1415px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; padding: 0px 20px; }
    .footer-bottom p { font-size: 13px; color: rgba(255,255,255,0.6); margin:0;}
    .footer-bottom-links a { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 13px; margin: 0 5px; transition: 0.3s;}
    .footer-bottom-links a:hover { color: #fff; }

    .footer-col.footer-about {
         border-right: 2px solid #ffffff12 !important;
         padding-right: 32px !important;
    }

    .footer-col.quick-links {
        margin-top: auto;
        margin-bottom: auto;
        margin-left: auto;
        margin-right: auto;
    }

    @media (max-width: 1100px) { 
        .footer-grid { grid-template-columns: 1fr; gap: 40px; text-align: center; } 
        .footer-col h4 { text-align: center; }
        .footer-col ul li a { justify-content: center; }
        .social-icons { justify-content: center; display: flex; }
        .footer-col.footer-about { border-right: none !important; padding-right: 0 !important; }
    }
    @media (max-width: 768px) {
        .quick-links-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .quick-links-grid { grid-template-columns: 1fr; }
        .footer-top { padding: 40px 5%; }
        .footer-bottom-inner { flex-direction: column; text-align: center; justify-content: center;}
    }

    .contact-login-banner {
        display: table;
        content: "";
        clear: both;
        width: 100%;
        background: url(https://domyinsurance.com/images/Insurance_Companybackground.png) no-repeat center center;
        background-size: cover;
    }
    .contact-section {
        padding: 50px 0;
        float: left;
        width: 100%;
        border-bottom: none;
        padding: 50px 0 100px !important;
    }
    .form-control, input.thecode {
        border-radius: 10px;
    }
    input.thecode{
        border: 1px solid #ccc;
            padding: 0px 10px;
    }
    @media (max-width: 991px) {
        .footer-col.footer-about img {
            margin: auto;
        }
    }


</style>

		<div class="web-inner-banner bg_services">
			<div class="inner-banner">
				<div class="container">
					<h1>Contact Us</h1>
				</div>
			</div>
		</div>


		<div class="contact-login-banner">
            <section class="contact-section">
            	<div class="col-md-6">
            	       @if ( session()->has('success') )
                        <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                        @endif
                        @if ( session()->has('error') )
                        <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                        @endif 
	                <div class="contact-box">
	                    <form class="contact-form" method="post" action="{{url('/contactinquiry')}}" id="contact-form" novalidate="novalidate">
	                         {{csrf_field()}}
	                        
	                        <div class="form-group">
	                            <label class="control-label">{{ __('Name') }}</label>
	                            <input class="form-control" type="text" name="fullname" id="name" placeholder="Name" autofocus="" required>
	                        </div>

	                        <div class="form-group">
	                            <label class="control-label">{{ __('E-Mail') }}</label>
	                            <input class="form-control" type="email" name="email" id="email" placeholder="Email" autofocus="" required>
	                        </div>
	                        
	                        <div class="form-group">
	                            <label class="control-label">{{ __('Subject') }}</label>
	                            <input class="form-control" type="text" name="subject" id="subject" placeholder="Subject" required>
	                            <div style="font-size:14px; color:#cc0000; margin-top:10px"></div>
	                        </div>

	                        <div class="form-group">
                                <label class="control-label">{{ __('Address') }} </label>
                                <textarea class="form-control" name="address" rows="2" placeholder="Message" id="address" required></textarea>
                            </div>
                            
                            <div class="form-group">
	                            <label class="control-label">{{ __('Telephone #') }} </label>
	                            {{-- <input class="form-control" type="text" name="phone_no" rows="2" id="phone_no" placeholder="Telephone" required> --}}
	                          <input type="tel" class="form-control" id="phone_no" name="phone_no" placeholder="(123) 456-7890" required>
                                <div style="font-size:14px; color:#cc0000; margin-top:10px"></div>
	                        </div>
                                <div class="form-group">
                                    <div class="row" style="margin-bottom: 10px;">
                                        <div class="col-md-2"> 
                                            <label class="fsc-form-label">Code:</label>
                                        </div>
                                        <div class="col-md-5 col-xs-6 col-sm-3">
                                            <input class=" thecode" type="text" >
                                            <input type="hidden" id="getthecode" name="gethecode">
                                        </div>
                                        <div class="col-md-4 col-xs-5 col-sm-3">
                                         <button type="button" class="btn btn-success form-control getcode" style="font-size:14px; font-family:auto; font-weight:bold; color:#fff; height:30px; line-height:14px; background:#ccc;"> Get The Code </button>
                                     </div>
                                     
                                 </div>
                                 <b><span class="verifycode" style="color: red ;padding:15%; display: none; " > Please chek your email.</span></b>
                                 <meta name="csrf-token" content="{{ csrf_token() }}">
                                </div>
                             <div class="form-group"><div class="g-recaptcha" data-sitekey="6Le-wvkSAAAAAPBMRTvw0Q4Muexq9bi0DJwx_mJ-"></div></div><br>

	                        <div class="form-group">
	                            <button type="submit" style="background: #278ddb !important;" name="submit" class="btn btn-primary btn-block contact-btn">{{ __('Submit') }}<i class="fa fa-sign-in fa-lg" style="margin-left:10px;"></i></button>
	                        </div> 
	                    </form>
	                </div>
            	</div>

            	<div class="col-md-6">
            		<iframe scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=en&amp;geocode=&amp;q=4546+Jimmy+Carter+Blvd.+Norcross,+GA+30093+&amp;aq=&amp;sll=33.881817,-84.186945&amp;sspn=0.020237,0.027595&amp;ie=UTF8&amp;hq=&amp;hnear=4546+Jimmy+Carter+Blvd,+Norcross,+Georgia+30093&amp;t=m&amp;ll=33.883599,-84.191065&amp;spn=0.017457,0.019913&amp;z=14&amp;iwloc=A&amp;output=embed" frameborder="0" width="100%" height="400">
                </iframe>
            	</div>
            </section>
        </div>  




        <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCB0jTpR9kuRRdOc2iU45FwDc3D6S86jFU&callback=initMap"></script>
  <script src='https://www.google.com/recaptcha/api.js'></script>
		{{-- <script type="text/javascript">
            $(document).on('click', '.getcode', function (e) {

    e.preventDefault();

    var email = $('#email').val();


    if (!email) {
        alert('Please enter email');
        return;
    }

    $.ajax({
        url: "{{ url('Contactcode') }}",
        type: "GET",
        data: {
            email: email
        },

        success: function (data) {

            alert('AJAX success');

            console.log('Contactcode response:', data);

            if (typeof data === 'string') {
                try {
                    data = JSON.parse(data);
                } catch (e) {
                    console.log('Response is not JSON:', data);
                }
            }

            if (data && data.code) {

                $('#getthecode').val(data.code);
                $('.verifycode').show();

                alert('Code received');

            } else {

                alert('Code not received');
            }
        },

        error: function (xhr, status, error) {

            alert('AJAX ERROR: ' + xhr.status);

            console.log('Status:', status);
            console.log('Error:', error);
            console.log('Response:', xhr.responseText);
        }
    });

}); --}}

<script type="text/javascript">
$(document).on('click', '.getcode', function (e) {
    e.preventDefault();

    var email = $('#email').val().trim();

    if (!email) {
        alert('Please enter email');
        return;
    }

    $.ajax({
        url: "{{ url('Contactcode') }}",
        type: "POST",
        headers: {
            'Accept': 'application/json'
        },
        data: {
            email: email,
            _token: "{{ csrf_token() }}"
        },
        dataType: "json",

        success: function (data) {
            if (data.success) {
                $('.verifycode').show();
                alert(data.message || 'Verification code sent. Please check your email.');
            } else {
                alert(data.message || 'Unable to send verification code.');
            }
        },

        error: function (xhr) {
            console.error('OTP request failed:', xhr.status, xhr.responseText);

            var message = 'Unable to send verification code. Please try again.';

            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            } else if (xhr.responseText) {
                try {
                    var response = JSON.parse(xhr.responseText);

                    if (response.message) {
                        message = response.message;
                    }
                } catch (e) {
                    // Use default message if response is not JSON
                }
            }

            alert(message);
        }
    });
});

$(document).ready(function () {
  $('#contact-form').validate({ // initialize the plugin
    rules: {
        fullname: "required",
        email: {
          required: true,
          email: true
      },
      subject: "required",
      address: "required",
  },
  messages:
  {
    fullname: "Please enter name",
    email: {
      required: 'Please enter email',
      email: 'Please enter valid email'
  },
  subject: "Please enter subject",
  address: "Please enter something",
}
});



});
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- jQuery Mask Plugin -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script>
  $(document).ready(function() {
    $('#phone_no').mask('(000) 000-0000');
  });
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


		<!-- ======= FOOTER ======= -->
<footer id="site-footer">
    
    <!-- SVG Footer Wave Container -->
    <div class="footer-wave-wrapper">
        <svg class="footer-wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 30 C240 90 480 95 720 60 C960 25 1200 20 1440 45 V100 H0Z" fill="#57b8f2" opacity=".9"></path>
            <path d="M0 50 C240 100 480 105 720 72 C960 40 1200 35 1440 60 V100 H0Z" fill="#1e3a5f"></path>
        </svg>
    </div>

    <div class="footer-top">
        <div class="footer-grid">
            
            <!-- Company Intro & Logo -->
            <div class="footer-col footer-about">
                <img src="https://domyinsurance.com/images/Footer_Logo.svg" alt="Do My Insurance" style="max-width: 160px;">
                <p>Your trusted partner for reliable insurance solutions. We are committed to providing the protection and peace of mind you deserve.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col quick-links">
               <div class="quick-links-grid">
                <ul>
                    <h4>Quick Links</h4>
                    <li><a href="{{url('/')}}"><i class="fas fa-angle-right"></i>Home</a></li>
                    <li><a href="{{url('/contact')}}"><i class="fas fa-angle-right"></i>Contact Us</a></li>
                    <li><a href="{{url('/complaints')}}"><i class="fas fa-angle-right"></i>Complaint</a></li>
                </ul>
                <ul>
                    <h4>Members</h4>
                    <li><a href="{{route('customers.login') }}"><i class="fas fa-angle-right"></i>Member Login</a></li>
                    <li><a href="{{route('customers.memberinquiry') }}"><i class="fas fa-angle-right"></i>Member Inquiry</a></li>
                    <li><a href="{{ url('/customers/customerregister') }}"><i class="fas fa-angle-right"></i>Member Registration</a></li>
                </ul>
                <ul>
                    <h4>Agent / Agency</h4>
                    <li><a href="{{route('broker-agent.login') }}"><i class="fas fa-angle-right"></i>Agent / Agency Login</a></li>
                    <li><a href="{{route('broker-agent.inquiry') }}"><i class="fas fa-angle-right"></i>Agent / Agency Inquiry</a></li>
                    <li><a href="{{ url('broker-agent/registration') }}"><i class="fas fa-angle-right"></i>Agent / Agency Registration</a></li>
                </ul>
                <ul>
                    <h4>More Info</h4>
                    <li><a href="{{ url('/employee/login') }}"><i class="fas fa-angle-right"></i>Employee</a></li>
                    <li><a href="{{ url('/employment') }}"><i class="fas fa-angle-right"></i>Employment</a></li>
                    <li><a href="" data-toggle="modal" data-target="#product_modal"><i class="fas fa-angle-right"></i>Industries</a></li>
                </ul>
            </div>
            
            <!-- Modal -->
            <div class="modal fade" id="product_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
               <div class="modal-dialog" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Industries List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                     <div class="modal-body" style="height:430px; font-size: 14px;">
                         <ul id="ul" style="margin-left: 10px;">
                             <?php 
                             $industries_list=DB::table('industries_master')->orderBy('name', 'ASC')->get();
                             ?>
                             @foreach($industries_list as $cate)
                             <li class="col-sm-6" style="padding-right: 0px;">{{ucwords($cate->name)}}</li>
                             @endforeach
                         </ul>
                     </div>
                  </div>
               </div>
            </div>
            
        </div>
    </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <p>&copy; 2026 <strong>DO MY INSURANCE</strong>. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a> | <a href="#">Terms of Use</a> | <a href="#">Sitemap</a>
            </div>
        </div>
    </div>
</footer>




@endsection()