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

    height: 500px;

    margin: 0 auto;

    background-color: #fff;

}



.reset-form {

    float: left;

    width: 100%;

    height: 100%;

    padding: 60px 30px;

    text-align: left;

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

                    <form method="POST" action="{{ route('password.request') }}">

                                {{csrf_field()}}



                        <input type="hidden" name="token" value="{{ $token }}">



                        <div class="form-group">

                            <label for="email" class="col-form-label text-md-right">{{ __('Username') }}</label>



                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ $email or old('email') }}" required autofocus>



                                @if ($errors->has('email'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('email') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group">

                            <label for="password" class="col-form-label text-md-right">{{ __('Password') }}</label>



                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>



                                @if ($errors->has('password'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('password') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group">

                            <label for="password-confirm" class="col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                                <input id="password-confirm" type="password" class="form-control{{ $errors->has('password_confirmation') ? ' is-invalid' : '' }}" name="password_confirmation" required>



                                @if ($errors->has('password_confirmation'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('password_confirmation') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group">

                                <button type="submit" class="btn btn-primary">

                                    {{ __('Reset Password') }}

                                </button>

                        </div>

                    </form>



                </div>

            </div>

        </div>

    </div>

</div>

@endsection

