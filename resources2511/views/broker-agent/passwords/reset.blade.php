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

    height: 600px;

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

    @if($checktoken)

    @if($diff < 10)


    @if(isset($user) && is_object($user) && property_exists($user, 'reset_attempts') && $user->reset_attempts < 3)
        <div class="reset-main">

            <div class="reset-form">

                <div class="content">

                    

                        <div class="header">

                            <div class="logo text-center"><img src="{{ s3_public_url('adminlogin/img/logo-login.png') }}" alt=""></div>

                        </div>

                        <span class="recordSecurity" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: red !important; border-radius: 3px; font-weight: 600;"></span>

                        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

                    <form method="POST" action="{{ route('brokeragent.changepassword') }}">

                                {{csrf_field()}}



                        <input type="hidden" name="token" value="{{ $token }}">



                        <div class="form-group">

                            <label for="email" class="col-form-label text-md-right">{{ __('Username') }}</label>



                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ $email  }}" required autofocus>



                                @if ($errors->has('email'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('email') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group"><label class="col-form-label">Answer below security questions.</label></div>



                        <div class="form-group SecurityCheck">

                            <label for="ans1" class="col-form-label text-md-right">{{$user->que1}}</label>



                                <input id="ans1" type="text" class="form-control{{ $errors->has('ans1') ? ' is-invalid' : '' }}" name="ans1" required autofocus>



                                @if ($errors->has('ans1'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('ans1') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group SecurityCheck">

                            <label for="ans2" class="col-form-label text-md-right">{{$user->que2}}</label>



                                <input id="ans2" type="text" class="form-control{{ $errors->has('ans2') ? ' is-invalid' : '' }}" name="ans2" required>



                                @if ($errors->has('ans2'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('ans2') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group SecurityCheck">

                            <label for="ans3" class="col-form-label text-md-right">{{$user->que3}}</label>



                                <input id="ans3" type="text" class="form-control{{ $errors->has('ans3') ? ' is-invalid' : '' }}" name="ans3" required>



                                @if ($errors->has('ans3'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('ans3') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group SecurityCheck">

                                <button type="button" onclick="checkSequrityQuestions()" class="btn btn-primary">

                                    {{ __('Reset Password') }}

                                </button>

                        </div>



                        <div class="form-group showPasswords" style="display:none;">

                            <label for="password" class="col-form-label text-md-right">{{ __('Password') }}</label>



                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>



                                @if ($errors->has('password'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('password') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group showPasswords" style="display:none;">

                            <label for="password-confirm" class="col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                                <input id="password-confirm" type="password" class="form-control{{ $errors->has('password_confirmation') ? ' is-invalid' : '' }}" name="password_confirmation" required>



                                @if ($errors->has('password_confirmation'))

                                    <span class="invalid-feedback">

                                        <strong>{{ $errors->first('password_confirmation') }}</strong>

                                    </span>

                                @endif

                        </div>



                        <div class="form-group showPasswords" style="display:none;">

                                <button type="submit" class="btn btn-primary">

                                    {{ __('Reset Password') }}

                                </button>

                        </div>

                    </form>



                </div>

            </div>

        </div>

        @else

        <div class="reset-main" style="height:190px">

            <div class="reset-form" style="padding:10px">

                <div class="content text-center">

                    <h2 style="color:red">Account is locked! Reset password attempts are exceeded. Please contact administrator</h2><br>

                </div>

            </div>

        </div>

        @endif

        @else

        <div class="reset-main" style="height:195px">

            <div class="reset-form" style="padding:30px">

                <div class="content text-center">

                    <h1>Page Expired</h1><br>

                    <a href="{{url('broker-agent/forgetpassword')}}"><button class="btn btn-primary">Resend</button></a>

                </div>

            </div>

        </div>

        @endif

        @else

        <div class="reset-main" style="height:195px">

            <div class="reset-form" style="padding:30px">

                <div class="content text-center">

                    <h1>Page Expired</h1><br>

                    <a href="{{url('broker-agent/forgetpassword')}}"><button class="btn btn-primary">Resend</button></a>

                </div>

            </div>

        </div>

        @endif

    </div>

</div>

<script>

    function checkSequrityQuestions()

    {

        var ans1 = $('#ans1').val();

        var ans2 = $('#ans2').val();

        var ans3 = $('#ans3').val();

        var email = $('#email').val();

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });

        $.ajax({

            url: "{{ route('brokeragent.checksecurityquestions') }}",

            type: "post",

            data: {

                email:email,

                ans1: ans1,

                ans2: ans2,

                ans3: ans3

            },

            // dataType: "json",

            success: function(response) {

                if(response == '2')

                {

                    location.reload();

                }

                else

                {

                    if(response !== '0')

                    {

                        $('.showPasswords').show();

                        $('.SecurityCheck').hide();

                    }

                    else

                    {

                        $('.recordSecurity').text('Security answers are wrong!');

                        $('.recordSecurity').show().fadeOut(5000);

                    }

                }

            }

        });

    }

(function(seconds) {

    var refresh,       

        intvrefresh = function() {

            clearInterval(refresh);

            refresh = setTimeout(function() {

               location.href = location.href;

            }, seconds * 1000);

        };



    $(document).on('keypress click', function() { intvrefresh() });

    intvrefresh();



}(600)); // define here seconds

</script>

@endsection

