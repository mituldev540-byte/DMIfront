<!DOCTYPE html>
<html lang="en">
<head>
@include('Mohan-BA-Admin.layouts.head')
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
    @include('Mohan-BA-Admin.layouts.header')

    @include('Mohan-BA-Admin.layouts.sidebar')

        @section('main-content')
        @show

           
@include('Mohan-BA-Admin.layouts.footer')
        
</div>        
</body>
</html>