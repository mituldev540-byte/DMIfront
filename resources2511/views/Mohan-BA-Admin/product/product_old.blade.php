@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
  .dt-buttons { display: none; }
  
  .panel-title > a:before {
    float: right !important;
    font-family: FontAwesome;
    content:"\f068";
    padding-right: 5px;
}
.panel-title > a.collapsed:before {
    float: right !important;
    content:"\f067";
}
.bs-example{width: 100%;display: inline-block;}
.panel-title > a {
    display: block;
    font-size: 15px;
    color: #FFF;
    padding: 15px;
    text-decoration: none;
}
ol, ul{
    margin-bottom:0px;
}
.panel .panel-heading .panel-title{
    padding:0px;
}
.btn-primary1 {
    background-color: #e0f3ff;
    border-color: #075387;
    color: #075387;
}
.btn-primary {
    background-color: #ff9933;
    border-color: #ff9933;
}
</style>

    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1> Product<span style="float:right;">View / Edit</span></h1>
      </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
              <div class="panel-heading" style="margin: 5px;">
              <a href="#" class="btn btn-primary add_new_emp" data-toggle="modal" data-target="#exampleModal" style="float: right;">Add Products</a>
            </div>
            @if ( session()->has('success') )
              <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
            @endif
            <div class="panel-body">
                <div class="bs-example" id="bs-example">
                    <ul class="nav nav-tabs" style="margin-top: 10px;">
        <li class="nav-item">
            <a href="#home" class="nav-link active" data-toggle="tab">Personal</a>
        </li>
        <li class="nav-item">
            <a href="#profile" class="nav-link" data-toggle="tab">Commercial (Business)</a>
        </li>
        <li class="nav-item">
            <a href="#profile" class="nav-link" data-toggle="tab">Life</a>
        </li>
        <li class="nav-item">
            <a href="#profile" class="nav-link" data-toggle="tab">Health</a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade active in" id="home">
            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
@foreach($product as $pro)
		<div class="panel panel-default">
			<div class="panel-heading" role="tab" id="heading-{{$pro->id}}">
				<h4 class="panel-title">
					<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{$pro->id}}" aria-expanded="true" aria-controls="collapse-{{$pro->id}}">
{{$pro->productname}}
					</a>
				</h4>
			</div>
			<div id="collapse-{{$pro->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{$pro->id}}">
				<div class="panel-body">
				    <ul  id="ul">
				        @foreach($category as $cate)
				         @if($cate->product_id==$pro->id)
				        <li>{{$cate->categoryname}}</li>
				        @endif
				        @endforeach
				    </ul>
				    <a href="#" class="btn btn-primary1 btn-block add_new_emp" data-toggle="modal" data-target="#exampleModal{{$pro->id}}">Add Subcategory</a> 
				</div>
			</div>
		</div>
<div class="modal fade" id="exampleModal{{$pro->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Subcategory Add<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button></h5>
        
      </div>
      <div class="modal-body form-inline" style="width:100%;">
       <form action="" method="post" id="ajax3">
             {{csrf_field()}}
           <input type="hidden" class="form-control" id="newopt4" value="{{$pro->id}}" name="newopt4" placeholder="Enter Subcategory Name">  
  <div class="form-inline col-sm-12">
    <label for="productname" class="col-sm-4">Subcategory Name</label>
    <input type="text" class="form-control col-sm-6" id="newopt3" name="newopt3" placeholder="Enter Subcategory Name">
    <div class="col-sm-4">
  <button type="button" class="btn btn-primary1 "  id="addopt3">Add</button></div>
  </div>
</form>
      </div>
    </div>
  </div>
</div>
@endforeach
</div><!-- panel-group -->
</div>
        <div class="tab-pane fade" id="profile">
             <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
@foreach($product1 as $pro)
		<div class="panel panel-default">
			<div class="panel-heading" role="tab" id="heading-{{$pro->id}}">
				<h4 class="panel-title">
					<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{$pro->id}}" aria-expanded="true" aria-controls="collapse-{{$pro->id}}">
{{$pro->productname}}
					</a>
				</h4>
			</div>
			<div id="collapse-{{$pro->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{$pro->id}}">
				<div class="panel-body">
				      <ul id="ul">
				        @foreach($category as $cate)
				        @if($cate->product_id==$pro->id)
				        <li>{{$cate->categoryname}}</li>
				        @endif
				        @endforeach
				    </ul>
				    <a href="#" class="btn btn-primary1 btn-block add_new_emp" data-toggle="modal" data-target="#exampleModal{{$pro->id}}">Add Subcategory</a> 
				</div>
			</div>
		</div>
