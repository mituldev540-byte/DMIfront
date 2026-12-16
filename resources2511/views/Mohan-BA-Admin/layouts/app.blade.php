
<!DOCTYPE html>
<html lang="en">
<head>
@include('Mohan-BA-Admin.layouts.head')
@if(isset($sessionWarning))
    <script>
        setTimeout(function() {
            console.log('dsdsdsdsdsds');
            alert('Your session is about to expire. Please save your work.');
        }, {{ $sessionWarning * 1000 }}); // Convert seconds to milliseconds
    </script>
@endif
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div style="background:url('{{ s3_public_url('img/with_trn.png') }}') repeat left top; position:fixed; width:100%; height:100%; left:0px; top:0px; z-index:999999; display:none;" id="full_page_loader">
<div style="position:absolute; left:0px; top:0px; width:100%; height:100%; background:url(<?php echo url('public/img/load.gif');?>) no-repeat center center;"></div>
</div>
<div class="wrapper">
    @include('Mohan-BA-Admin.layouts.header')

    @include('Mohan-BA-Admin.layouts.sidebar')

        @section('main-content')
        @show

           
@include('Mohan-BA-Admin.layouts.footer')
        
</div>        
</body>
</html>