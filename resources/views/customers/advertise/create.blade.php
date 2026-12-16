@extends('customers.layouts.app')
@section('main-content')

      <div class="main">
         <!-- MAIN CONTENT -->
         <section class="content-header">
        <div class="row" bis_skin_checked="1">
            <div class="col-md-6 text-left" bis_skin_checked="1">
                    <a href="{{url('/customers/memberadvertise')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right" bis_skin_checked="1">
                <h3 style="margin:0;">Add Advertisement</h3>
            </div>
        </div>
    </section>
         <div class="main-content">
               <div class="panel">
                  <div class="panel-body">
                     <div class="panel-body-form">
                        <form method="post" class="" id="" action="{{route('memberadvertise.store')}}" enctype="multipart/form-data">
                           {{csrf_field()}} 
                           <div class="col-md-12">
                                <div class="form-tab {{ $errors->has('advertise') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Advertise Name :</label>
                                 <div class="col-md-7">
                                     <div class="row">
                                       <div class="col-md-8">
                                    <input type="text" name="advertise" class="form-control name1" placeholder="Advertise Name">
                                       @if ($errors->has('advertise'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('advertise') }}</strong>
                                       </span>
                                       @endif
                                 </div>
                                    <div class="col-lg-1 purchase_estimate_date-asteriskname1 error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                 </div>
                                 </div>
                              </div>
                            <div class="form-tab {{ $errors->has('advertise_type') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Advertise Type :</label>
                                 <div class="col-md-7">
                                     <div class="row">
                                       <div class="col-md-8">
                                    <select type="text" name="advertise_type" id="advertise_type" class="form-control" placeholder="Advertise Type">
                                        <option value="">---Select---</option>
                                        <option value="admin">Admin</option>
                                        <option value="customer">Customer</option>
                                        <option value="employee">Employee</option>
                                        <option value="agent">Agent</option>
                                        <option value="insurance">Insurance</option>
                                    </select>
                                       @if ($errors->has('advertise_type'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('advertise_type') }}</strong>
                                       </span>
                                       @endif
                                 </div>
                                    <div class="col-lg-1 purchase_estimate_date-asteriskadvertise_type error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                 </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('advertise_image') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Advertise Image :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-8">
                                          <input type="file" class="form-control name2" name="advertise_image" placeholder="Photo" >
                                          @if ($errors->has('advertise_image'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('advertise_image') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                          <div class="col-lg-1 purchase_estimate_date-asteriskname2 error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                    </div>
                                 </div>
                              </div>
                              
                             <div class="form-tab">
                            	<div class="col-md-7 col-md-offset-3">
                            		<div class="row">
                            			<div class="col-md-3" style="margin-left: 17% !important;">
                            				<button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>
                            			</div>
                            			<div class="col-md-3" style="margin-left: -10% !important;">
                            				
                                                        <a class="btn_new_cancel" href="{{url('customers/memberadvertise')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> 
                            			</div>
                            		</div>
                            	</div>
                            </div>
                              
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
                  
            </div>
         </div>
      </div>
   <script>
$('.name1').keyup(function(e) {
      $('.purchase_estimate_date-asteriskname1').hide();
   });
$('#advertise_type').change(function(e) {
      $('.purchase_estimate_date-asteriskadvertise_type').hide();
   });
$('.name2').change(function(e) {
      $('.purchase_estimate_date-asteriskname2').hide();
   });
   </script>
@endsection()