<div class="modal fade" id="exampleModal{{$pro->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Subcategory Add</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       <form action="" method="post" id="ajax3">
             {{csrf_field()}}
            <div class="form-group">
    <label for="productname">Subcategory Name</label>
    <input type="text" class="form-control" id="newopt3" name="newopt3" placeholder="Enter Subcategory Name">
      <input type="hidden" class="form-control" id="newopt4" value="{{$pro->id}}" name="newopt4" placeholder="Enter Subcategory Name">  
  </div>
  <button type="button" class="btn btn-primary1" id="addopt3">Add</button>
</form>
      </div>
    </div>
  </div>
</div>
@endforeach
	</div><!-- panel-group -->
        </div>
    </div>
</div>
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                <div class="panel panel-default">
                  <div class="panel-heading" role="tab" id="headingOne">
                    <h4 class="panel-title">
                      <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <i class=""></i>
                        Bond
                      </a>
                    </h4>
                  </div>
                  <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body accordion-body">
                    <form role="form" method="post" class="" id="" action="{{route('product.store')}}" >
                      {{csrf_field()}}
                      <div class="prod_tabs_main">
                        <div class="prod_tabs">
                          <div class="prod_tab prod_state_main">
                            <label>State</label>
                            <select id="state" name="state" class="form-control" placeholder="State" onChange="statlist()">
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
                            <input type="text" class="form-control-insu" id="type_of_bond" name="type_of_bond" placeholder="Type of Bond">
                              @if ($errors->has('type_of_bond'))
                              <span class="help-block">
                              <strong>{{ $errors->first('type_of_bond') }}</strong>
                              </span>
                              @endif
                              
                               <div class="col-lg-3 col-md-2"><a href="" data-toggle="modal" data-target="#AddCurrency" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp; <a href="" data-toggle="modal" data-target="#currencyModal" class="redius"><i class="fa fa-minus"></i></a> </div>
                          </div>
                          <div class="modal fade" id="AddCurrency" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel" style="display: inline">Bond Type</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="Currency_ajax">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="text" id="sign" name="sign"  class="form-control" placeholder="Enter Type of Bond"/>
            </div>
            <div class="modal-footer">
               <button type="button" id="addopt" class="btn btn-primary">Save</button>
               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
         </form>
      </div>
   </div>
</div>
                          <div class="prod_tab prod_obilgee_name {{ $errors->has('obilgee_name') ? ' has-error' : '' }}">
                            <label>Obilgee Name</label>
                            <input type="text" class="form-control-insu" name="obilgee_name" id="obilgee_name" placeholder="Obilgee Name">
                            @if ($errors->has('obilgee_name'))
                              <span class="help-block">
                              <strong>{{ $errors->first('obilgee_name') }}</strong>
                              </span>
                              @endif
                          </div>
                          <div class="prod_tab prod_telephone {{ $errors->has('telephone') ? ' has-error' : '' }}">
                            <label>Telephone</label>
                            <input type="tel" class="form-control-insu" name="telephone" id="telephone" placeholder="Telephone">
                            @if ($errors->has('telephone'))
                              <span class="help-block">
                              <strong>{{ $errors->first('telephone') }}</strong>
                              </span>
                              @endif
                          </div>
                          <div class="prod_tab prod_commission {{ $errors->has('commission_rate') ? ' has-error' : '' }}">
                            <label>Commission Rate</label>
                            <input type="text" class="form-control-insu" name="commission_rate" id="commission_rate" placeholder="Commission Rate">
                            @if ($errors->has('commission_rate'))
                              <span class="help-block">
                              <strong>{{ $errors->first('commission_rate') }}</strong>
                              </span>
                              @endif
                          </div>
                          <div class="prod_tab prod_address {{ $errors->has('address') ? ' has-error' : '' }}">
                            <label>Address</label>
                            <input type="text" class="form-control-insu" name="address" id="address" placeholder="Address">   
                             @if ($errors->has('address'))
                              <span class="help-block">
                              <strong>{{ $errors->first('address') }}</strong>
                              </span>
                              @endif        
                          </div>
                          <div class="prod_tab prod_city {{ $errors->has('city') ? ' has-error' : '' }}">
                            <label>City</label>
                            <input class="form-control-insu" name="city" id"city" placeholder="City" type="text">
                            @if ($errors->has('city'))
                              <span class="help-block">
                              <strong>{{ $errors->first('city') }}</strong>
                              </span>
                              @endif   
                          </div>
                          <div class="prod_tab prod_state">
                            <label>State</label>
                            <select name="state1" id="statebond" class="form-control statebond" placeholder="State">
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
                            <input type="text" class="form-control-insu" name="zip" id="zip" placeholder="Zip">
                            @if ($errors->has('zip'))
                              <span class="help-block">
                              <strong>{{ $errors->first('zip') }}</strong>
                              </span>
                              @endif
                          </div>
                          <div class="prod_add">
                            <button type="submit" id="add_row1" class="prod_addbtn btn-success">ADD</button>
                          </div>
                        </div>
                      </div>
                    </form>
                    <div class="col-md-12">
                        <div class="table-responsive">
                          <table class="table table-bordered" id="sampleTable3">
                            <thead>
                              <tr>
                                <th>State</th>
                                <th>Type of Bond</th>
                                <th>Obilgee Name</th>
                                <th>Telephone</th>
                                <th>Commission Rate</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                        @foreach($bond as $prod)
                        <tr>
                          <td>{{$prod->state }}</td>
                          <td>{{$prod->type_of_bond}}</td>
                          <td>{{$prod->obilgee_name}}</td>
                          <td>{{$prod->telephone}}</td>
                          <td>{{$prod->commission_rate}} %</td>
                          <td>
                            <a class="btn-action btn-view-edit" href="{{route('product.edit',$prod->id)}}"><i class="fa fa-edit"></i></a>
