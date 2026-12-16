@extends('front-section.app')

@section('main-content')

@php
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
@endphp

<!-- Font Awesome 6.x CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style type="text/css">
.help-block strong { color:#a94442; font-size:15px; font-weight:normal; margin-left:28px; }
.help-block { color:#a94442; }
#residential-error { position:absolute; top:-18px; }
.navbar.slider-from-navbar { opacity:0; pointer-events:none; min-height:auto; }
.step-box { border-top:0; margin-top: 40px !important; margin-bottom: 40px !important; }
.slider-from { margin: 20px 0 40px; border-radius: 15px; }
.slider-from-tab { float:left; width:100%; padding:20px 10px 30px 10px; }
.resi { display: none;} 
.commmerical { display:none;}
.plus { font-size:25px !important; padding: 3px 0 0 10px !important; }
.create_my { margin:0 auto; width:100%; float:left; text-align:center; }
.create_my_btn { margin-bottom: -57px; z-index: 1000; margin-top: 0px; margin-right: 0px; position: relative; padding: 7px 12px;}
.description { padding-left: 15px; border-left: 2px solid #000; }

ul.breadcrumbs { padding: 0px; font-size: 0px; line-height: 0px; display: inline-block; width:100%; height: 40px; }
ul.breadcrumbs li { position: relative; margin: 0px 0px; padding: 0px; list-style: none; display: inline-block; width: 33.2%; text-align: center; transition: 0.3s ease; }
ul.breadcrumbs li.active:before { border-left: 10px solid #f1b306; }
ul.breadcrumbs li:before { content: ""; position: absolute; right: -9px; top: -1px; z-index: 20; border-left: 10px solid #fff; border-top: 22px solid transparent; border-bottom: 22px solid transparent; }
ul.breadcrumbs li:after { content: ""; position: absolute; right: -10px; top: -1px; z-index: 10; border-left: 10px solid #ccc; border-top: 22px solid transparent; border-bottom: 22px solid transparent; }
ul.breadcrumbs li.active a { color: #ffffff; background: #f1b306; }
ul.breadcrumbs li.first { border-left: none; }
ul.breadcrumbs li.first a { padding-left: 20px; border-radius: 5px 0px 0px 5px; }
ul.breadcrumbs li.last:before { display: none; }
ul.breadcrumbs li.last:after { display: none; }
ul.breadcrumbs li.last a { padding-right: 20px; border-radius: 0px 5px 5px 0px; }
ul.breadcrumbs li a { display: block; font-size: 18px; line-height: 40px; color: #757575; padding: 0px 15px 0px 25px; text-decoration: none; background: #fff; border: 1px solid #ddd; white-space: nowrap; overflow: hidden; transition: 0.3s ease; }

.login-heading h4{ color:#ffffff; }
.line { width: 180px; height: 2px; background: #0a9871; position: relative; text-align: center; display: block; margin: -7px auto 20px auto; }
.text-right { text-align: center; }

/* NEW DESIGN CSS */
.quote-title { 
    text-align: center; 
    color: #278ddb; 
    font-size: 32px; 
    font-weight: 600; 
    margin-bottom: 12px;
    padding-bottom: 12px;
    position: relative;
}

.quote-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 180px;
    height: 2px;
    background: #278ddb;
}
.quote-subtitle { text-align: center; color: #666; font-size: 15px; margin-bottom: 30px; }
.ins-tab-container { display: flex; justify-content: center; margin: 0 auto 30px auto; gap: 10px; flex-wrap: wrap; }
.ins-tab-btn { padding: 10px 40px; border: 1px solid #ddd; background: #fff; color: #555; cursor: pointer; font-size: 16px; font-weight: 600; border-radius: 8px !important; transition: all 0.3s ease; }
.ins-tab-btn.active { background: #278ddb; color: #fff; border-color: #278ddb; box-shadow: 0 4px 10px rgba(39, 141, 219, 0.2); }

.options-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
.option-card { display: flex; align-items: center; padding: 12px 20px; border: 1px solid #e0e0e0; border-radius: 10px; cursor: pointer; transition: all 0.3s ease; background: #fff; margin: 0; }
.option-card:hover { border-color: #278ddb; box-shadow: 0 4px 10px rgba(39, 141, 219, 0.1); }
.option-card input[type="checkbox"] { display: none; }
.check-circle { width: 24px; height: 24px; border: 2px solid #ddd; border-radius: 50%; margin-left: auto; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; flex-shrink: 0; }
.option-card:has(input[type="checkbox"]:checked) { border-color: #278ddb; background-color: #f8fbff; }
.option-card input[type="checkbox"]:checked ~ .check-circle { background-color: #278ddb; border-color: #278ddb; }
.option-card input[type="checkbox"]:checked ~ .check-circle::after { content: '\f00c'; font-family: 'Font Awesome 6 Free'; font-weight: 900; color: #fff; font-size: 13px; }
.icon-wrapper { width: 40px; height: 40px; background: #f0f7ff; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 15px; flex-shrink: 0; }
.icon-wrapper img { max-width: 22px; max-height: 22px; height: auto; }
.icon-wrapper i { color: #278ddb; font-size: 20px; }
.card-text { font-size: 15px; font-weight: 600; color: #333; }

@media(max-width: 768px) { 
    .options-grid { grid-template-columns: 1fr; } 
    .quote-title { font-size: 24px; }
}

/* ===========================
   FOOTER STYLES (RESPONSIVE FIX)
=========================== */
:root {
    --primary-blue: #0d6efd;
    --transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

#site-footer {
    background: #1e3a5f;
    color: #fff;
    font-size: 0.88rem;
    width: 100%;
    float: left;
    position: relative;
}

.footer-top {
    padding: 40px 5%;
    border-bottom: 1px solid rgba(255,255,255,0.07);
}

.footer-grid { 
    display: grid; 
    grid-template-columns: 280px 1fr; 
    gap: 40px; 
    max-width: 1400px; 
    margin: 0 auto; 
    align-items: start;
}

.footer-col.footer-about {
    border-right: 2px solid rgba(255,255,255,0.08);
    padding-right: 30px;
}

.footer-about p {
    color: rgba(255,255,255,0.7);
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 20px;
    margin-top: 15px;
}

.social-icons {
    display: flex;
    gap: 8px;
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
    transition: 0.3s;
}

.social-icons a:hover {
    background: var(--primary-blue);
    border-color: var(--primary-blue);
}

.quick-links-grid { 
    display: grid; 
    grid-template-columns: repeat(4, 1fr); 
    gap: 20px; 
}

.quick-links ul { 
    padding: 0; 
    margin: 0; 
    list-style: none; 
}

.footer-col h4 {
    font-size: 15px; 
    color: #fff; 
    font-weight: bold; 
    margin-bottom: 15px;
    padding-bottom: 8px; 
    border-bottom: 1px solid rgba(255,255,255,0.1); 
    text-align: left;
}

.footer-col ul li { 
    margin-bottom: 10px; 
}

.footer-col ul li a { 
    color: rgba(255,255,255,0.8); 
    display: flex; 
    align-items: center; 
    gap: 8px; 
    transition: var(--transition); 
    font-size: 13px; 
    text-decoration: none;
}

.footer-col ul li a i { 
    font-size: 0.7rem; 
    color: #fff; 
}

.footer-col ul li a:hover { 
    color: #fff; 
    padding-left: 4px; 
}

/* Footer Bottom */
.footer-bottom { 
    padding: 20px 0; 
    background: #172d4d; 
    width: 100%;
    float: left;
}

.footer-bottom-inner { 
    max-width: 1415px; 
    margin: 0 auto; 
    display: flex; 
    align-items: center; 
    justify-content: space-between; 
    gap: 16px; 
    flex-wrap: wrap; 
    padding: 0 20px; 
}

.footer-bottom p { 
    font-size: 13px; 
    color: rgba(255,255,255,0.6); 
    margin: 0;
}

.footer-bottom-links {
    display: flex;
    align-items: center;
    gap: 5px;
}

.footer-bottom-links a { 
    color: rgba(255,255,255,0.6); 
    text-decoration: none; 
    font-size: 13px; 
    transition: 0.3s;
}

.footer-bottom-links a:hover { 
    color: #fff; 
}

@media (max-width: 1200px) {
    .quick-links-grid { 
        grid-template-columns: repeat(2, 1fr); 
        gap: 30px; 
    }
}

@media (max-width: 991px) { 
    .footer-grid { 
        grid-template-columns: 1fr; 
        gap: 30px; 
        text-align: center; 
    } 
    .footer-col h4 { 
        text-align: center; 
    }
    .footer-col ul li a { 
        justify-content: center; 
    }
    .social-icons { 
        justify-content: center; 
    }
    .footer-col.footer-about { 
        border-right: none !important; 
        padding-right: 0 !important; 
    }
    .web-home-banner{
        margin-top: 50px !important;
    }
    .footer-col.footer-about img {
        margin: auto;
    }
}

@media (max-width: 576px) {
    .quick-links-grid { 
        grid-template-columns: 1fr; 
        gap: 25px; 
    }
    .footer-top { 
        padding: 30px 5%; 
    }
    .footer-bottom-inner { 
        flex-direction: column; 
        text-align: center; 
        justify-content: center;
    }
}
.web-home-banner{
    height: auto !important; 
}
.footer-col.quick-links {
    margin-top: auto;
    margin-bottom: auto;
    margin-left: auto;
    margin-right: auto;
}
</style>

<!-- Tab Switching Script -->
<script>
$(document).on('click', '.ins-tab-btn', function() {
    var section = $(this).data('section');
    $('.ins-tab-btn').removeClass('active');
    $(this).addClass('active');

    if (section === 'personal') {
        $('#ins-personal').show();
        $('#ins-commercial').hide();
    } else {
        $('#ins-personal').hide();
        $('#ins-commercial').show();
    }
    // uncheck all checkboxes in the hidden section
    $('.residential').prop('checked', false);
    $('.aaaa, .bbbb').val('');
    $('#quote-error').hide(); // Hide error on tab switch
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css">

<div class="web-home-banner">
    <div class="home-banner">
        @if ( session()->has('success') )
        <div class="col-md-12 alert alert-success alert-dismissable">{{session()->get('success') }}</div>
        @endif
        @if ( session()->has('error') )
        <div class="col-md-12 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
        @endif
        <div class="container">
            <div class="step-box">
                <form method="post" class="Customerregister" id="Customerregister" action="" enctype="multipart/form-data">
                {{csrf_field()}} 

                <div class="smartwizard" id="smartwizard">		
                    <div class="tab-content slider-from">
                        <div class="tab-pane fade in active" id="step_one">
                            <div class="well slider-from-tab" style="background: transparent; border: none; box-shadow: none;">
                                
                                <h2 class="quote-title">Insurance Quote</h2>
                                
                                <div class="ins-tab-container">
                                    <button type="button" class="ins-tab-btn active" data-section="personal">Personal Insurance</button>
                                    <button type="button" class="ins-tab-btn" data-section="commercial">Commercial</button>
                                </div>
                                
                                <p class="quote-subtitle">Select one or more insurance options that best fit your needs.</p>
                                
                                <input type="hidden" name="insurance_type" id="insurance_type" class="residential insurance_type"/>
                                
                                <!-- Personal Insurance Section -->
                                <div class="quote-box personal-box" id="ins-personal" style="max-width: 850px; margin: 0 auto; box-shadow: none; padding: 0; background: transparent;">
                                    <div class="options-grid">
                                        
                                        <label class="option-card" for="1">
                                            <div class="icon-wrapper">
                                                <i class="fa-solid fa-car-side"></i>
                                            </div>
                                            <span class="card-text">Auto Insurance</span>
                                            <input type="checkbox" id="1" name="residential" class="residential resi-check chk" value="Auto Insurance" />
                                            <div class="check-circle"></div>
                                        </label>

                                        <label class="option-card" for="6">
                                            <div class="icon-wrapper">
                                                <i class="fa-regular fa-file-lines"></i>
                                            </div>
                                            <span class="card-text">Other Insurance</span>
                                            <input type="checkbox" id="6" name="residential" class="residential other-check chk" value="Others" />
                                            <div class="check-circle"></div>
                                        </label>

                                        <label class="option-card" for="2">
                                            <div class="icon-wrapper">
                                                <i class="fa-solid fa-house"></i>
                                            </div>
                                            <span class="card-text">Home Insurance</span>
                                            <input type="checkbox" id="2" name="residential" class="residential home-check chk" value="Home Insurance" />
                                            <div class="check-circle"></div>
                                        </label>

                                        <label class="option-card" for="13">
                                            <div class="icon-wrapper">
                                                <i class="fa-solid fa-heart-pulse"></i>
                                            </div>
                                            <span class="card-text">Life Insurance</span>
                                            <input type="checkbox" id="13" name="residential" class="residential life-insu-check chk" value="Life Insurance" />
                                            <div class="check-circle"></div>
                                        </label>

                                        <label class="option-card" for="3">
                                            <div class="icon-wrapper" style="position: relative; width: 40px; height: 40px;">
                                                <i class="fa-solid fa-house" style="position: absolute; left: 4px; top: 4px; font-size: 18px; color: #278ddb;"></i>
                                                <i class="fa-solid fa-car-side" style="position: absolute; right: 2px; bottom: 4px; font-size: 16px; color: #278ddb; background: #f0f7ff; padding: 1px;"></i>
                                            </div>
                                            <span class="card-text">Auto +Home</span>
                                            <input type="checkbox" id="3" name="residential" class="residential home-auto-check chk" value="Auto Home" />
                                            <div class="check-circle"></div>
                                        </label>

                                        <label class="option-card" for="14">
                                            <div class="icon-wrapper">
                                                <i class="fa-solid fa-circle-plus"></i>
                                            </div>
                                            <span class="card-text">Health Insurance</span>
                                            <input type="checkbox" id="14" name="residential" class="residential medical-check chk" value="Health Insurance" />
                                            <div class="check-circle"></div>
                                        </label>

                                        <label class="option-card" for="4">
                                            <div class="icon-wrapper">
                                                <i class="fa-solid fa-sailboat"></i>
                                            </div>
                                            <span class="card-text">Boat Insurance</span>
                                            <input type="checkbox" id="4" name="residential" class="residential boat-check chk" value="Boat Insurance" />
                                            <div class="check-circle"></div>
                                        </label>

                                        <label class="option-card" for="15_1">
                                            <div class="icon-wrapper">
                                                <i class="fa-solid fa-plane-up"></i>
                                            </div>
                                            <span class="card-text">Visitor Medical Insurance</span>
                                            <input type="checkbox" id="15_1" name="residential" class="residential visitor-medical-check chk" value="Visitor Medical Insurance" />
                                            <div class="check-circle"></div>
                                        </label>

                                        <label class="option-card" for="5">
                                            <div class="icon-wrapper">
                                                <i class="fa-solid fa-key"></i>
                                            </div>
                                            <span class="card-text">Renters Insurance</span>
                                            <input type="checkbox" id="5" name="residential" class="residential renters-check chk" value="Renters Insurance" />
                                            <div class="check-circle"></div>
                                        </label>

                                        <label class="option-card" for="15_2">
                                            <div class="icon-wrapper">
                                                <i class="fa-solid fa-file-shield"></i>
                                            </div>
                                            <span class="card-text">Bond (Personal)</span>
                                            <input type="checkbox" id="15_2" name="residential" class="residential visitor-medical-check chk" value="Bond (Personal)" />
                                            <div class="check-circle"></div>
                                        </label>

                                    </div>
                                </div>

                                <!-- Commercial Section -->
                                <div class="quote-box" id="ins-commercial" style="display:none; max-width: 850px; margin: 0 auto; box-shadow: none; padding: 0; background: transparent;">
                                    <div class="options-grid">

                                        @foreach($industries_list as $bondtype_com)
                                        <label class="option-card">
                                            <div class="icon-wrapper">
                                                @switch(strtolower(trim($bondtype_com->name)))
                                                    @case('contractors')
                                                        <i class="fas fa-hard-hat sicon"></i>
                                                        @break
                                                    @case('retail')
                                                        <i class="fas fa-store sicon" ></i>
                                                        @break
                                                    @case('wholesale')
                                                        <i class="fas fa-warehouse sicon" ></i>
                                                        @break
                                                    @case('convenience store with gas station')
                                                        <i class="fas fa-gas-pump sicon" ></i>
                                                        @break
                                                    @case('health care')
                                                        <i class="fas fa-hospital sicon" ></i>
                                                        @break
                                                    @case('hospitality')
                                                        <i class="fas fa-hotel sicon" ></i>
                                                        @break
                                                    @case('non-profit')
                                                        <i class="fas fa-hand-holding-heart sicon" ></i>
                                                        @break
                                                    @case('offices & professional services')
                                                        <i class="fas fa-briefcase sicon" ></i>
                                                        @break
                                                    @case('transportation')
                                                        <i class="fas fa-truck sicon" ></i>
                                                        @break
                                                    @case('commercial auto')
                                                        <i class="fas fa-car sicon" ></i>
                                                        @break
                                                    @case('fast food restaurant')
                                                        <i class="fas fa-utensils sicon" ></i>
                                                        @break
                                                    @case('bond')
                                                        <i class="fas fa-file-signature sicon" ></i>
                                                        @break
                                                    @case('auto dealer')
                                                        <i class="fas fa-car sicon" ></i>
                                                        @break
                                                    @case('convenience store')
                                                        <i class="fas fa-store sicon" ></i>
                                                        @break
                                                    @case('dry cleaner')
                                                        <i class="fas fa-broom sicon" ></i>
                                                        @break
                                                    @case('retail store- tobacco product')
                                                        <i class="fas fa-store-alt sicon" ></i>
                                                        @break
                                                    @case('insurance agent')
                                                        <i class="fas fa-user-tie sicon" ></i>
                                                        @break
                                                    @case('hotel / motel')
                                                        <i class="fas fa-hotel sicon" ></i>
                                                        @break
                                                    @case('real estate')
                                                        <i class="fas fa-building sicon" ></i>
                                                        @break
                                                    @default
                                                        <i class="fas fa-briefcase sicon" ></i> 
                                                @endswitch
                                            </div>
                                            <span class="card-text">{{ ucwords($bondtype_com->name) }}</span>
                                            <input type="checkbox" name="residential" class="residential bond-check chk" value="Bond" />
                                            <div class="check-circle"></div>
                                        </label>
                                        @endforeach

                                        <label class="option-card">
                                            <div class="icon-wrapper">
                                                <i class="fas fa-handshake" style="color:#278ddb; font-size:20px;"></i>
                                            </div>
                                            <span class="card-text">Bond (Commercial)</span>
                                            <input type="checkbox" name="residential" class="residential bond-check chk" value="Bond" />
                                            <div class="check-circle"></div>
                                        </label>

                                    </div>
                                </div>

                                <div class="text-center" style="margin-top:15px;">
                                    
                                    <div id="quote-error" style="display:none;background-color: rgb(220, 53, 69);color: rgb(255, 255, 255);padding: 0px 15px;border-radius: 6px;font-size: 12px;font-weight: 500;width: fit-content;margin: auto;margin-bottom: 15px !important;">
                                        Select any insurance Quote options
                                    </div>

                                    <input type="hidden" class="aaaa">
                                    <input type="hidden" class="bbbb">
                                    <a class="btn btn-primary next_page" onclick="myFunction()" style="background: #278ddb !important; color: white; padding: 10px 40px; font-size: 16px; border-radius: 8px; border:none; cursor:pointer;">Next <i class='fas fa-long-arrow-alt-right'></i></a>
                                </div>
                                
                            </div>
                        </div>

                        <ul class="pager wizard">
                        </ul>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Business Bond -->
<div id="modal_submitquote" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <div class="form-group row">
                    <div class="col-md-12">
                        <h2>Thanks!</h2>
                        <p>Thanks for applying with us</p>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-md-12">
                        <label>Your Quote Number is : <input type="text" name="quote_num" id="quote_num" class="form-control" style="width:150px;margin-left:15px;float:right;"></label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!--Terms Modal Start-->
<div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width:100%;">
          <div class="modal-header login-heading">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title centerclass" id="exampleModalLabel">Terms and Conditions</h4>
          </div>
          <div class="modal-body" style="width:100%;height:580px;overflow-y:scroll;">
            <div class="form-group">
                @if(!empty($terms))
                @foreach($terms as $term)
                <label for="productname">{{$loop->index+1}}. {{$term->title}}</label>
                <p>{!! $term->description !!}</p>
                <input type="hidden" class="form-control">  
                @endforeach
                @endif
          </div>
          </div>
        </div>
     </div>
</div>
<!-- ======= FOOTER ======= -->
<footer id="site-footer">
    <div class="footer-top">
        <div class="footer-grid">
            
            <div class="footer-col footer-about">
                <img src="https://domyinsurance.com/images/Footer_Logo.svg"  alt="Do My Insurance" style="max-width: 180px !important;">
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

    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <p>&copy; 2026 <strong>DO MY INSURANCE</strong>. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a> | <a href="#">Terms of Use</a> | <a href="#">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/js/select2.min.js"></script>

<script>
$('.chk').click(function() {
    // Hide error message immediately when any option is selected
    $('#quote-error').fadeOut();

    var vathis=$(this).val();
    var valuess1=$('.aaaa').val(vathis);
    if(vathis=='Auto Insurance') {
         var valuess2=$('.bbbb').val('Personal');
    } else if(vathis=='Home Insurance') {
        var valuess2=$('.bbbb').val('Personal');
    } else if(vathis=='Auto Home') {
        var valuess2=$('.bbbb').val('Personal');
    } else if(vathis=='Boat Insurance') {
        var valuess2=$('.bbbb').val('Personal');
    } else if(vathis=='Renters Insurance') {
        var valuess2=$('.bbbb').val('Personal');
    } else if(vathis=='Other Insurance') {
        var valuess2=$('.bbbb').val('Personal');
    } else if(vathis=='Life Insurance') {
        var valuess2=$('.bbbb').val('Personal');
    } else if(vathis=='Health Insurance') {
        var valuess2=$('.bbbb').val('Personal');
    } else if(vathis=='Visitor Medical Insurance' || vathis=='Bond (Personal)') {
        var valuess2=$('.bbbb').val('Personal');
    } else {
        var valuess2=$('.bbbb').val('Commercial');
    }
});
        
function myFunction() {
    var isChecked = $('.residential:checked').length > 0;
    
    if (!isChecked) {
        // Show error message
        $('#quote-error').fadeIn();
        
        // Automatically hide error message after 3 seconds (3000 milliseconds)
        setTimeout(function() {
            $('#quote-error').fadeOut();
        }, 3000);

        return false;
    }

    $('#quote-error').hide();

    var valuess1=$('.aaaa').val();
    var valuess2=$('.bbbb').val();
    var valvar='&get_type=';
    var secvar=valvar+ '' + valuess2;
    var valuurl='{{URL::to('/addservice?get_instype=')}}';
    var fullpath=valuurl+ '' + valuess1+ '' +secvar;
    window.location.href = fullpath;    
}

// Hide error when switching tabs
$(document).on('click', '.ins-tab-btn', function() {
    $('#quote-error').hide();
    $('.residential').prop('checked', false);
    $('.aaaa, .bbbb').val('');
});
</script>

<script type="text/javascript">
$(document).ready(function() {
    $('.js-example-basic-single').select2();
    $('#wcstate').on('change', function() {
        var wcstate=$("#wcstate").val();
        $.get('{!!URL::to('getbustype')!!}?wcstate='+wcstate, function(data) {  
            if(data != "") {
                $('.business_type').show();
                $('#business_type').html(data);
            }
        });
    });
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
function topFunction() { document.body.scrollTop = 0; document.documentElement.scrollTop = 0; }
</script>

<script>
var currentTab = 0; 
showTab(currentTab); 

function showTab(n) {
  var x = document.getElementsByClassName("tab");
  if(x.length > 0){
      x[n].style.display = "block";
      if (n == 0) {
        document.getElementById("prevBtn").style.display = "none";
      } else {
        document.getElementById("prevBtn").style.display = "inline";
      }
      if (n == (x.length - 1)) {
        document.getElementById("nextBtn").innerHTML = "Submit";
        $("#nextBtn").click(function(){
             $('#modal_submitquote').modal('show');
        });
      } else {
        document.getElementById("nextBtn").innerHTML = "Next";
      }
      fixStepIndicator(n)
  }
}

function nextPrev(n) {
  var x = document.getElementsByClassName("tab");
  if (n == 1 && !validateForm()) return false;
  x[currentTab].style.display = "none";
  currentTab = currentTab + n;
  if (currentTab >= x.length) {
    document.getElementById("regForm").submit();
    return false;
  }
  showTab(currentTab);
}

function validateForm() {
  var valid = true;
  if (valid) {
    var step = document.getElementsByClassName("step")[currentTab];
    if(step) step.className += " finish";
  }
  return valid; 
}

function fixStepIndicator(n) {
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  if(x[n]) x[n].className += " active";
}
</script>

@endsection