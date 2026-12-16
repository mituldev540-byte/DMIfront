<!DOCTYPE html>
<html lang="en">
<head>
@include('customers.layouts.head')
<style>
    .form-group p{ margin-bottom:0;}
    .form-group {margin-bottom: 6px;}
    label {font-weight: 500;}
    .has-feedback .form-control {padding-right: 0px;}
</style>
<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>
<script  type="text/javascript" src="https://cdn.jsdelivr.net/bootstrap.wizard/1.3.2/jquery.bootstrap.wizard.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>

</head>
<body>



<div id="wrapper">
    @include('customers.layouts.header')

    @include('customers.layouts.sidebar')

        @section('main-content')
        @show

           
@include('customers.layouts.footer')
        
</div>        
</body>
</html>