<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$prod->id}}').submit();} else{event.preventDefault();}" href="{{route('product.destroy',$prod->id)}}"><i class="fa fa-trash"></i></a>
<form action="{{ route('product.destroy',$prod->id) }}" method="post" style="display:none" id="delete-id-{{$prod->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                        </tr>
                        @endforeach
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="panel panel-default">
                  <div class="panel-heading" role="tab" id="headingTwo">
                    <h4 class="panel-title">
                      <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        <i class=""></i>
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
                        <i class=""></i>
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
                        <i class=""></i>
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
              <div class="form-tab-button">
            	<div class="col-md-7 col-md-push-4">
            		<div class="row">
            			<div class="col-md-3">
            				<button type="button" class="btn_new_save">Save</button>
            			</div>
            			<div class="col-md-3">
            				<button type="button" class="btn_new_cancel">Cancel</button>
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
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Product Add</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       <form action="" method="post" id="ajax2">
             {{csrf_field()}}
           <div class="form-group">
    <label for="producttype">Product Type</label>
    <select class="form-control" id="producttype" name="producttype">
        <option value="">Select Type</option>
        <option value="Personal">Personal</option>
        <option value="Commercial (Business)">Commercial (Business)</option>
    </select>
  </div>
  <div class="form-group">
    <label for="productname">Product Name</label>
    <input type="text" class="form-control" id="newopt2" name="newopt2" placeholder="Enter Product Name">
  </div>
  <button type="button" class="btn btn-primary1" id="addopt2">Add</button>
</form>
      </div>
    </div>
  </div>
</div>
<script>
   $.ajaxSetup({
           headers: {
               'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
           }
       });
    $(function () {
         $('#addopt2').click(function () {
             var newopt = $('#newopt2').val();
             if (newopt == '') {
                 alert('Please enter something!');
                 return;
             }
             $.ajax({
   type: "post",
   url: "{!!route('period.periods')!!}",
   dataType: "json",
   data: $('#ajax2').serialize(),
   success: function(data){
       alert('Successfully Add');
        //$("#bs-example").load("#bs-example > *");
        $("#newopt2").val('');
        $("#producttype").val('');
   },
   error: function(data){
      alert("Error")
   }
   });
              $('#exampleModal').modal('hide');
         });
     });
</script>


<script>
    $(function () {
         $('#addopt3').click(function () {
             var newopt = $('#newopt3').val();
             if (newopt == '') {
                 alert('Please enter something!');
                 return;
             }
   $.ajax({
   type: "post",
   url: "{!!route('period1.periodss')!!}",
   dataType: "json",
   data: $('#ajax3').serialize(),
   success: function(data){
       alert('Successfully Add');
       // $("#ul").load("#ul > *");
        $("#newopt3").val('');
   },
   error: function(data){
      alert("Error")
   }
   });
//$('#exampleModal').modal('hide');
         });
     });
</script>
@endsection()