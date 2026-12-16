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

                <img src="{{ s3_public_url('admincss/img/logo.png') }}" />

            </td>

        </tr>

        <tr>

            <td

                style="background:#29abe2; color:#ffffff; padding:5px; text-align: center; font-size:20px; font-weight: bold;">

                DMI Member Inquiry Get Code

            </td>

        </tr>

        <tr>

            <td style="text-align: center; padding:20px;">

                <table style="font-size:14px; text-align:left;" cellpadding="5">

                    <tr>

            <td colspan = 3>Welcome to Do My Insurance. Below is the code generated for inquiry.</td>

    </tr>

                    <tr>

                        <td style="width:100px">Email Address</td>

                        <td style="width: 10px; text-align: center;">:</td>

                        <td> {{ $email }}</td>

                    </tr>

                    <tr>

                        <td style="width:100px">Code</td>

                        <td style="width: 10px; text-align: center;">:</td>

                        <td> {{ $code}}</td>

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