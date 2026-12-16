<div class="account-pages mb-4" style="margin-top: 3rem;">
    <div class="container">
    <div class="row justify-content-center">
    <div class="col-md-10 col-lg-8 col-xl-7">
    <div class="card" style="box-shadow: 0 0.75rem 6rem rgba(56, 65, 74, .03); position: relative; flex-direction: column; min-width: 0; word-wrap: break-word; background-color: #fff; background-clip: border-box; border: 1px solid #e7eaed; border-radius: 0.25rem;">
    <div class="card-body p-4">
    <div class="text-center w-100 m-auto" style="text-align: center !important;">
    <div class="auth-logo" style="display: block;">
    <a href="#" class="logo logo-dark text-center" style="display: block; text-align: center !important;">
    <span class="logo-lg">
    <img src="https://www.domyinsurance.com/live/public/admincss/img/logo.png" alt height="75">
    </span>
    </a>
    </div>
    <p class="mb-1 mt-3" style="font-weight: 400;font-size: 20px;">{{$fullname}}</p>
    <p class="text-primary mb-1 mt-3" style="font-weight: 400;font-size: 1.6rem; color: #3bafda !important;">You have requested to reset your password</p>
    <hr>
    <p style="font-size: 1.1rem;font-weight: 500;">We cannot simply send your old password.<br>A unique link to reset your password has been generated for you,<br>click the following link and follow the instruction.</p>
    </div>
    <div class="form-group mb-0 text-center" style="text-align: center !important;">
    <center>
    <p style="text-align: center; padding-top: 10px;">
    <!--[if mso]>
    <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="'.$activation_link.'" style="height:36px;v-text-anchor:middle;width:160px;" arcsize="10%" strokecolor="#3c8dbc" fillcolor="#3c8dbc">
    <w:anchorlock/>
    <center style="color:#ffffff;font-family:sans-serif;font-size:14px;font-weight:bold;">RESET PASSWORD</center>
    </v:roundrect>
    <![endif]-->
    <!--[if !mso]><!-->
    <a href="{{ url('Ganesh-Admin/resetpassword').'/'.$token.'/'.$email }}" style="background: #3c8dbc; padding: 8px 12px; font-size: 14px; font-family: sans-serif; text-decoration: none; color: #fff; font-weight: bold; display: inline-block; border-radius: 10px;">RESET PASSWORD</a>
    <!--<![endif]-->
    </p>   
    </center>
    </div>
    </div> <!-- end card-body -->
    </div><!-- end card -->
    </div> <!-- end col -->
    </div><!-- end row -->
    </div><!-- end container -->
    </div>


    <footer class="footer footer-alt" style="bottom: 0; padding: 19px 15px 20px; position: absolute; right: 0; color: #98a6ad; left: 240px; background-color: #eeeff3;     left: 0 !important; text-align: center; background-color: transparent;">
    {{date("Y")}} &copy;
    <a href="https://domyinsurance.com/" class="text-dark">
    Do My Insurance
    </a>
    </footer>