@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')


<style>
   @media (max-width:991px) {
      .form-tab label {	padding-left: 15px;}
   }
</style>



    <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{ url('Ganesh-Admin/advertise') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Advertisement</h3>
      </div>
   </div>
</section>


      <div class="content">

         <!-- MAIN CONTENT -->

         <div class="">

               <div class="panel">

                  <div class="panel-body">

                     <div class="panel-body-form">

                        <form method="post" class="" id="" action="{{route('advertise.store')}}" enctype="multipart/form-data">

                           {{csrf_field()}} 

                           <div class="col-md-12">

                                <div class="form-tab {{ $errors->has('advertise') ? ' has-error' : '' }}">

                                 <label class="col-md-4">Advertise Name :</label>

                                 <div class="col-md-5">

                                     <div class="row">

                                       <div class="col-md-12">

                                    <input type="text" name="advertise" id="advertise" class="form-control" placeholder="Advertise Name">

                                       @if ($errors->has('advertise'))

                                       <span class="help-block">

                                       <strong>{{ $errors->first('advertise') }}</strong>

                                       </span>

                                       @endif

                                 </div>
                                       
                                 </div>
                                 
                                 </div>
                                 <div class="col-lg-1 purchase_estimate_date-asteriskadvertise error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                              </div>

                            <div class="form-tab {{ $errors->has('advertise_type') ? ' has-error' : '' }}">

                                 <label class="col-md-4">Advertise Type :</label>

                                 <div class="col-md-5">

                                     <div class="row">

                                       <div class="col-md-12">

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
                                       
                                 </div>
                                 
                                 </div>
                                 <div class="col-lg-1 purchase_estimate_date-asteriskadvertise_type error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                              </div>

                              

                              <div class="form-tab {{ $errors->has('advertise_image') ? ' has-error' : '' }}">

                                 <label class="col-md-4">Advertise Image :</label>

                                 <div class="col-md-5">

                                    <div class="row">

                                       <div class="col-md-12">

                                          <input type="file" class="form-control" id="advertise_image" name="advertise_image" placeholder="Photo" >

                                          @if ($errors->has('advertise_image'))

                                          <span class="help-block">

                                          <strong>{{ $errors->first('advertise_image') }}</strong>

                                          </span>

                                          @endif

                                       </div>

                                    </div>
                                            
                                 </div>
                                  <div class="col-lg-1 purchase_estimate_date-asteriskadvertise_image error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>


                              </div>

                              

                             <div class="form-tab">

                            	<div class="col-xs-12">

                                 <div class="btn-box">
                                    <ul>
                                       <li><button type="submit" class="btn_new_save">Save</button></li>
                                       <li><button type="submit" class="btn_new_cancel">Cancel</button></li>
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

         </div>

      </div>

      <script>
$('#advertise').keyup(function(e) {
      $('.purchase_estimate_date-asteriskadvertise').hide();
   });
$('#advertise_type').change(function(e) {
      $('.purchase_estimate_date-asteriskadvertise_type').hide();
   });
$('#advertise_image').change(function(e) {
      $('.purchase_estimate_date-asteriskadvertise_image').hide();
   });
        </script> 

@endsection()