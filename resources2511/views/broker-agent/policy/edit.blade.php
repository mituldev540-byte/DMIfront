@extends('broker-agent.brokerlayouts.app')

@section('main-content')

<style>

   .form-check{width: 50%;float: left;}

   .add_rowbtn a {

      display: inline-block;

      float: right;

      font-size: 14px;

      color: #FFF;

      background: #e67300;

      padding: 4px 15px 6px;

      border: 1px solid #333;

   }

   section.content-header.page-title{

      margin-top: -14px !important;

   }

</style> 

<div class="main">
   <!-- Content Header (Page header) -->
      <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('broker-agent/agentpolicy')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Edit Insurance Policy</h3>
            </div>
        </div>
    </section>
   

   <!-- Main content -->

   <section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

         <div class="col-md-12">

            

               @if ( session()->has('success') )
                  <div class="box box-success">

                     <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                  </div>            
                     @endif

                     @if ( session()->has('error') )

                     <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                     
               @endif  

            

               <div class="col-md-12">       

                  <form method="post" action="{{route('agentpolicy.update',$Referances->policy_id)}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

                     {{csrf_field()}} {{method_field('PATCH')}}

                     <div class="form-group{{ $errors->has('generate_code') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3" for="generate_code">Policy No : <span style="color: red;"></span></label>
                     <div class="col-lg-6 col-md-8">
                        <input name="generate_code" type="text" id="generate_code" value="{{$Referances->generate_code}}" class="form-control" autocomplete="on" readonly>
                        @if ($errors->has('generate_code'))
                        <span class="help-block">
                           <strong>{{ $errors->first('generate_code') }}</strong>
                        </span>
                        @endif
                     </div>
                  </div> 
                     
                     <div class="form-group {{ $errors->has('state') ? ' has-error' : '' }}">

                           <label class="control-label col-md-3">Country :</label>

                        <div class="col-lg-6 col-md-8">

                              <select name="country" id="country" class="form-control fsc-input">
                                  <option value="">Select</option>
                                  @foreach($countryNames as $country)
                                      <option value="{{ $country->name }}" data-code="{{ $country->code }}" {{ $Referances->country == $country->name ? 'selected' : '' }}>
                                          {{ $country->name }}
                                      </option>
                                  @endforeach
                              </select>
                              @if ($errors->has('country'))

                              <span class="help-block">

                                 <strong>{{ $errors->first('country') }}</strong>

                              </span>

                              @endif

                           </div>
                     
                        </div>
                        
                     <div class="form-group {{ $errors->has('state') ? ' has-error' : '' }}">

                           <label class="control-label col-md-3">State :</label>
                           
                        <div class="col-lg-6 col-md-8">
                        <select name="state" id="state2" class="form-control fsc-input">
                                  <option value="">Select</option>
                                  
                                  @foreach($states as $state)
                                      <option value="{{ $state->code }}" data-code="{{ $state->name }}" {{ $Referances->state == $state->code ? 'selected' : '' }}>
                                          {{ $state->code }}
                                      </option>
                                  @endforeach
                              </select>

                           @if ($errors->has('state'))

                              <span class="help-block">

                                 <strong>{{ $errors->first('state') }}</strong>

                              </span>

                           @endif

                        </div>
                        
                     </div>


                     <div class="form-group{{ $errors->has('policy_name') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3" for="policy_name">Policy Name : <span style="color: red;"></span></label>
                     <div class="col-lg-6 col-md-8">
                        <input name="policy_name" type="text" id="policy_name" value="{{$Referances->policy_name}}" class="form-control" autocomplete="off">
                        <!-- <span class="text-danger" style="position: absolute;margin-left: 615px;margin-top: -17px;color: red;">*</span> -->
                        @if ($errors->has('policy_name'))
                        <span class="help-block">
                           <strong>{{ $errors->first('policy_name') }}</strong>
                        </span>
                        @endif
                     </div>
                  </div>

                        
                     <div class="form-group{{ $errors->has('policy_details') ? ' has-error' : '' }}">

                        <label class="control-label col-md-3">Policy Details :</label>

                        <div class="col-lg-6 col-md-8">

                           <input name="policy_details" type="text" id="policy_details" value="{{$Referances->policy_details}}" class="form-control" autocomplete="off">       

                        </div>

                     </div>

                     <div class="card-footer">

                        <div class="form-group">
                           <div class="col-lg-6 col-md-8 col-md-offset-3" >
                              <div class="btn-box">
                                 <ul>
                                    <li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;"></li>
                                    <li><a class="btn_new_cancel" href="{{url('broker-agent/agentpolicy')}}" style="padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> </li>
                                 </ul>
                              </div>
                           </div>
                        </div>

                     </div>

                  </form>

               </div>

            </div>

         </div>

      </div>

   </section>

@endsection()