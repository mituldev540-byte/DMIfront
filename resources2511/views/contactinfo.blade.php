<!DOCTYPE html>
<html lang="en-US">
<head></head>
<body><img src="" alt="">
<h2></h2>
<div>
    <p></p>
    <p>Email Address: {{ $email }}</p>
    <p>Name: {{ $fullname }}</p>
    <p>Subject: {{ $subject }}</p>
    <p>Message: {{ $address }}</p>
 
                    <a href="{{ url('contacts/store2') }}?id=<?php echo $id; ?>"  style="color:#fff;background-color:#103b68;border: 1px solid #06223f;">
                  Verify</a>
</div>
</body>
</html>