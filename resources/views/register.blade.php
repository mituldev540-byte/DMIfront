@extends('front-section.app')
@section('main-content')

<div class="web-register-banner">
            
            <section class="register-content">
                <div class="step-box">
                    <form class="stepform sf" method="post"  action="" id="loginuser" novalidate="novalidate">
                        @csrf
                        <fieldset class="sf-step">
                            <div>
                                <h3 class="login-head">REGISTER</h3>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="control-label">First Name</label>
                                                    <input class="form-control" type="text" name="first_name" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="control-label">Middle Name</label>
                                                    <input class="form-control" type="text" name="mid_name" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="control-label">Last Name</label>
                                                    <input class="form-control" type="text" name="last_name" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Username</label>
                                                    <input class="form-control" type="text" name="username" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Password</label>
                                                    <input class="form-control" type="password" name="password" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Address</label>
                                                    <textarea class="form-control" rows="2" placeholder="" name="address" id="comment"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="control-label">Country</label>
                                                    <input class="form-control" type="text" name="country" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="control-label">City</label>
                                                    <input class="form-control" type="text" name="city" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="control-label">State</label>
                                                    <input class="form-control" type="text" name="state" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="control-label">Zip</label>
                                                    <input class="form-control" type="text" name="zip" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Telephone</label>
                                                    <input class="form-control" type="text" name="telephone" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Email</label>
                                                    <input class="form-control" type="text" name="email" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="control-label">Captch</label>
                                                    <input class="rg_captcha" type="text" name="" id="" value="1365" autofocus="">
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="control-label">Enter Image Text</label>
                                                    <input class="form-control" type="text" name="captch" id="" placeholder="" autofocus="">
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset class="sf-step">
                            <div>
                                <h3 class="login-head">Insurance Quote</h3>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group-login-checkbox">
                                                    <label class="control-label">Residential</label>
                                                    <select class="form-control" name="residential">
                                                        <option>Select Residential</option>
                                                        <option>Auto Insurance</option>
                                                        <option>Home Insurance</option>
                                                        <option>Auto + Home</option>
                                                        <option>Boat Insurance</option>
                                                        <option>Renters Insurance</option>
                                                        <option>Others</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group-login-checkbox">
                                                    <label class="control-label">Commercial</label>
                                                    <select class="form-control" name="commercial">
                                                        <option>Select Commercial</option>
                                                        <option>Business Bonds</option>
                                                        <option>Business Liability</option>
                                                        <option>Workman's Company</option>
                                                        <option>Professional Liability</option>
                                                        <option>Investment Propert</option>
                                                        <option>Hotel/Motel Insurance</option>
                                                        <option>Others</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset class="sf-step">
                            <div>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </section>
        </div>
        

@endsection
