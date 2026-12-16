@php
use Illuminate\Support\Facades\URL;
@endphp

<div class="web-header">
    <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href='{{url('/')}}'   style="  max-width: 200px !important;"><img src="https://domyinsurance.com/images/Header_logo.svg" alt="" /></a>
            </div>
            <div id="navbar" class="navbar-collapse collapse" aria-expanded="false">
                <ul class="nav navbar-nav navbar-right">                            
                    <li><a href='{{url('/')}}'>Home</a></li>
                    <li><a href='{{url('/quotation')}}'>Quote</a></li>
                    <li><a href='{{url('/insurancecompany')}}'>Insurance Company</a></li>
                    <li><a href='{{url('/getanappointment')}}'>Make An Appointment</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" style="color:#fff; background:#278ddb;">
                            Login/Register <span class="caret" style="color:#fff; font-size:10px;"></span></a>
                        <ul class="dropdown-menu">
                            <li style="border-bottom: 1px solid #278ddb;">
                                <a href="{{ route('customers.login') }}"><i class="fa fa-chevron-right"></i> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Member</a>
                            </li>
                            <li>
                                <a href="{{route('broker-agent.login') }}"><i class="fa fa-chevron-right"></i> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Agent-Agency</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<style>
    .navbar .navbar-nav li.dropdown .dropdown-menu {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 4px;
        min-width: 180px;
    }

    .navbar .navbar-nav li.dropdown .dropdown-menu li a {
        color: #278ddb;
        font-size: 13px;
        font-family: 'Raleway-Bold';
        text-transform: uppercase;
        padding: 8px 16px;
        display: block;
    }

    .navbar .navbar-nav li.dropdown .dropdown-menu li a:hover {
        background-color: #278ddb;
        color: #fff;
    }

    /* 991px કે તેથી ઓછી સ્ક્રીન માટે ટોગલ મેનૂ ચાલુ કરવા માટેનું CSS */
    @media (max-width: 992px) {
        .navbar-header {
            float: none;
        }
        .navbar-left,.navbar-right {
            float: none !important;
        }
        .navbar-toggle {
            display: block;
        }
        .navbar-collapse {
            border-top: 1px solid transparent;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.1);
        }
        .navbar-fixed-top {
            top: 0;
            border-width: 0 0 1px;
        }
        .navbar-collapse.collapse {
            display: none!important;
        }
        .navbar-collapse.collapse.in {
            display: block!important;
            overflow-y: auto!important;
        }
        .navbar-nav {
            float: none!important;
            margin-top: 7.5px;
        }
        .navbar-nav>li {
            float: none;
        }
        .navbar-nav>li>a {
            padding-top: 10px;
            padding-bottom: 10px;
        }
        .collapse.in {
            display:block !important;
        }
		.navbar-toggle {
			padding: 0;
			margin: 17px 0 0 0;
		}

		.navbar-header img {
			width: 48% !important;
            max-width:48% !important;
		}
    }


</style>

<!-- 992px કે તેથી નાની સ્ક્રીન માટે JS હેન્ડલર -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        function checkWidth() {
            var windowWidth = window.innerWidth;
            var navbarCollapse = document.getElementById('navbar');
            var navbarToggle = document.querySelector('.navbar-toggle');

            if (windowWidth <= 992) {
                navbarCollapse.classList.add('custom-mobile-menu');
            } else {
                navbarCollapse.classList.remove('custom-mobile-menu');
                navbarCollapse.classList.remove('in');
                navbarCollapse.setAttribute('aria-expanded', 'false');
                if (navbarToggle) {
                    navbarToggle.classList.add('collapsed');
                    navbarToggle.setAttribute('aria-expanded', 'false');
                }
            }
        }

        checkWidth();
        window.addEventListener('resize', checkWidth);
    });
    
</script>