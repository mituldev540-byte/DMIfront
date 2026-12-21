<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login OTP</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, Helvetica, sans-serif; background:#f5f5f5;">
    <table width="600" align="center" cellpadding="0" cellspacing="0" style="margin-top:30px; background:#ffffff; border:1px solid #ccc;">
        <tr>
            <td style="background:#29abe2; color:#ffffff; padding:14px; text-align:center; font-size:20px; font-weight:bold;">
                DMI Member Login OTP
            </td>
        </tr>
        <tr>
            <td style="padding:24px; color:#333333; font-size:14px; line-height:22px;">
                <p>Hello,</p>
                <p>Your OTP for member login is:</p>
                <p style="font-size:28px; font-weight:bold; letter-spacing:4px; color:#075387; margin:16px 0;">{{ $otp }}</p>
                <p>This OTP will expire in {{ $expiresInMinutes }} minutes.</p>
                <p>If you did not try to login, please contact the office.</p>
                <p>Thank you,<br>Do My Insurance</p>
            </td>
        </tr>
    </table>
</body>
</html>
