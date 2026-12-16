@extends('front-section.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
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
        position: relative;
        margin-top: 0px;
        clear: both;
        width: 100%;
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

    /* ==========================================
       INSURANCE COMPANY SECTION (NEW DESIGN)
       ========================================== */
    .web-insurance-services {
        position: relative;
        background: url('https://domyinsurance.com/images/Insurance_Companybackground.png') no-repeat center center;
        background-size: cover;
        padding: 120px 0 120px 0;
    }

    .web-insurance-services .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .web-insurance-services .title {
        text-align: center;
        margin-bottom: 40px;
    }

    .web-insurance-services .title h2 {
        font-size: 40px;
        font-weight: 700;
        color: #1a2b4c;
        margin-bottom: 14px;
        font-family: inherit;
    }

    .web-insurance-services .title .line {
        width: 100px;
        height: 3px;
        background-color: #278ddb;
        margin: 0 auto;
        border-radius: 2px;
    }

    .web-insurance-services .logo-grid-container {
        width: 100%;
    }

    .web-insurance-services .logo-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        align-items: stretch;
    }

    .web-insurance-services .logo-circle {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 30px 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 160px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .web-insurance-services .logo-circle:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(13, 110, 253, 0.1);
    }

    .web-insurance-services .logo-circle img {
        max-width: 100%;
        max-height: 85px;
        object-fit: contain;
        display: block;
    }

    /* Responsive adjustments for Insurance Section */
    @media (max-width: 1024px) {
        .web-insurance-services .logo-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
    }

    @media (max-width: 576px) {
        .web-insurance-services .logo-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        .web-insurance-services .title h2 {
            font-size: 26px;
        }
    }
    .text-blue {
        color: #278ddb;
        font-weight: 700;
    }
    @media (max-width: 991px) {
        .footer-col.footer-about img {
            margin: auto;
        }
    }
    @media (min-width: 1550px) {
        .web-insurance-services {
                height: 100vh;
        }
    }

    
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<?php 
   $getcompany = DB::Table('insurancecompany')->where('homepagedisplay','1')->get();
?> 

<!-- Insurance Company Section -->
<div class="web-insurance-services">
  <div class="container">
    <div class="title">
      <h2 style="border-bottom: 0;">Insurance <span class="text-blue"> Company</span></h2>
      <div class="line"></div>
    </div>
    <div class="logo-grid-container">
      <div class="logo-grid">
        @foreach($getcompany as $homesservice)
            <div class="logo-circle">
                @php
                    $logo = $homesservice->insuranceCompanylogo;
                    if (!empty($logo)) {
                        if (filter_var($logo, FILTER_VALIDATE_URL)) {
                            $logoUrl = $logo;
                        } else {
                            $logoPath = str_replace('\\', '/', $logo);
                            $logoPath = ltrim($logoPath, '/');
                            $logoPath = preg_replace('#^(public/|storage/|public_main/)#', '', $logoPath);
                            $logoUrl = s3_private_url($logoPath);
                        }
                    } else {
                        $logoUrl = s3_private_url('images/default-logo.png');
                    }
                @endphp
                <img src="{{ $logoUrl }}" alt="{{ $homesservice->company_name ?? 'Insurance Company' }}" />
            </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
<!-- End Insurance Company Section -->

<!-- ======= FOOTER ======= -->
<footer id="site-footer">
    <div class="footer-wave-wrapper">
        <svg class="footer-wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 30 C240 90 480 95 720 60 C960 25 1200 20 1440 45 V100 H0Z" fill="#57b8f2" opacity=".9"></path>
            <path d="M0 50 C240 100 480 105 720 72 C960 40 1200 35 1440 60 V100 H0Z" fill="#1e3a5f"></path>
        </svg>
    </div>

    <div class="footer-top">
        <div class="footer-grid">
            <div class="footer-col footer-about">
                <img src="https://domyinsurance.com/images/Footer_Logo.svg" alt="Do My Insurance" style="max-width: 180px !important;">
                <p>Your trusted partner for reliable insurance solutions. We are committed to providing the protection and peace of mind you deserve.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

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
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <p>&copy; 2026 <strong>DO MY INSURANCE</strong>. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a> | <a href="#">Terms of Use</a> | <a href="#">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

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
@endsection