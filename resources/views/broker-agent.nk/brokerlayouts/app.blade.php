<!DOCTYPE html>
<html lang="en">
<head>
@include('broker-agent.brokerlayouts.head')
</head>
<body>
<div id="wrapper">
    @include('broker-agent.brokerlayouts.header')

    @include('broker-agent.brokerlayouts.sidebar')

        @section('main-content')
        @show

           
@include('broker-agent.brokerlayouts.footer')
        
</div>        
</body>
</html>