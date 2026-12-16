@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<!-- MAIN -->

<div class="main">

    <!-- MAIN CONTENT -->

    <section class="content-header">

              <h1>Edit Product</h1>

      </section>

   <div class="main-content">

      <div class="container-fluid">

            <div class="panel-body">

              <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                <div class="panel panel-default">

                  <div class="panel-heading" role="tab" id="headingOne">

                    <h4 class="panel-title">

                      <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">

                        <i class="more-less glyphicon glyphicon-plus"></i>

                        Bond

                      </a>

                    </h4>

                  </div>

                  <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">

                    <div class="panel-body accordion-body">

                    

                    <form role="form" method="post" action="{{route('product.update',$bond->id)}}" >

                      {{csrf_field()}} {{method_field('PATCH')}}

                      <div class="prod_tabs_main">

                        <div class="prod_tabs">

                          <div class="prod_tab prod_state_main">

                            <label>State</label>

                            <select id="state" name="state" class="form-control" placeholder="State" onChange="statlist()">

                              @if(empty($bond->state))                                

                              <option value=''>State</option>                                     

                              @else <option value='{{$bond->state}}'>{{$bond->state}}</option>

                              @endif 

                              <option value="GA">GA</option>

                              <option value="AK">AK</option>

                              <option value="AS">AS</option>

                              <option value="AZ">AZ</option>

                              <option value="AR">AR</option>

                              <option value="CA">CA</option>

                              <option value="CO">CO</option>

                              <option value="CT">CT</option>

                              <option value="DE">DE</option>

                              <option value="DC">DC</option>

                              <option value="FM">FM</option>

                              <option value="FL">FL</option>

                              <option value="GA">GA</option>

                              <option value="GU">GU</option>

                              <option value="HI">HI</option>

                              <option value="ID">ID</option>

                              <option value="IL">IL</option>

                              <option value="IN">IN</option>

                              <option value="IA">IA</option>

                              <option value="KS">KS</option>

                              <option value="KY">KY</option>

                              <option value="LA">LA</option>

                              <option value="ME">ME</option>

                              <option value="MH">MH</option>

                              <option value="MD">MD</option>

                              <option value="MA">MA</option>

                              <option value="MI">MI</option>

                              <option value="MN">MN</option>

                              <option value="MS">MS</option>

                              <option value="MO">MO</option>

                              <option value="MT">MT</option>

                              <option value="NE">NE</option>

                              <option value="NV">NV</option>

                              <option value="NH">NH</option>

                              <option value="NJ">NJ</option>

                              <option value="NM">NM</option>

                              <option value="NY">NY</option>

                              <option value="NC">NC</option>

                              <option value="ND">ND</option>

                              <option value="MP">MP</option>

                              <option value="OH">OH</option>

                              <option value="OK">OK</option>

                              <option value="OR">OR</option>

                              <option value="PW">PW</option>

                              <option value="PA">PA</option>

                              <option value="PR">PR</option>

                              <option value="RI">RI</option>

                              <option value="SC">SC</option>

                              <option value="SD">SD</option>

                              <option value="TN">TN</option>

                              <option value="TX">TX</option>

                              <option value="UT">UT</option>

                              <option value="VT">VT</option>

                              <option value="VI">VI</option>

                              <option value="VA">VA</option>

                              <option value="WA">WA</option>

                              <option value="WV">WV</option>

                              <option value="WI">WI</option>

                              <option value="WY">WY</option>

                            </select>

                              @if ($errors->has('state'))

                              <span class="help-block">

                              <strong>{{ $errors->first('state') }}</strong>

                              </span>

                              @endif

                          </div>

                          <div class="prod_tab prod_type {{ $errors->has('type_of_bond') ? ' has-error' : '' }}">

                            <label>Type of Bond</label>

                            <input type="text" class="form-control-insu" id="type_of_bond" value="{{$bond->type_of_bond}}" name="type_of_bond" placeholder="Type of Bond">

                              @if ($errors->has('type_of_bond'))

                              <span class="help-block">

                              <strong>{{ $errors->first('type_of_bond') }}</strong>

                              </span>

                             @endif

                          </div>

                          <div class="prod_tab prod_obilgee_name {{ $errors->has('obilgee_name') ? ' has-error' : '' }}">

                            <label>Obilgee Name</label>

                            <input type="text" class="form-control-insu" name="obilgee_name"  value="{{$bond->obilgee_name}}" id="obilgee_name" placeholder="Obilgee Name">

                            @if ($errors->has('obilgee_name'))

                              <span class="help-block">

                              <strong>{{ $errors->first('obilgee_name') }}</strong>

                              </span>

                              @endif

                          </div>

                          <div class="prod_tab prod_telephone {{ $errors->has('telephone') ? ' has-error' : '' }}">

                            <label>Telephone</label>

                            <input type="tel" class="form-control-insu" name="telephone" value="{{$bond->telephone}}" id="telephone" placeholder="Telephone">

                            @if ($errors->has('telephone'))

                              <span class="help-block">

                              <strong>{{ $errors->first('telephone') }}</strong>

                              </span>

                              @endif

                          </div>

                          <div class="prod_tab prod_commission {{ $errors->has('commission_rate') ? ' has-error' : '' }}">

                            <label>Commission Rate</label>

                            <input type="text" class="form-control-insu" name="commission_rate" value="{{$bond->commission_rate}}" id="commission_rate" placeholder="Commission Rate">

                            @if ($errors->has('commission_rate'))

                              <span class="help-block">

                              <strong>{{ $errors->first('commission_rate') }}</strong>

                              </span>

                              @endif

                          </div>

                          <div class="prod_tab prod_address {{ $errors->has('address') ? ' has-error' : '' }}">

                            <label>Address</label>

                            <input type="text" class="form-control-insu" name="address" value="{{$bond->address}}" id="address" placeholder="Address">   

                             @if ($errors->has('address'))

                              <span class="help-block">

                              <strong>{{ $errors->first('address') }}</strong>

                              </span>

                              @endif        

                          </div>

                          <div class="prod_tab prod_city {{ $errors->has('city') ? ' has-error' : '' }}">

                            <label>City</label>

                            <input class="form-control-insu" name="city" id="city" value="{{$bond->city}}" placeholder="City" type="text">

                            @if ($errors->has('city'))

                              <span class="help-block">

                              <strong>{{ $errors->first('city') }}</strong>

                              </span>

                              @endif   

                          </div>

                          <div class="prod_tab prod_state">

                            <label>State</label>

                            <select name="state1" id="statebond" class="form-control statebond" placeholder="State">

                              @if(empty($bond->state1))                                

                              <option value=''>State</option>                                     

                              @else <option value='{{$bond->state1}}'>{{$bond->state1}}</option>

                              @endif 

                              <option value="GA">GA</option>

                              <option value="AK">AK</option>

                              <option value="AS">AS</option>

                              <option value="AZ">AZ</option>

                              <option value="AR">AR</option>

                              <option value="CA">CA</option>

                              <option value="CO">CO</option>

                              <option value="CT">CT</option>

                              <option value="DE">DE</option>

                              <option value="DC">DC</option>

                              <option value="FM">FM</option>

                              <option value="FL">FL</option>

                              <option value="GA">GA</option>

                              <option value="GU">GU</option>

                              <option value="HI">HI</option>

                              <option value="ID">ID</option>

                              <option value="IL">IL</option>

                              <option value="IN">IN</option>

                              <option value="IA">IA</option>

                              <option value="KS">KS</option>

                              <option value="KY">KY</option>

                              <option value="LA">LA</option>

                              <option value="ME">ME</option>

                              <option value="MH">MH</option>

                              <option value="MD">MD</option>

                              <option value="MA">MA</option>

                              <option value="MI">MI</option>

                              <option value="MN">MN</option>

                              <option value="MS">MS</option>

                              <option value="MO">MO</option>

                              <option value="MT">MT</option>

                              <option value="NE">NE</option>

                              <option value="NV">NV</option>

                              <option value="NH">NH</option>

                              <option value="NJ">NJ</option>

                              <option value="NM">NM</option>

                              <option value="NY">NY</option>

                              <option value="NC">NC</option>

                              <option value="ND">ND</option>

                              <option value="MP">MP</option>

                              <option value="OH">OH</option>

                              <option value="OK">OK</option>

                              <option value="OR">OR</option>

                              <option value="PW">PW</option>

                              <option value="PA">PA</option>

                              <option value="PR">PR</option>

                              <option value="RI">RI</option>

                              <option value="SC">SC</option>

                              <option value="SD">SD</option>

                              <option value="TN">TN</option>

                              <option value="TX">TX</option>

                              <option value="UT">UT</option>

                              <option value="VT">VT</option>

                              <option value="VI">VI</option>

                              <option value="VA">VA</option>

                              <option value="WA">WA</option>

                              <option value="WV">WV</option>

                              <option value="WI">WI</option>

                              <option value="WY">WY</option>

                            </select>

                            @if ($errors->has('state1'))

                              <span class="help-block">

                              <strong>{{ $errors->first('state1') }}</strong>

                              </span>

                              @endif

                          </div>

                          <div class="prod_tab prod_zip {{ $errors->has('zip') ? ' has-error' : '' }}">

                            <label>Zip</label>

                            <input type="text" class="form-control-insu" name="zip" value="{{$bond->zip}}"  id="zip" placeholder="Zip">

                            @if ($errors->has('zip'))

                              <span class="help-block">

                              <strong>{{ $errors->first('zip') }}</strong>

                              </span>

                              @endif

                          </div>

                          <div class="prod_add">

                            <button type="submit" id="add_row1" class="prod_addbtn btn-success">Update</button>

                          </div>

                        </div>

                      </div>

                    </form>

                  </div>

                  </div>



               </div>



               <div class="panel panel-default">

                  <div class="panel-heading" role="tab" id="headingTwo">

                    <h4 class="panel-title">

                      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">

                        <i class="more-less glyphicon glyphicon-plus"></i>

                        Personal Lines

                      </a>

                    </h4>

                  </div>

                  <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">

                    <div class="panel-body accordion-body">

                    </div>

                  </div>

                </div>



                 <div class="panel panel-default">

                  <div class="panel-heading" role="tab" id="headingThree">

                    <h4 class="panel-title">

                      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">

                        <i class="more-less glyphicon glyphicon-plus"></i>

                        Commercial Insurance

                      </a>

                    </h4>

                  </div>

                  <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">

                    <div class="panel-body">

                      

                    </div>

                  </div>

                </div>

                

                <div class="panel panel-default">

                  <div class="panel-heading" role="tab" id="headingFour">

                    <h4 class="panel-title">

                      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseThree">

                        <i class="more-less glyphicon glyphicon-plus"></i>

                        Other Insurance

                      </a>

                    </h4>

                  </div>

                  <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">

                    <div class="panel-body">

                    </div>

                  </div>

                </div>



               </div>

               </div>

         </div>

      </div>

   </div>

</div>



<script>

   $("#telephone").mask("(999) 999-9999");

   $("#zip").mask("99999");

</script>





<script>



function statlist() {

 var cx = document.getElementById("state").value;

 $('#statebond').html('<option value="'+cx+'">'+cx+'</option>');

 //$('#address').val(cx);

}



</script>



@endsection()



