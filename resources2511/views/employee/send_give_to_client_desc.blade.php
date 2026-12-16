<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8">
    <title>Welcome To Do My Insurance</title>
</head>
<body>
<img src="https://domyinsurance.com/live/public/admincss/img/logo.png" alt="Do My Insurance Logo" style="display:block;width:120px;margin:auto;">
<br>
<table border="1" style="color: #333; font-family: Helvetica, Arial, sans-serif; width:100%; border-collapse:collapse; border-spacing: 0;">
    <thead>
        <tr style="background:#535da6; color:#fff; text-align:left;">
            <th style="padding:10px;">Field</th>
            <th style="padding:10px;">Details</th>
        </tr>
    </thead>
    <tbody>
        @foreach($emailData as $key => $value)
        <tr>
            <td style="padding:10px; border:1px solid #ccc;">{{ ucfirst(str_replace('_', ' ', $key)) }}</td>
            <td style="padding:10px; border:1px solid #ccc;">
            @if(is_array($value))
                    {{ implode(', ', $value) }}
                @else
                    {{ $key == 'description' ? strip_tags($value) : $value }} 
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<br>
<p style="text-align:center; font-weight:bold;">Thank You,</p>
<p style="text-align:center;">Do My Insurance Team</p>
</body>
</html>