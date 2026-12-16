<!DOCTYPE html>
<html lang="en">

<head>
@include('broker-agent.layouts.head')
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
<div id="wrapper">
@section('main-content')
@show
@include('broker-agent.layouts.footer')
</div>
</body>
</html>