<!DOCTYPE html>

<html lang="en-US">

<head>

    <meta charset="utf-8">

    <title> Welcome To Do My Insurance</title>

</head>

<body>



<img src="{{ asset('/public/admincss/img/logo.png') }}" alt="img" style="display:block;width:120px;margin:auto; ">

<br>

<table border ='1' style='color: #333;font-family: Helvetica, Arial, sans-serif;width:100%;border-collapse:collapse; border-spacing: 0;' >

    <tr style='background:#535da6;'><td colspan='2' style='text-align:center;font-size:18px;color:#FFF;padding:10px 0;'>Unlock Account</td></tr>

    <tr>

        <td style='width:40%;text-align:left;font-weight:bold;border:1px solid #CCC;height:30px;padding:0 10px;'>

            <p>Name : </p>

        </td>

       

        <td style='width:60%;text-align:left;border: 1px solid #CCC; padding:0 10px; height: 30px;'>

            

            <p>

              <?php echo $name;?>

            </p>

        </td>

    </tr>

    <tr>

        <td style='width:40%;text-align:left;font-weight:bold;border:1px solid #CCC;height:30px;padding:0 10px;'>

            <p>Email : </p>

        </td>

       

        <td style='width:60%;text-align:left;border: 1px solid #CCC; padding:0 10px; height: 30px;'>

            

            <p>

              <?php echo $email;?>

            </p>

        </td>

    </tr>

     <tr>

        <td style='width:40%;text-align:left;font-weight:bold;border:1px solid #CCC;height:30px;padding:0 10px;'>

            <p>Verification Code :</p>

        </td>

        <td style='width:60%;text-align:left;border: 1px solid #CCC;padding:0 10px; height: 30px;'>

           

            <p>

               <?php echo $code;?>

            </p>

        </td>

    </tr>

    <tr>

        <td style='width:40%;text-align:left;font-weight:bold;border:1px solid #CCC;height:30px;padding:0 10px;'>

            <p>Verification Link :</p>

        </td>

        <td style='width:60%;text-align:left;border: 1px solid #CCC;padding:0 10px; height: 30px;'>

           

            <p>

                <a href="<?php echo $link;?>">Click Here to Unlock</a>

            </p>

        </td>

    </tr>



   

    <tr style='background:#535da6;'><td colspan='2' style='text-align:center;font-size:18px;color:#FFF;padding:10px 0;'> Thanks for joining our company.

Please login in our system and update your profile 

so you can use fully our system :

 <a href="https://financialservicecenter.net/fscemployee" target="_blank" style="color:#fff;">Click Here</a>

</td></tr>

</table>









</body>

</html>