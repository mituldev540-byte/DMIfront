<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8">
</head>
<body>
<div>
    <p>
     
    </p>
    <p>
      Email Address: {{ $email }}
    </p>
    <p>
      Name: {{ $fname}}
    </p>
    <p>
      Password: {{ $password}}
    </p>
   
    <p>Your Registration is on hold for some reason, please contact our office<br>Contact Telephone # (770) 270-5597<br>Thanks</p>

	<p>Your Login Link is  <a href="{{ url('employee/login') }}"> Click Here </a> </p>
   
</div>

</body>
</html>