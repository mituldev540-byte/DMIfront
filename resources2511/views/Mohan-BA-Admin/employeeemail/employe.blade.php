<!DOCTYPE html>
<html class="no-js" lang="en-US">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        body {
            margin: 0px;
            padding: 0px;
            font-family: Arial, Helvetica, sans-serif;
        }
        .btn-primary {
    display: inline-block;
    /* width: 80px; */
    padding: 10px 0;
    text-align: center;
    font-size: 14px;
    border-radius: 4px;
    margin-right: 6px;
    color: #FFF;
    background: #5cb85c;
}
    </style>
</head>

<body>

    <table style="width:600px; margin-top: 30px; border:1px solid #ccc; font-family: Arial, Helvetica, sans-serif;"
        align="center">
        <tr>
            <td style="text-align: center; padding:20px;">
                <img src="https://www.domyinsurance.com/live/public/admincss/img/logo.png" />
            </td>
        </tr>
        <tr>
            <td
                style="background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;">
                DMI Employee
            </td>
        </tr>
        <tr>
             <td style="text-align: center; padding:20px;">
                        <table style="font-size:14px; text-align:left;" cellpadding="5">
                            <tr>
                          <td colspan = 3>Welcome to Do My Insurance Portal. Your online account is setup as an Employee.</td>
                    </tr>
                    <tr>
                        <td style="width:100px">User Name</td>
                        <td style="width: 10px; text-align: center;">:</td>
                        <td> {{ $email }}</td>
                    </tr>
                    <tr>
                        <td style="width:100px">Password</td>
                        <td style="width: 10px; text-align: center;">:</td>
                        <td> {{ $password}}</td>
                    </tr>

                     <tr>
                          <!--<td colspan = 3>Note : Your password expires in 30 min</td>-->
                    </tr>
                </table>
            </td>
            
        </tr>
        <tr>
            <td style="text-align: center; padding:20px;">
                <table style="font-size:14px; text-align:center;" cellpadding="5">
                    <tr>
                        <td>      </td>
                    <td style="display: inline-block;padding: 10px !important;text-align: center;font-size: 14px !important;border-radius: 4px;color: #FFF;background: #5cb85c;"> <a href="https://www.domyinsurance.com/live/employee/login" style="text-decoration:none;color:#fff;"><span class="btn btn-success" style="">Click here to login</span></a> </td>
                    <td>      </td>
    </tr>
                </table>
            </td>
            
        </tr>
        <tr>
            <td style="background:#025f86; color:#fff; font-size:12px; text-align:center; padding:10px 0px;">
                &copy; 2024 - <?=date('Y')?> Do My Insurance. All Rights Reserved.
            </td>
        </tr>
    </table>

</html>