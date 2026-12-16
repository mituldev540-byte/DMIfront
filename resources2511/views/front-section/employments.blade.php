@extends('front-section.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    .card-header {
    padding: .75rem 1.25rem;
    margin-bottom: 0;
    background-color: rgba(0,0,0,.03);
    border-bottom: 1px solid rgba(0,0,0,.125);
}
.card-header h2{
    margin:0px;
}
.card-header button{
    font-size: 25px;
    display: block;
    width: 100%;
    text-align: left;
}
.card-header button i{
    margin-top:7px;
}
.btn:focus {
    box-shadow: none !important;
}
.btn.active.focus, .btn.active:focus, .btn.focus, .btn:active.focus, .btn:active:focus, .btn:focus{
    outline :none !important;
}
.card-body {
    -ms-flex: 1 1 auto;
    flex: 1 1 auto;
    min-height: 1px;
    padding: 20px 25px;
    text-align:left;
}
.card {
    position: relative;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-direction: column;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border: 1px solid rgba(0,0,0,.125);
    border-radius: .25rem;
}
.accordion{
    margin-top:10px;
    font-size: 16px;
    padding:10px 0px;
}
.accordion label{
    font-weight:bold;
}
.card-header button:hover,.card-header button:active,.card-header button:focus{
    text-decoration:none;
}
  @media (max-width: 1399px) and (min-width: 1200px) {
          .web-who-we-are {padding: 100px 0 50px 0 !important;}
          .footer-col h4 {    margin-bottom: 10px !important;}
          
      }
      .web-who-we-are{
        background: url(https://domyinsurance.com/images/Insurance_Companybackground.png) no-repeat center center;
        background-size: cover;
        padding: 40px 0 40px 0;
        min-height: auto !important;
        height: auto !important;
        overflow: hidden; /* Fixed overlap */
        position: relative; /* Fixed overlap */
      }
      .home-banner {
          min-height: auto !important;
          height: auto !important;
      }

      .line{
        width: 100px !important; 
        height: 3px !important;
        background-color: #278ddb !important;
        margin: 0 auto !important;
        border-radius: 2px !important;
      }
      .title h2{
        font-size: 40px;
        font-weight: 700;
        margin-bottom: 14px;
        color: #278ddb !important;
      }
      .fsc-job-apply-btn {
            background-color: #278ddb !important;
            border: 1px solid #278ddb !important;
      }
</style>
<div>
     <div class="web-who-we-are">
			<div class="home-banner">
				<div class="container">
				    <div class="row">
				        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				        <div class="title">
    						<h2 style="border: none;">Employment</h2>

    						<div class="line"></div>
    						
                            @if(!empty($hirings) && count($hirings) > 0)		
    						@foreach($hirings as $slide)
    						<div class="accordion" id="accordionExample">
                                <div class="card">
                                    <div class="card-header" id="headingOne">
                                        <span class="mb-0">
                                            <button type="button" class="btn btn-link" data-toggle="collapse" data-target="#collapseOne{{$slide->id}}">
                                                {{$slide->position_name}}  ({{$slide->jobtype}}) {{$slide->country}}
                                            <i class="fa fa-plus pull-right"></i> </button>									
                                        </span>
                                    </div>
                                    <div id="collapseOne{{$slide->id}}" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <label>Location : </label>
                                                    {{$slide->city}} &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp; {{$slide->state}} 
                                                </div>
                                                <div class="col-sm-6">
                                                    <label>Posted On : </label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{$slide->postdate}}
                                                </div>
                                            </div>
                                            <hr>
                                            <label>Job Profile :</label> {!!$slide->description!!}
                                            <p> </p>
                                            <hr>
                                            
                                            <form action="/apply-employment" method="get" style="text-align: right;">
                            			        <input type="hidden" value="{{$slide->id}}" name="postid">
                            			        <input type="hidden" value="{{$slide->position_name}}" name="position_name">
                            			        
                            			        <button type="submit" class="fsc-job-apply-btn" >APPLY</button>
                        			        </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            @else
                            <div style="margin-top: 15px; margin-bottom: 15px;">
    						    <div class="fsc-section-head">
    						        <h4 class="bg-custom" style="color: #fff; background: rgba(0,0,0,0.2); padding: 15px; border-radius: 5px; font-size: 18px;"><i class="fa fa-exclamation-circle"></i> No current vacancy available</h4>
    						    </div>
    						</div>
                            @endif
        
                    	</div>
                    </div>
                    </div>
					
				</div>
			</div>
		</div>
</div>
       
<!-- ======= FOOTER ======= -->
<footer id="site-footer">
    
    <!-- SVG Footer Wave Container
    <div class="footer-wave-wrapper">
        <svg class="footer-wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 30 C240 90 480 95 720 60 C960 25 1200 20 1440 45 V100 H0Z" fill="#57b8f2" opacity=".9"></path>
            <path d="M0 50 C240 100 480 105 720 72 C960 40 1200 35 1440 60 V100 H0Z" fill="#1e3a5f"></path>
        </svg>
    </div> -->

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
        margin-top: 50px; /* Fixed overlap */
        clear: both; /* Fixed overlap */
        position: relative; /* Fixed overlap */
        z-index: 10;
    }
    
    .footer-wave-wrapper {
        position: relative;
        top: 0;
        margin-top: -55px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }
    
    .footer-wave {
        display: block;
        width: calc(100% + 1.3px);
        height: 85px;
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
    .form-control, input.thecode{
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