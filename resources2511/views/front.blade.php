@extends('front-section.app')
@section('main-content')
    @php
use Illuminate\Support\Facades\DB;
@endphp

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     <!--Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <!--AOS Animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
     <!--Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

   <style>
        /* ===========================
           CSS VARIABLES & RESET
        =========================== */
        :root {
            --navy:       #2a5684;
            --navy-mid:   #337ab7;
            --gold:       #fff;
            --gold-light: #fff; 
            --cream:      #F8F4EE;
            --white:      #FFFFFF;
            --slate:      #5C6B82;
            --text:       #fff;
            --border:     #2a5684;
            --shadow:     0 20px 60px rgba(22, 86, 180, 0.274);
            --radius:     12px;
            --transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            
            /* Added Variables for New Theme */
            /* --primary-blue: #0d6efd; */
            --primary-blue: #278ddb;
            --dark-blue: #0a2558;
            --card-border: #e4e9f0;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; font-size: 16px; }
        body { color: var(--text); background: var(--cream); overflow-x: hidden; }

        h1, h2, h3, h4, h5, label, div, span { font-family: 'Playfair Display', serif; line-height: 1.2; }
        a { text-decoration: none; color: inherit; }
        img { max-width: 90%; display: block; }
        ul { list-style: none; }

    /* ===========================
       FOOTER STYLES
    =========================== */
    #site-footer {
        background: #1e3a5f; /* SVG base color na match mate update karyu */
        color: #fff;
        font-size: 0.88rem;
        padding-left: 0px;
        margin-left: 0px;
        position: relative;
        margin-top: 100px;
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
    .footer-col ul li a { color: rgba(255,255,255,0.8); display: flex; align-items: center; gap: 8px; transition: var(--transition); font-size: 13px; }
    .footer-col ul li a i { font-size: 0.7rem; color: #fff; }
    .footer-col ul li a:hover { color: #fff; padding-left: 4px; }

    /* Footer Bottom */
    .footer-bottom { padding: 20px 0px; background: #1e3a5f; }
    .footer-bottom-inner { max-width: 1415px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; padding: 0px 20px; }
    .footer-bottom p { font-size: 13px; color: rgba(255,255,255,0.6); margin:0;}
    .footer-bottom-links a { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 13px; margin: 0 5px; transition: 0.3s;}
    .footer-bottom-links a:hover { color: #fff; }

    /* Back to Top */
    #back-to-top {
        position: fixed; bottom: 32px; right: 32px; width: 46px; height: 46px; border-radius: 50%;
        background: var(--navy); color: var(--white); border: none; font-size: 1rem; cursor: pointer;
        box-shadow: 0 6px 20px #337ab7; opacity: 0; transform: translateY(20px); z-index: 900;
    }

    @media (max-width: 1100px) { 
        .footer-grid { grid-template-columns: 1fr; gap: 40px; text-align: center; } 
        .footer-col h4 { text-align: center; }
        .footer-col ul li a { justify-content: center; }
        .social-icons { justify-content: center; display: flex; }
    }
    @media (max-width: 768px) {
        .quick-links-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .quick-links-grid { grid-template-columns: 1fr; }
        .footer-top { padding: 40px 5%; }
        .footer-bottom-inner { flex-direction: column; text-align: center; justify-content: center;}
    }
     
    html, body {  overflow-x: hidden; overflow-y: auto; font-family: 'Playfair Display', serif; scroll-behavior: smooth; background: url(https://domyinsurance.com/images/Insurance_Companybackground.png) no-repeat center center;background-size: cover; }
    .panel { height: auto; width: 100%; background: #ffffff; box-sizing: border-box;    border: none;box-shadow: none;}
    img { max-width: 100% !important; }

    /* ===========================
       SHARED / UTILITIES
    =========================== */
    .section-header { text-align: center; max-width: 1400px; margin: 40px auto 30px; }
    
    /* Updated Tag Design */
    .section-tag {
        display: inline-block;
        background: #d7e6fbd9;
        color: var(--primary-blue);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        padding: 6px 18px;
        border-radius: 50px;
    }
    
    .section-header h2 { font-size: clamp(1.75rem, 3.5vw, 2.5rem); color: var(--dark-blue); margin-bottom: 15px; }
    .section-header p { color: #666; font-size: 1rem; line-height: 1.6; }

    .btn-primary {
        display: inline-flex; align-items: center; gap: 10px; color: #fff; background-color: var(--primary-blue);
        font-weight: 600; padding: 12px 28px; border-radius: 50px; transition: var(--transition);
        border: none; cursor: pointer;
    }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(13, 110, 253, 0.4); }

    /* ===========================
       HERO
    =========================== */
   #hero { 
    position: relative; 
    height: 80vh; 
    min-height: 600px; 
    background-color: #0b1329 !important; /* Fallback dark background */
}

.hero-swiper { 
    width: 100%; 
    height: 100%; 
}

.hero-slide { 
    background-size: cover; 
    background-position: center; 
    display: flex; 
    align-items: center; 
    padding: 0 8%; 
    position: relative;
        justify-content: center;
}

/* Rich dark overlay gradient so text is readable over background images */
.hero-overlay { 
    position: absolute; 
    inset: 0; 
    background: linear-gradient(105deg, rgba(11, 19, 41, 0.95) 0%, rgba(11, 19, 41, 0.80) 0%, rgba(11, 19, 41, 0.60) 0%);
}

.hero-content { 
    position: relative; 
    z-index: 2; 
    max-width: 700px; 
    animation: heroFadeIn 1s ease forwards; 
        text-align: center;
}

@keyframes heroFadeIn { 
    from { opacity: 0; transform: translateY(30px); } 
    to { opacity: 1; transform: translateY(0); } 
}

.hero-badge {
    display: inline-flex; 
    align-items: center; 
    gap: 8px; 
    background: rgba(59, 130, 246, 0.15); /* Soft glowing blue badge */
    color: white; /* Bright light blue text */
    font-size: 0.85rem; 
    font-weight: 700; 
    padding: 6px 14px; 
    border-radius: 50px; 
    margin-bottom: 20px;
    border: 1px solid rgba(96, 165, 250, 0.3);
}

.hero-content h1 { 
    font-size: clamp(2.4rem, 5vw, 3.5rem); 
    color: #ffffff; /* Pure white heading */
    line-height: 1.15; 
    margin-bottom: 20px; 
    font-weight: 900; 
}

.hero-content h1 .head-text {
    color: var(--primary-blue); /* Highlighted text color for dark mode */
}

.hero-content p { 
    color: #cbd5e1; /* Light gray for smooth readability */
    font-size: clamp(1rem, 1.5vw, 1.1rem); 
    line-height: 1.6; 
    margin-bottom: 30px; 
        text-align: center; 
}

.hero-actions { 
    display: flex; 
    gap: 16px; 
    flex-wrap: wrap; 
        justify-content: center;
}

/* Swiper Navigation Arrows for Dark Theme */
.hero-next, .hero-prev { 
    width: 40px; 
    height: 40px; 
    border-radius: 50%; 
    background: rgba(255, 255, 255, 0.1); 
    color: #ffffff; 
    backdrop-filter: blur(4px);
    /* box-shadow: 0 4px 10px rgba(0,0,0,0.3);  */
    transition: var(--transition); 
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.hero-next:hover, .hero-prev:hover { 
    background: var(--primary-blue); 
    color: #fff; 
    border-color: transparent;
}

.hero-next::after, .hero-prev::after { 
    font-size: 14px; 
    font-weight: bold; 
}

    /* Trust Badges Bar */
    .trust-bar-wrapper {
        position: absolute; bottom: -40px; left: 0; right: 0; z-index: 10;
        display: flex; justify-content: center; padding: 0 20px;
    }
    .trust-bar {
        background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        display: flex; justify-content: space-between; align-items: center;
        max-width: 1200px; width: 100%; padding: 20px 40px; flex-wrap: wrap; gap: 20px;
    }
    .trust-item { display: flex; align-items: center; gap: 15px; }
    .trust-item i { font-size: 24px; color: var(--primary-blue); }
    .trust-item-text h4 { font-family: 'Playfair Display', serif; font-size: 14px; font-weight: bold; color: var(--dark-blue); margin: 0 0 4px; }
    .trust-item-text p { font-size: 12px; color: #666; margin: 0; }
/* ===========================
           SERVICES (1st IMAGE EXACT MATCH)
        =========================== */
        #services { padding: 80px 5% 50px; background: none; }
        .services-grid { max-width: 1350px; margin: 0 auto; display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; }

        .service-card {
            background: #fff; 
            border-radius: 10px; 
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04); 
            border: 1px solid #e4e9f0;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex; 
            flex-direction: column; 
            cursor: pointer;
        }
        .service-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.08); 
            border-color: #cce0ff; 
        }
        .svc-img { width: 100%; height: 140px; object-fit: cover; }
        .svc-content { padding: 18px 15px; flex: 1; display: flex; flex-direction: column; text-align: left; }
        
        /* Icon and Title - 1st Image Style */
        .svc-icon-title { 
            display: flex; 
            align-items: center; 
            gap: 10px; /* જગ્યા થોડી ઓછી કરી છે જેથી ટાઇટલ બરાબર ફિટ થાય */
            margin-bottom: 12px; 
        }
        
        .svc-icon-title i { 
            background: #f0f6ff; 
            font-size: 14px;
            color: var(--primary-blue);
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e4e9f0;
            border-radius: 50%;
            flex-shrink: 0; 
        }
        
        .svc-icon-title h3 { 
            font-family: 'Playfair Display', serif; /* 1st Image ના ફોન્ટ */
            font-size: 14px; 
            font-weight: 700; 
            color: var(--dark-blue); 
            margin: 0; 
            line-height: 1.3;
        }
        
        .svc-content p { 
            font-family: 'Playfair Display', serif; /* 1st Image ના ફોન્ટ */
            font-size: 12px; 
            color: #666; 
            line-height: 1.5; 
            margin-bottom: 20px; 
            flex: 1; 
        }
        
        /* Button - 1st Image Style */
        .svc-link {
            font-family: 'Playfair Display', serif; /* 1st Image ના ફોન્ટ */
            font-size: 13px;
            color: var(--primary-blue);
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            width: 100%;
            border: 1px solid #e4e9f0;
            margin-top: auto;
            transition: all 0.3s ease;
            border-radius: 50px;
            padding: 9px;
            background: #fff;
        }
        
        .svc-link i {
            font-size: 11px !important;
            transition: transform 0.3s ease;
        }

        .svc-link:hover { 
            background: #f8fbff;
            border-color: #cce0ff;
        }
        
        .svc-link:hover i {
            transform: translateX(4px); 
        }
    /* ===========================
       ONLINE SERVICES (FEATURES)
    =========================== */
    #features { padding: 50px 5% 80px; background: none; }
    .section-space{ display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; max-width: 1300px; margin: 30px auto; }
    
    .howtowork {
        background: #fff; border-radius: 12px; padding: 30px 25px;
        text-align: left; border: 1px solid var(--card-border);
        box-shadow: 0 4px 15px rgba(0,0,0,0.06); transition: transform 0.3s ease;
    }
    .howtowork:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
    
    /* Updated circular icon matching Image 5 */
    .howtowork_icon {
        width: 55px; height: 55px; display: flex; align-items: center; justify-content: center;
        margin-bottom: 20px; font-size: 22px; color: var(--primary-blue); 
        background: #fff; border: 2px solid var(--primary-blue); border-radius: 50%;
    }
    
    .howtowork h3 { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: bold; color: var(--dark-blue); margin-bottom: 12px; }
    .howtowork p { font-size: 13px; color: #666; line-height: 1.6;     padding-bottom: 20px; border-bottom: 2px solid #e9f2ff; }
    .howtowork a { display: inline-flex; align-items: center;     gap: 15px;font-size: 16px; font-weight: bold; color: var(--primary-blue); text-decoration: none; }

    /* ===========================
       RESPONSIVE
    =========================== */
    @media (max-width: 1200px) {
        .services-grid { grid-template-columns: repeat(3, 1fr); }
        .section-space { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 900px) {
        .services-grid { grid-template-columns: repeat(2, 1fr); }
        .trust-bar { justify-content: center; }
        .trust-item { width: 45%; }
    }
    @media (max-width: 600px) {
        .services-grid { grid-template-columns: 1fr; }
        .section-space { grid-template-columns: 1fr; }
        .trust-item { width: 100%; justify-content: center; text-align: center; flex-direction: column; gap: 5px; }
        .trust-bar-wrapper { position: static; padding: 20px 5%; margin-top: -30px; }
        /* #hero { height: auto; min-height: 500px; padding-bottom: 40px; } */
        #services {
            padding: 440px 5% 50px;
        }
    }
    .footer-col.footer-about {
         border-right: 2px solid #ffffff12 !important;
        padding-right: 32px !important;
    }

    .howtowork i.fas.fa-arrow-right {
    font-size: 13px !important;
    border: 1.5px solid #0d6efd17;
    border-radius: 50%;
    padding: 10px 10px;
    background: #e9f2ff80;
    }
        .section-tag-container {
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .section-tag-container::before,
        .section-tag-container::after {
            content: "";
            height: 1.5px;
            width: 80px; 
            background: var(--primary-blue);
            opacity: 0.35;
        }
        
        .section-tag-container::before {
            margin-right: 15px;
            background: linear-gradient(to right, transparent, var(--primary-blue));
        }
        
        .section-tag-container::after {
            margin-left: 15px;
            background: linear-gradient(to left, transparent, var(--primary-blue));
        }
        .text-blue {
            color: var(--primary-blue);
            font-weight: 700;
        }
        .section-header h2 {
            font-weight: 700;
        }
        .head-text{
             color: var(--primary-blue);
                 font-weight: 900;

        }
        .footer-col.quick-links {
            margin-top: auto;
            margin-bottom: auto;
            margin-left: auto;
            margin-right: auto;
        }
        .trust-bar i{
                font-weight: 900;
            padding: 8px;
            border: 1px solid #869db721;
            border-radius: 50%;
            background: #f0f7ff;
        }


        @media (max-width: 991px) {
            .footer-col.footer-about img {
                margin: auto;
            }
        }
    </style>

<!-- ========================================================-->
<!--     SECTION 1: HERO SLIDER-->
<!--======================================================== -->
<section id="hero" style="background:none !important;">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">

            <!-- Slide 1 — General / Intro -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_1.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-star"></i> All type of insurance</div>
                    <h1>Protect What <span class="head-text">Matters Most</span></h1>
                    <p>Comprehensive home, auto, life & health insurance plans crafted around your lifestyle and budget.</p>
                    <div class="hero-actions">
                        <a href="{{url('/quotation')}}" class="btn-primary">Get Free Quote <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 — Auto Insurance  -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_1.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-car"></i> Auto Insurance</div>
                    <h1>Drive Safe, <span class="head-text">Stay Covered  </span></h1>
                    <p> Get reliable auto insurance coverage designed to protect you on every journey.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Insure My Car <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 — Boat Insurance -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_3.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-ship"></i> Boat Insurance </div>
                    <h1>Sail With Peace <span class="head-text">of Mind </span></h1>
                    <p>Comprehensive boat and watercraft insurance that covers you on every voyage — from lake days to open sea adventures.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Insure My Boat <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 4 — Business Bond -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_4.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-handshake"></i> Bond </div>
                    <h1>Build Trust With <span class="head-text">Every Contract </span></h1>
                    <p>Surety bonds and business bonding solutions that give your clients confidence and keep your business moving forward.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Get Bonded Today <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 5 — General Liability -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_5.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-shield-alt"></i> Business General Liability Insurance</div>
                    <h1>Shield Your Business <span class="head-text"> From the Unexpected  </span></h1>
                    <p>General liability insurance that protects your business against claims of bodily injury, property damage, and legal costs.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Protect My Business <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 6 — Home Insurance -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_6.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-home"></i> Home Insurance </div>
                    <h1>Your Home Deserves <span class="head-text">Complete Protection </span></h1>
                    <p>Tailored homeowners insurance that covers your property, belongings, and liability — so you can truly feel at home.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Protect My Home <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 7 — Hotel / Motel Insurance -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_7.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-concierge-bell"></i> Hotel & Motel Insurance</div>
                    <h1>Protect Your Hospitality <span class="head-text">Business</span></h1>
                    <p>Specialized insurance for hotels, motels, and bed & breakfasts — covering property, liability, and guest-related risks.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Get a Quote <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 8 — Investment Property -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_8.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-building"></i> Investment Property </div>
                    <h1>Safeguard Your Real <span class="head-text">Estate Investments </span></h1>
                    <p>Landlord and investment property insurance that protects your rental income, structures, and liability exposure.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Insure My Property <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 9 — Professional Liability -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_9.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-briefcase"></i> Professional Liability Insurance</div>
                    <h1>Defend Your Professional <span class="head-text"> Reputation  </span></h1>
                    <p>Errors & omissions coverage that protects consultants, advisors, and professionals against claims of negligence or mistakes.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Get Protected <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 10 — Renters Insurance -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_10.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-key"></i> Renters Insurance</div>
                    <h1>Renters Deserve <span class="head-text">Great Coverage Too </span></h1>
                    <p>Affordable renters insurance that protects your personal belongings, covers liability, and keeps you covered wherever you live.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Protect My Stuff <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Slide 11 — Worker's Compensation -->
            <div class="swiper-slide hero-slide" style="background-image: url('{{ s3_public_url('images/slider_images/slider_11.webp') }}');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <div class="hero-badge"><i class="fas fa-hard-hat"></i> Workmen's Compensation</div>
                    <h1>Take Care Of <span class="head-text">Your Workforce </span></h1>
                    <p>Worker's compensation insurance that covers medical expenses, lost wages, and liability when employees are injured on the job.</p>
                    <div class="hero-actions">
                        <a href="{{ url('/quotation') }}" class="btn-primary">Cover My Team <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

        </div>
        <div class="swiper-button-next hero-next"></div>
        <div class="swiper-button-prev hero-prev"></div>
    </div>

    <!-- TRUST BAR -->
    <div class="trust-bar-wrapper">
        <div class="trust-bar">
            <div class="trust-item">
                <i class="fas fa-shield-check" style="font-family: 'Font Awesome 6 Free'; font-weight: 900;">&#xf3ed;</i>
                <div class="trust-item-text">
                    <h4>Reliable Protection</h4>
                    <p>Backed by trusted insurers</p>
                </div>
            </div>
            <div class="trust-item">
                <i class="fas fa-users"></i>
                <div class="trust-item-text">
                    <h4>Support for Your Business</h4>
                    <p>Solutions for every stage</p>
                </div>
            </div>
            <div class="trust-item">
                <i class="fas fa-file-contract"></i>
                <div class="trust-item-text">
                    <h4>Simple & Easy Process</h4>
                    <p>Get started with confidence</p>
                </div>
            </div>
            <div class="trust-item">
                <i class="fas fa-headset"></i>
                <div class="trust-item-text">
                    <h4>Ongoing Support</h4>
                    <p>We're here when you need us</p>
                </div>
            </div>
        </div>
    </div>
</section>

 <section class="panel" id="services">
   <div class="section-header">
        <div class="section-tag-container">
            <span class="section-tag">WHAT WE OFFER</span>
        </div>
        <h2>Coverage for <span class="text-blue"> Every Stage of Life </span></h2>
        <p>Flexible insurance solutions designed to protect what matters most — your assets, your business, and your peace of mind.</p>
    </div>
     <div class="services-grid">
 
    <!-- 1. Auto Insurance -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_1.webp') }}" alt="Auto Insurance" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-car"></i>
                <h3>Auto Insurance</h3>
            </div>
            <p>Reliable coverage to keep you and your vehicle on the road with confidence.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
 
    <!-- 2. Boat Insurance -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_2.webp') }}" alt="Boat Insurance" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-ship"></i>
                <h3>Boat Insurance</h3>
            </div>
            <p>Protection for your boat and your time on the water, so you can enjoy the journey.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
 
    <!-- 3. Business Bond -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_3.webp') }}" alt="Business Bond" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-file-signature"></i>
                <h3>Bond</h3>
            </div>
            <p>Surety bonds and business bonding solutions to help your business move forward.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
 
    <!-- 4. General Liability -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_4.webp') }}" alt="General Liability" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-building-shield"></i>
                <h3>Business General Liability Insurance</h3>
            </div>
            <p>Coverage to help protect your business from everyday risks and unexpected claims.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
 
    <!-- 5. Home Insurance -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_5.webp') }}" alt="Home Insurance" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-house"></i>
                <h3>Home Insurance</h3>
            </div>
            <p>Protection for your home and everything that makes it a safe place to be.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

    <!-- 6. Hotel / Motel Insurance -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_6.webp') }}" alt="Hotel / Motel Insurance" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-hotel"></i>
                <h3>Hotel / Motel Insurance</h3>
            </div>
            <p>Comprehensive coverage for your hospitality business and guests.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

    <!-- 7. Investment Property -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_7.webp') }}" alt="Investment Property" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-house-chimney-window"></i>
                <h3>Investment Property</h3>
            </div>
            <p>Insurance solutions for rental and investment properties.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

    <!-- 8. Professional Liability -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_8.webp') }}" alt="Professional Liability" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-user-tie"></i>
                <h3>Professional Liability Insurance</h3>
            </div>
            <p>Protection for professionals against claims, errors, and unexpected risks.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

    <!-- 9. Renters Insurance -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_9.webp') }}" alt="Renters Insurance" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-key"></i>
                <h3>Renters Insurance</h3>
            </div>
            <p>Affordable coverage for your personal belongings and peace of mind.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

    <!-- 10. Worker's Compensation -->
    <div class="service-card" tabindex="0">
        <img class="svc-img" src="{{ s3_public_url('images/service_images/img_10.webp') }}" alt="Workmen's Compensation" loading="lazy">
        <div class="svc-content">
            <div class="svc-icon-title">
                <i class="fas fa-users-gear"></i>
                <h3>Workmen's Compensation</h3>
            </div>
            <p>Coverage to help protect your employees and your business.</p>
            <a href="{{ url('/quotation') }}" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>

</div>
</section>

 <!-- ========================================================
     SECTION 5: HOW IT WORKS (FEATURES)
======================================================== -->
<section id="features" class="panel">
     <div class="section-header">
        <div class="section-tag-container">
            <span class="section-tag">OUR ONLINE SERVICES</span>
        </div>
        <h2>What you can do with our website, <span class="text-blue">anytime, anywhere</span></h2>
        <p>Quick and easy access to manage your insurance needs with just a few clicks.</p>
     </div>

     <div class="section-space">
    <?php
    $features = [
      ['far fa-user',       'Web Login',       'Access your personal dashboard securely from any device. View policies and stay in control 24/7.'],
      ['fas fa-file-invoice-dollar','Billing Inquiry', 'Review payment history, download invoices, and manage billing preferences — fast and paperless.'],
      ['far fa-clipboard',    'Claims Inquiry',   'Track claim status in real time, upload documents, and get instant updates without a phone call.'],
      ['fas fa-shield-halved',     'Policy Inquiry',   'View coverage limits, renewal dates, and download your insurance certificates anytime you need.'],
    ];
    foreach ($features as [$icon, $title, $desc]):
    ?>
    <div class="howtowork">
      <div class="howtowork_icon">
        <i class="<?= $icon ?>"></i>
      </div>
      <h3><?= $title ?></h3>
      <p><?= $desc ?></p>
      <a href="#">Learn More <i class="fas fa-arrow-right" style="font-size: 10px;"></i></a>
    </div>
    <?php endforeach; ?>
  </div>
</section>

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
                <img src="https://domyinsurance.com/images/Footer_Logo.svg"  alt="Do My Insurance" style="max-width: 180px !important;">
                <p>Your trusted partner for reliable insurance solutions. We are committed to providing the protection and peace of mind you deserve.</p>
                <div class="social-icons">
                    <!-- Tame ahi tamari social links href ma muki shako chho -->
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
            
            <div class="modal fade" id="product_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
               <div class="modal-dialog" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel" >Industries List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                        <div class="modal-body" style="height:430px;    font-size: 14px;">
                         <ul id="ul" style="margin-left: 10px;">
                             <?php 
                             $industries_list=DB::table('industries_master')->orderBy('name', 'ASC')->get();
                             ?>
                            @foreach($industries_list as $cate)
                            <li class="col-sm-6" style="padding-right: 0px;">{{ucwords($cate->name)}}  </li>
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

<script>
document.addEventListener("DOMContentLoaded", function(){
new Swiper('.hero-swiper', {
    loop: true,
    autoplay: {
        delay: 4500,
        disableOnInteraction: false,
         pauseOnMouseEnter: true
    },
    navigation: {
        nextEl: '.hero-next',
        prevEl: '.hero-prev'
    },
    effect: 'fade',
    fadeEffect: {
        crossFade: true
    },
    speed: 1500,
});
});
</script>



@endsection