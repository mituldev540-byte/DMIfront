<!DOCTYPE html>

<html lang="en">

<head>

@include('employee.layouts.head')
@if(isset($sessionWarning))
    <script>
        setTimeout(function() {
            console.log('dsdsdsdsdsds');
            alert('Your session is about to expire. Please save your work.');
        }, {{ $sessionWarning * 1000 }}); // Convert seconds to milliseconds
    </script>
@endif
</head>

<body>

<div id="wrapper">



   	@section('main-content')

    @show



           

@include('employee.layouts.footer')

        

</div>

<!-- END WRAPPER -->    



</body>

</html>

