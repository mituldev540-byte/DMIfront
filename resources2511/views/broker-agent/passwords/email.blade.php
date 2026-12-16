@extends('admin-login.layouts.app')

@section('main-content')

<style type="text/css">

.reset-main {

    -moz-box-shadow: 1px 2px 10px 0 rgba(0, 0, 0, 0.1);

    -webkit-box-shadow: 1px 2px 10px 0 rgba(0, 0, 0, 0.1);

    box-shadow: 1px 2px 10px 0 rgba(0, 0, 0, 0.1);

    -webkit-border-radius: 5px;

    -moz-border-radius: 5px;

    border-radius: 5px;

    width: 400px;

    height: 400px;

    margin: 0 auto;

    background-color: #fff;

}



.reset-form {

    float: left;

    width: 100%;

    height: 100%;

    padding: 60px 30px;

    text-align: center;

}

.email-reset {

    text-align: left;

    float: left;

    margin-top: 25px;

}

.reset-main{
        margin-top: 20px;
    margin-bottom: 20px;
}


@media (max-width: 767px) {
.reset-form img {
    width: 100%;
}
}

body {
    background: url(https://dmiproject.s3.amazonaws.com/public_main/images/bgimg.png);
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    min-height: 100vh !important;
    display: flex !important;
    flex-direction: column !important;
    overflow-x: hidden;
}
</style>



<div class="vertical-align-wrap">

    <div class="vertical-align-middle">

        <div class="reset-main">

            <div class="reset-form">

            

                <div class="content">

                        <div class="header">

                            <div class="logo text-center"><img src="{{ s3_public_url('adminlogin/img/logo-login.png') }}" alt=""></div>

                        </div>

                        @if ( session()->has('success') )

                     <div class="alert alert-success alert-dismissable" style="margin-bottom:0px;margin-top:12px;">{{session()->get('success') }}</div>

                     @endif

                    <form method="POST" action="{{ route('brokeragent.resetpassword') }}">

                                {{csrf_field()}}





                        <div class="form-group">

                            <label for="email" class="col-form-label text-md-right email-reset">{{ __('E-Mail') }}</label>



                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required>



                                @if ($errors->has('email'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('email') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group">

                            <button type="submit" class="reset-btn btn btn-primary btn-block">

                                {{ __('Reset') }}

                            </button>

                        </div>

                        <div class="form-group">

                            <a data-toggle="flip" href="{{ url('broker-agent/login') }}"> Back to Login </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>



@endsection

