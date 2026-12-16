	<title>Do My Insurance</title>
	@php

use Illuminate\Support\Facades\URL;
@endphp
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
	<link rel="stylesheet" href="{{URL::asset('public/agentlogin/vendor/bootstrap/css/bootstrap.min.css')}}">
	<link rel="stylesheet" href="{{URL::asset('public/agentlogin/vendor/font-awesome/css/font-awesome.min.css')}}">
	<link rel="stylesheet" href="{{URL::asset('public/agentlogin/vendor/linearicons/style.css')}}">
	<link rel="stylesheet" href="{{URL::asset('public/agentlogin/css/main.css')}}">

	<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700" rel="stylesheet">
<link rel="apple-touch-icon" sizes="76x76" href="{{ s3_public_url('assets/img/apple-icon.png') }}"> 
	<link rel="icon" type="image/png" sizes="96x96" href="{{ s3_public_url('assets/img/favicon.png') }}">
	<script type="text/javascript" src="{{URL::asset('public/frontcss/js/jquery.min.js')}}"></script>
	<script type="text/javascript" src="{{URL::asset('public/frontcss/js/bootstrap.min.js')}}"></script>
	<script type='text/javascript' src="{{URL::asset('public/admincss/js/jquery.maskedinput.js')}}"></script>
	<script src="{{URL::asset('public/admincss/js/jquery.maskedinput.min.js')}}"></script>
   
	<script src="{{URL::asset('public/admincss/js/bootstrap-formhelpers.min.js')}}"></script>