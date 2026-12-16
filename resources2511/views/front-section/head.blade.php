	
	@php
use Illuminate\Support\Facades\URL;
@endphp
<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}" />
	<title>Do My Insurance</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon" />
<link rel="apple-touch-icon" sizes="76x76" href="{{ s3_public_url('assets/img/apple-icon.png') }}"> 
	<link rel="icon" type="image/png" sizes="96x96" href="{{ s3_public_url('assets/img/favicon.png') }}">
	
	<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet"> 
	<link href="https://fonts.googleapis.com/css?family=Proza+Libre" rel="stylesheet" />
	<link rel="stylesheet" type="text/css" href="{{URL::asset('public/frontcss/css/bootstrap.css')}}" />
	<link rel="stylesheet" type="text/css" href="{{URL::asset('public/frontcss/css/main.css')}}" />
	<link rel="stylesheet" type="text/css" href="{{URL::asset('public/frontcss/css/style.css')}}" />
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
	<script type="text/javascript" src="{{URL::asset('public/frontcss/js/jquery.min.js')}}"></script>
	<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrap.min.js')}}"></script>
	<script type='text/javascript' src="{{URL::asset('public/admincss/js/jquery.maskedinput.js')}}"></script>
	<script src="{{URL::asset('public/admincss/js/jquery.maskedinput.min.js')}}"></script>
    <!--<script type='text/javascript' src="{{URL::asset('public/frontcss/js/bootstrap-formhelpers-phone.format.js')}}"></script>
	<script type='text/javascript' src="{{URL::asset('frontcss/js/bootstrap-formhelpers-phone.js')}}"></script>-->
    <script type="text/javascript" src="{{URL::asset('public/frontcss/js/stepform.js')}}"></script>
    <script type="text/javascript" src="{{URL::asset('public/admincss/js/passwordst.js')}}"></script>
	<script src="{{URL::asset('public/frontcss/js/bootstrap-formhelpers.min.js')}}"></script>
	<script type="text/javascript">
		function startTime() {
			var today = new Date();
			var dd = today.getDate();
			var h = today.getHours();
			var m = today.getMinutes();
			var s = today.getSeconds();
			m = checkTime(m);
			s = checkTime(s);
			var mm = today.getMonth()+1;
			var yyyy = today.getFullYear();
			if(dd<10) {
				dd = '0'+dd
			}
			if(mm<10) {
				mm = '0'+mm
			}
			document.getElementById('txt').innerHTML = monthNames[mm]+" "+dd+" "+yyyy+" "+h + ":" + m + ":" + s;
			var t = setTimeout(startTime, 500);
		}
		var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
		function checkTime(i) {
			if (i < 10) {i = "0" + i};
			return i;
		}
	</script>
	<script type="text/javascript">
		$(document).ready(function(){
			var url = window.location;

		// for sidebar menu but not for treeview submenu
		$('ul.fsc-menu li a').filter(function() {
			return this.href == url;
		}).parent().siblings().removeClass('active').end().addClass('active');

		// for treeview which is like a submenu
		$('ul.submenu li a').filter(function() {
			return this.href == url;
		}).parentsUntil(".submenu").siblings().removeClass('active').end().addClass('active');
		$('')
		});
	</script>